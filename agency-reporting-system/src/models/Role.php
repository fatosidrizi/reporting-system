<?php
namespace App\Models;

class Role {
    private $db;
    private $id;
    private $name;

    public function __construct() {
        global $pdo;
        $this->db = $pdo;
    }

    public function getId() {
        return $this->id;
    }

    public function getName() {
        return $this->name;
    }

    public function getAll() {
        $stmt = $this->db->prepare("SELECT * FROM roles");
        $stmt->execute();
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    public function find($id) {
        $stmt = $this->db->prepare("SELECT * FROM roles WHERE id = :id");
        $stmt->bindValue(':id', $id);
        $stmt->execute();
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    public function create($name) {
        $stmt = $this->db->prepare("INSERT INTO roles (name) VALUES (:name)");
        $stmt->bindValue(':name', $name);
        return $stmt->execute();
    }

    public function update($id, $name) {
        $stmt = $this->db->prepare("UPDATE roles SET name = :name WHERE id = :id");
        $stmt->bindValue(':name', $name);
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM roles WHERE id = :id");
        $stmt->bindValue(':id', $id);
        return $stmt->execute();
    }
}