<?php
class PropertyModel {
    private $conn;
    private $table = 'properties';
    public function __construct($db) {
        $this->conn = $db;
    }

    public function getAll(){
        $stmt = $this->conn->prepare('SELECT id, title, address, created_at FROM ' . $this->table . ' ORDER BY created_at DESC');
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($data){
        $sql = 'INSERT INTO ' . $this->table . ' (title, address, owner_name, created_at) VALUES (:title, :address, :owner_name, NOW())';
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':title', $data['title'] ?? '');
        $stmt->bindValue(':address', $data['address'] ?? '');
        $stmt->bindValue(':owner_name', $data['owner_name'] ?? '');
        return $stmt->execute();
    }
}
