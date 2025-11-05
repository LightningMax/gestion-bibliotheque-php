<?php
namespace App\Repository;

use App\Model\Utilisateur;
use PDO;

class UtilisateurRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function emailExiste(string $email): bool
    {
        $stmt = $this->pdo->prepare("SELECT id FROM utilisateurs WHERE email = :email");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch() !== false;
    }

    public function ajouter(Utilisateur $utilisateur): bool
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO utilisateurs (nom, email, password) 
            VALUES (:nom, :email, :password)
        ");

        return $stmt->execute([
            ':nom' => $utilisateur->getNom(),
            ':email' => $utilisateur->getEmail(),
            ':password' => password_hash($utilisateur->getPassword(), PASSWORD_DEFAULT)
        ]);
    }
}
