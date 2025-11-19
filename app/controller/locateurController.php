<?php
require_once __DIR__ . '/../models/LocataireModel.php';
// require_once __DIR__ . '/../config/database.php'; // Fichier pour la connexion PDO

class LocataireController
{
    private Database $db;
    private PDO $pdo;

    public function __construct()
    {
        $this->db = new Database();
        $this->pdo = $this->db->getConnection();
    }

    // Ajouter un locataire
    public function insert(LocataireModel $locataire): bool
    {
        $sql = "INSERT INTO locataires (nom, email, adresse, password) VALUES (:nom, :email, :adresse, :password)";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':nom' => $locataire->getNom(),
            ':email' => $locataire->getEmail(),
            ':adresse' => $locataire->getEmail(),
            ':password' => $locataire->getPassword(),
        ]);
    }

    // Récupérer tous les locataires
    public function getAll()
    {
        $stmt = $this->pdo->query("SELECT * FROM locataires");
        return   $stmt->fetchAll(PDO::FETCH_ASSOC);
        // return array_map(fn($row) => LocataireModel::fromArray($row), $results);
    }

    // Récupérer un locataire par ID
    public function getById(int $id): ?LocataireModel
    {
        $stmt = $this->pdo->prepare("SELECT * FROM locataires WHERE locateur_id = :id");
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        return $data ? LocataireModel::fromArray($data) : null;
    }

    // Mettre à jour un locataire
    public function update(LocataireModel $locataire): bool
    {
        $sql = "UPDATE locataires 
                SET nom = :nom, adresse = :adresse, email = :email, password = :password 
                WHERE locateur_id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':nom' => $locataire->getNom(),
            ':email' => $locataire->getEmail(),
            ':adresse' => $locataire->getAdresse(),
            ':password' => $locataire->getPassword(),
            ':id' => $locataire->getId(),
        ]);
    }

    // Supprimer un locataire
    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM locataires WHERE locateur_id = :id");
        return $stmt->execute([':id' => $id]);
    }
}
