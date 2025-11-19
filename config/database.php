<?php
// Database config (PDO)
class Database {
    // private $host = '127.0.0.1';
    private $host = 'localhost';
    private $db_name = 'bayeur_db';
    private $username = 'root';
    private $password = '';
    public $conn;

    public function getConnection(){
        $this->conn = null;
        try{
            $this->conn = new PDO('mysql:host=' . $this->host . ';dbname=' . $this->db_name, $this->username, $this->password);
            $this->conn->exec('set names utf8');
        }catch(PDOException $exception){
            echo json_encode(['error' => $exception->getMessage()]);
            exit;
        }
        return $this->conn;
    }
}
