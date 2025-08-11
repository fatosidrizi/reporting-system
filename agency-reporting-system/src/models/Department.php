<?php
namespace App\Models;

class Department {
    private $db;

    public function __construct() {
        global $pdo;
        $this->db = $pdo;
    }

    public function getAll() {
        $query = "SELECT d.*, m.name as ministry_name, u.name as director_name 
                  FROM departments d 
                  LEFT JOIN ministries m ON d.ministry_id = m.id 
                  LEFT JOIN users u ON d.director_id = u.id 
                  ORDER BY m.name, d.name";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function find($id) {
        $query = "SELECT d.*, m.name as ministry_name, u.name as director_name 
                  FROM departments d 
                  LEFT JOIN ministries m ON d.ministry_id = m.id 
                  LEFT JOIN users u ON d.director_id = u.id 
                  WHERE d.id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function getByMinistry($ministryId) {
        $query = "SELECT d.*, u.name as director_name 
                  FROM departments d 
                  LEFT JOIN users u ON d.director_id = u.id 
                  WHERE d.ministry_id = :ministry_id 
                  ORDER BY d.name";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':ministry_id', $ministryId);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function findByCodeInMinistry($code, $ministryId) {
        $query = "SELECT d.*, m.name as ministry_name, u.name as director_name 
                  FROM departments d 
                  LEFT JOIN ministries m ON d.ministry_id = m.id 
                  LEFT JOIN users u ON d.director_id = u.id 
                  WHERE d.code = :code AND d.ministry_id = :ministry_id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':code', $code);
        $stmt->bindParam(':ministry_id', $ministryId);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $query = "INSERT INTO departments (ministry_id, name, code, description) 
                  VALUES (:ministry_id, :name, :code, :description)";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':ministry_id', $data['ministry_id']);
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':code', $data['code']);
        $stmt->bindParam(':description', $data['description'] ?? '');
        return $stmt->execute();
    }

    public function update($id, $data) {
        $query = "UPDATE departments SET ministry_id = :ministry_id, name = :name, 
                  code = :code, description = :description";
        
        $params = [
            ':id' => $id,
            ':ministry_id' => $data['ministry_id'],
            ':name' => $data['name'],
            ':code' => $data['code'],
            ':description' => $data['description'] ?? ''
        ];
        
        // Only add director_id if it's provided and the column exists
        if (isset($data['director_id'])) {
            $query .= ", director_id = :director_id";
            $params[':director_id'] = $data['director_id'];
        }
        
        $query .= " WHERE id = :id";
        
        $stmt = $this->db->prepare($query);
        return $stmt->execute($params);
    }

    public function delete($id) {
        $query = "DELETE FROM departments WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function getUsers($departmentId) {
        $query = "SELECT u.*, r.name as role_name 
                  FROM users u 
                  LEFT JOIN roles r ON u.role_id = r.id 
                  WHERE u.department_id = :department_id 
                  ORDER BY r.id, u.name";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':department_id', $departmentId);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getReports($departmentId, $filters = []) {
        $query = "SELECT r.*, u.name as user_name, ur.name as role_name 
                  FROM reports r 
                  LEFT JOIN users u ON r.user_id = u.id 
                  LEFT JOIN roles ur ON u.role_id = ur.id 
                  WHERE r.department_id = :department_id";
        
        $params = [':department_id' => $departmentId];
        
        if (!empty($filters['type'])) {
            $query .= " AND r.type = :type";
            $params[':type'] = $filters['type'];
        }
        
        if (!empty($filters['status'])) {
            $query .= " AND r.status = :status";
            $params[':status'] = $filters['status'];
        }
        
        if (!empty($filters['user_id'])) {
            $query .= " AND r.user_id = :user_id";
            $params[':user_id'] = $filters['user_id'];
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

    public function getStatistics($departmentId) {
        $query = "SELECT 
                    COUNT(*) as total_reports,
                    COUNT(CASE WHEN status = 'submitted' THEN 1 END) as pending_reports,
                    COUNT(CASE WHEN status = 'approved' THEN 1 END) as approved_reports,
                    COUNT(CASE WHEN report_date >= CURDATE() - INTERVAL 7 DAY THEN 1 END) as reports_this_week,
                    COUNT(CASE WHEN report_date >= CURDATE() - INTERVAL 30 DAY THEN 1 END) as reports_this_month
                  FROM reports 
                  WHERE department_id = :department_id";
        
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':department_id', $departmentId);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }
}
