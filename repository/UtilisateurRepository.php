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
    
    public function trouverParId(int $id): ?Utilisateur
    {
        $stmt = $this->pdo->prepare("SELECT * FROM utilisateurs WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return new Utilisateur(
                $row['nom'],
                $row['email'],
                $row['password'],
                (int)$row['id']
            );
        }

        return null; // Aucun utilisateur trouvé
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

    public function update(Utilisateur $utilisateur): bool
    {
        $sql = "UPDATE utilisateurs 
                SET nom = :nom, email = :email, password = :password
                WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([
            ':nom' => $utilisateur->getNom(),
            ':email' => $utilisateur->getEmail(),
            ':password' => password_hash($utilisateur->getPassword(), PASSWORD_DEFAULT),
            ':id' => $utilisateur->getId()
        ]);
    }
}
