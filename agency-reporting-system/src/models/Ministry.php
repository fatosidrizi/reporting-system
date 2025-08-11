<?php
namespace App\Models;

class Ministry {
    private $db;

    public function __construct() {
        global $pdo;
        $this->db = $pdo;
    }

    public function getAll() {
        $query = "SELECT m.*, u.name as director_name 
                  FROM ministries m 
                  LEFT JOIN users u ON m.director_id = u.id 
                  ORDER BY m.name";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function find($id) {
        $query = "SELECT m.*, u.name as director_name 
                  FROM ministries m 
                  LEFT JOIN users u ON m.director_id = u.id 
                  WHERE m.id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function findByCode($code) {
        $query = "SELECT m.*, u.name as director_name 
                  FROM ministries m 
                  LEFT JOIN users u ON m.director_id = u.id 
                  WHERE m.code = :code";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':code', $code);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $query = "INSERT INTO ministries (name, code, description) 
                  VALUES (:name, :code, :description)";
        $stmt = $this->db->prepare($query);
        
        // Use bindValue instead of bindParam for direct values
        $stmt->bindValue(':name', $data['name']);
        $stmt->bindValue(':code', $data['code']);
        $stmt->bindValue(':description', $data['description'] ?? '');
        return $stmt->execute();
    }

    public function update($id, $data) {
        $query = "UPDATE ministries SET name = :name, code = :code, description = :description";
        
        $params = [
            ':id' => $id,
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
        $query = "DELETE FROM ministries WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }

    public function getDepartments($ministryId) {
        $query = "SELECT d.*, u.name as director_name 
                  FROM departments d 
                  LEFT JOIN users u ON d.director_id = u.id 
                  WHERE d.ministry_id = :ministry_id 
                  ORDER BY d.name";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':ministry_id', $ministryId);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getUsers($ministryId) {
        $query = "SELECT u.*, r.name as role_name, d.name as department_name 
                  FROM users u 
                  LEFT JOIN roles r ON u.role_id = r.id 
                  LEFT JOIN departments d ON u.department_id = d.id 
                  WHERE u.ministry_id = :ministry_id 
                  ORDER BY r.id, u.name";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':ministry_id', $ministryId);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getReports($ministryId, $filters = []) {
        $query = "SELECT r.*, u.name as user_name, d.name as department_name 
                  FROM reports r 
                  LEFT JOIN users u ON r.user_id = u.id 
                  LEFT JOIN departments d ON r.department_id = d.id 
                  WHERE r.ministry_id = :ministry_id";
        
        $params = [':ministry_id' => $ministryId];
        
        if (!empty($filters['department_id'])) {
            $query .= " AND r.department_id = :department_id";
            $params[':department_id'] = $filters['department_id'];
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
}
