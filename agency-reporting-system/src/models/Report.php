<?php
namespace App\Models;

class Report {
    private $db;

    public function __construct() {
        global $pdo;
        $this->db = $pdo;
    }

    public function create($data) {
        $query = "INSERT INTO reports (user_id, ministry_id, department_id, type, title, content, status, report_date, period_start, period_end, priority, is_confidential) 
                  VALUES (:user_id, :ministry_id, :department_id, :type, :title, :content, :status, :report_date, :period_start, :period_end, :priority, :is_confidential)";
        $stmt = $this->db->prepare($query);
        
        $stmt->bindParam(':user_id', $data['user_id']);
        $stmt->bindParam(':ministry_id', $data['ministry_id']);
        $stmt->bindParam(':department_id', $data['department_id']);
        $stmt->bindParam(':type', $data['type']);
        $stmt->bindParam(':title', $data['title']);
        $stmt->bindParam(':content', $data['content']);
        $stmt->bindParam(':status', $data['status']);
        $stmt->bindParam(':report_date', $data['report_date']);
        $stmt->bindParam(':period_start', $data['period_start']);
        $stmt->bindParam(':period_end', $data['period_end']);
        $stmt->bindParam(':priority', $data['priority'] ?? 'medium');
        $stmt->bindParam(':is_confidential', $data['is_confidential'] ?? 0);
        
        return $stmt->execute();
    }

    public function getAll($filters = []) {
        $query = "SELECT r.*, u.name as user_name, ur.name as role_name, m.name as ministry_name, d.name as department_name 
                  FROM reports r 
                  LEFT JOIN users u ON r.user_id = u.id 
                  LEFT JOIN roles ur ON u.role_id = ur.id 
                  LEFT JOIN ministries m ON r.ministry_id = m.id 
                  LEFT JOIN departments d ON r.department_id = d.id 
                  WHERE 1=1";
        
        $params = [];
        
        if (!empty($filters['ministry_id'])) {
            $query .= " AND r.ministry_id = :ministry_id";
            $params[':ministry_id'] = $filters['ministry_id'];
        }
        
        if (!empty($filters['department_id'])) {
            $query .= " AND r.department_id = :department_id";
            $params[':department_id'] = $filters['department_id'];
        }
        
        if (!empty($filters['user_id'])) {
            $query .= " AND r.user_id = :user_id";
            $params[':user_id'] = $filters['user_id'];
        }
        
        if (!empty($filters['type'])) {
            $query .= " AND r.type = :type";
            $params[':type'] = $filters['type'];
        }
        
        if (!empty($filters['status'])) {
            $query .= " AND r.status = :status";
            $params[':status'] = $filters['status'];
        }
        
        if (!empty($filters['start_date'])) {
            $query .= " AND r.report_date >= :start_date";
            $params[':start_date'] = $filters['start_date'];
        }
        
        if (!empty($filters['end_date'])) {
            $query .= " AND r.report_date <= :end_date";
            $params[':end_date'] = $filters['end_date'];
        }
        
        $query .= " ORDER BY r.report_date DESC, r.created_at DESC";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getByUser($userId) {
        return $this->getAll(['user_id' => $userId]);
    }

    public function getByDepartment($departmentId) {
        if (!$departmentId) return [];
        return $this->getAll(['department_id' => $departmentId]);
    }

    public function getByMinistry($ministryId) {
        if (!$ministryId) return [];
        return $this->getAll(['ministry_id' => $ministryId]);
    }

    public function getByStatus($status) {
        return $this->getAll(['status' => $status]);
    }

    public function getForUser($userId, $filters = []) {
        $userModel = new \App\Models\User();
        $user = $userModel->findById($userId);
        
        if (!$user) return [];
        
        $baseFilters = $filters;
        
        switch ($user['role_id']) {
            case 1: // Admin - see all reports
                break;
                
            case 2: // Ministry Director - see all reports in their ministry
                $baseFilters['ministry_id'] = $user['ministry_id'];
                break;
                
            case 3: // Department Director - see all reports in their department
                $baseFilters['department_id'] = $user['department_id'];
                break;
                
            case 4: // Team Leader - see all reports in their department
                $baseFilters['department_id'] = $user['department_id'];
                break;
                
            case 5: // Employee - see only their own reports
            default:
                $baseFilters['user_id'] = $userId;
                break;
        }
        
        return $this->getAll($baseFilters);
    }

    public function find($id) {
        $query = "SELECT r.*, u.name as user_name, ur.name as role_name, m.name as ministry_name, d.name as department_name,
                         rb.name as reviewed_by_name, ab.name as approved_by_name, rej.name as rejected_by_name
                  FROM reports r 
                  LEFT JOIN users u ON r.user_id = u.id 
                  LEFT JOIN roles ur ON u.role_id = ur.id 
                  LEFT JOIN ministries m ON r.ministry_id = m.id 
                  LEFT JOIN departments d ON r.department_id = d.id 
                  LEFT JOIN users rb ON r.reviewed_by = rb.id 
                  LEFT JOIN users ab ON r.approved_by = ab.id 
                  LEFT JOIN users rej ON r.rejected_by = rej.id 
                  WHERE r.id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function update($id, $data) {
        $fields = [];
        $params = [':id' => $id];
        
        $allowedFields = ['title', 'content', 'type', 'report_date', 'period_start', 'period_end', 'priority', 'is_confidential'];
        
        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $fields[] = "$field = :$field";
                $params[":$field"] = $data[$field];
            }
        }
        
        if (empty($fields)) {
            return false;
        }
        
        $query = "UPDATE reports SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute($params);
    }

