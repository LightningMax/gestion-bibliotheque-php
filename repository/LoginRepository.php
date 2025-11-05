<?php
namespace App\Repository;

use App\Model\Utilisateur;
use PDO;

class LoginRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }
    
    public function trouverParEmail(string $email): ?Utilisateur
    {
        $stmt = $this->pdo->prepare("SELECT * FROM utilisateurs WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            return new Utilisateur($row['nom'], $row['email'], $row['password'], (int)$row['id']);
        }

        return null;
    }
}
