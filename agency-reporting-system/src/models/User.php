<?php
namespace App\Models;

class User {
    private $db;

    public function __construct() {
        global $pdo;
        $this->db = $pdo;
    }

    public function findByEmail($email) {
        $query = "SELECT u.*, r.name as role_name, m.name as ministry_name, d.name as department_name 
                  FROM users u 
                  LEFT JOIN roles r ON u.role_id = r.id 
                  LEFT JOIN ministries m ON u.ministry_id = m.id 
                  LEFT JOIN departments d ON u.department_id = d.id 
                  WHERE u.email = :email AND u.is_active = 1";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function findById($id) {
        $query = "SELECT u.*, r.name as role_name, m.name as ministry_name, d.name as department_name 
                  FROM users u 
                  LEFT JOIN roles r ON u.role_id = r.id 
                  LEFT JOIN ministries m ON u.ministry_id = m.id 
                  LEFT JOIN departments d ON u.department_id = d.id 
                  WHERE u.id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    // Legacy methods for compatibility
    public static function findByUsername($username) {
        global $pdo;
        $stmt = $pdo->prepare("SELECT u.*, r.name as role_name, m.name as ministry_name, d.name as department_name 
                               FROM users u 
                               LEFT JOIN roles r ON u.role_id = r.id 
                               LEFT JOIN ministries m ON u.ministry_id = m.id 
                               LEFT JOIN departments d ON u.department_id = d.id 
                               WHERE u.email = :username AND u.is_active = 1");
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_OBJ);
    }

    public function find($id) {
        return $this->findById($id);
    }

    public function getAll($filters = []) {
        $query = "SELECT u.*, r.name as role_name, m.name as ministry_name, d.name as department_name 
                  FROM users u 
                  LEFT JOIN roles r ON u.role_id = r.id 
                  LEFT JOIN ministries m ON u.ministry_id = m.id 
                  LEFT JOIN departments d ON u.department_id = d.id 
                  WHERE 1=1";
        
        $params = [];
        
        if (!empty($filters['ministry_id'])) {
            $query .= " AND u.ministry_id = :ministry_id";
            $params[':ministry_id'] = $filters['ministry_id'];
        }
        
        if (!empty($filters['department_id'])) {
            $query .= " AND u.department_id = :department_id";
            $params[':department_id'] = $filters['department_id'];
        }
        
        if (!empty($filters['role_id'])) {
            $query .= " AND u.role_id = :role_id";
            $params[':role_id'] = $filters['role_id'];
        }
        
        if (isset($filters['is_active'])) {
            $query .= " AND u.is_active = :is_active";
            $params[':is_active'] = $filters['is_active'];
        }
        
        $query .= " ORDER BY m.name, d.name, r.id, u.name";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function create($data) {
        $query = "INSERT INTO users (name, email, password, role_id, ministry_id, department_id, employee_id, phone, is_active) 
                  VALUES (:name, :email, :password, :role_id, :ministry_id, :department_id, :employee_id, :phone, :is_active)";
        $stmt = $this->db->prepare($query);
        
        $stmt->bindParam(':name', $data['name']);
        $stmt->bindParam(':email', $data['email']);
        $stmt->bindParam(':password', isset($data['password_hash']) ? $data['password_hash'] : password_hash($data['password'], PASSWORD_DEFAULT));
        $stmt->bindParam(':role_id', $data['role_id']);
        $stmt->bindParam(':ministry_id', $data['ministry_id']);
        $stmt->bindParam(':department_id', $data['department_id']);
        $stmt->bindParam(':employee_id', $data['employee_id']);
        $stmt->bindParam(':phone', $data['phone']);
        $stmt->bindParam(':is_active', $data['is_active'] ?? 1);
        
        return $stmt->execute();
    }

    public function update($id, $data) {
        $fields = [];
        $params = [':id' => $id];
        
        foreach ($data as $key => $value) {
            if ($key !== 'id') {
                $fields[] = "$key = :$key";
                $params[":$key"] = $value;
            }
        }
        
        if (empty($fields)) {
            return false;
        }
        
        $query = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = :id";
        $stmt = $this->db->prepare($query);
        return $stmt->execute($params);
    }

    public function delete($id) {
        // Soft delete - set is_active to false
        $query = "UPDATE users SET is_active = 0 WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function updateLastLogin($id) {
        $query = "UPDATE users SET last_login = CURRENT_TIMESTAMP WHERE id = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    public function assignRole($userId, $roleId) {
        return $this->update($userId, ['role_id' => $roleId]);
    }

    public function removeRole($userId, $roleId) {
        // For compatibility - in the new system, users always have a role
        return true;
    }

    public function getSubordinates($userId) {
        $user = $this->findById($userId);
        if (!$user) return [];
        
        // Only admins can see other users
        if ($user['role_id'] != 1) {
            return [];
        }
        
        $query = "SELECT u.*, r.name as role_name, m.name as ministry_name, d.name as department_name 
                  FROM users u 
                  LEFT JOIN roles r ON u.role_id = r.id 
                  LEFT JOIN ministries m ON u.ministry_id = m.id 
                  LEFT JOIN departments d ON u.department_id = d.id 
                  WHERE u.is_active = 1 AND u.id != :user_id
                  ORDER BY m.name, d.name, r.id, u.name";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function canViewUser($currentUserId, $targetUserId) {
        if ($currentUserId == $targetUserId) return true;
        
        $currentUser = $this->findById($currentUserId);
        if (!$currentUser) return false;
        
        // Only admins can view other users
        return $currentUser['role_id'] == 1;
    }

    public function findByMinistry($ministryId) {
        $query = "SELECT u.*, r.name as role_name, m.name as ministry_name, d.name as department_name 
                  FROM users u 
                  LEFT JOIN roles r ON u.role_id = r.id 
                  LEFT JOIN ministries m ON u.ministry_id = m.id 
                  LEFT JOIN departments d ON u.department_id = d.id 
                  WHERE u.ministry_id = :ministry_id AND u.is_active = 1 
                  ORDER BY r.id, u.name";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':ministry_id', $ministryId);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function findByDepartment($departmentId) {
        $query = "SELECT u.*, r.name as role_name, m.name as ministry_name, d.name as department_name 
                  FROM users u 
                  LEFT JOIN roles r ON u.role_id = r.id 
                  LEFT JOIN ministries m ON u.ministry_id = m.id 
                  LEFT JOIN departments d ON u.department_id = d.id 
                  WHERE u.department_id = :department_id AND u.is_active = 1 
                  ORDER BY r.id, u.name";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':department_id', $departmentId);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function getByRole($roleId) {
        $query = "SELECT u.*, r.name as role_name, m.name as ministry_name, d.name as department_name 
                  FROM users u 
                  LEFT JOIN roles r ON u.role_id = r.id 
                  LEFT JOIN ministries m ON u.ministry_id = m.id 
                  LEFT JOIN departments d ON u.department_id = d.id 
                  WHERE u.role_id = :role_id AND u.is_active = 1 
                  ORDER BY m.name, d.name, u.name";
        $stmt = $this->db->prepare($query);
        $stmt->bindValue(':role_id', $roleId);
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}