    public function updateStatus($id, $data) {
        $fields = [];
        $params = [':id' => $id];
        
        $allowedFields = ['status', 'reviewed_by', 'reviewed_at', 'review_comments', 
                         'approved_by', 'approved_at', 'approval_comments',
                         'rejected_by', 'rejected_at', 'rejection_reason'];
        
        foreach ($allowedFields as $field) {
            if (isset($data[$field])) {
                $fields[] = "$field = :$field";
                $params[":$field"] = $data[$field];
            }
        }
        
        if (empty($fields)) {
            return false;
        }
        
        $query = "UPDATE reports SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute($params);
    }

    public function delete($id) {
        $query = "DELETE FROM reports WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function getStatistics($userId = null, $ministryId = null, $departmentId = null) {
        $query = "SELECT 
                    COUNT(*) as total_reports,
                    COUNT(CASE WHEN status = 'submitted' THEN 1 END) as pending_reports,
                    COUNT(CASE WHEN status = 'reviewed' THEN 1 END) as reviewed_reports,
                    COUNT(CASE WHEN status = 'approved' THEN 1 END) as approved_reports,
                    COUNT(CASE WHEN status = 'rejected' THEN 1 END) as rejected_reports,
                    COUNT(CASE WHEN type = 'daily' THEN 1 END) as daily_reports,
                    COUNT(CASE WHEN type = 'weekly' THEN 1 END) as weekly_reports,
                    COUNT(CASE WHEN type = 'monthly' THEN 1 END) as monthly_reports,
                    COUNT(CASE WHEN report_date >= CURDATE() - INTERVAL 7 DAY THEN 1 END) as reports_this_week,
                    COUNT(CASE WHEN report_date >= CURDATE() - INTERVAL 30 DAY THEN 1 END) as reports_this_month
                  FROM reports 
                  WHERE 1=1";
        
        $params = [];
        
        if ($userId) {
            $query .= " AND user_id = :user_id";
            $params[':user_id'] = $userId;
        }
        
        if ($ministryId) {
            $query .= " AND ministry_id = :ministry_id";
            $params[':ministry_id'] = $ministryId;
        }
        
        if ($departmentId) {
            $query .= " AND department_id = :department_id";
            $params[':department_id'] = $departmentId;
        }
        
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function canUserAccessReport($userId, $reportId) {
        $userModel = new \App\Models\User();
        $user = $userModel->findById($userId);
        $report = $this->find($reportId);
        
        if (!$user || !$report) return false;
        
        // Users can always access their own reports
        if ($report['user_id'] == $userId) return true;
        
        switch ($user['role_id']) {
            case 1: // Admin can access all reports
                return true;
                
            case 2: // Ministry Director can access reports in their ministry
                return $user['ministry_id'] == $report['ministry_id'];
                
            case 3: // Department Director can access reports in their department
                return $user['department_id'] == $report['department_id'];
                
            case 4: // Team Leader can access reports in their department
                return $user['department_id'] == $report['department_id'];
                
            default: // Employee can only access their own reports
                return false;
        }
    }

    // Legacy methods for backward compatibility
    public function getByTeam($teamId) {
        // In the new structure, map team to department
        return $this->getByDepartment($teamId);
    }

    public function approve($reportId) {
        return $this->updateStatus($reportId, [
            'status' => 'approved',
            'approved_at' => date('Y-m-d H:i:s')
        ]);
    }
}