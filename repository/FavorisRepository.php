<?php
namespace App\Repository;

use PDO;
use App\Model\Livre;

class FavorisRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function ajouter(int $userId, int $livreId): bool
    {
        $stmt = $this->pdo->prepare("INSERT INTO favoris (utilisateur_id, livre_id) VALUES (:user, :livre)");
        return $stmt->execute([':user' => $userId, ':livre' => $livreId]);
    }

    public function supprimer(int $userId, int $livreId): bool
    {
        $stmt = $this->pdo->prepare("DELETE FROM favoris WHERE utilisateur_id = :user AND livre_id = :livre");
        return $stmt->execute([':user' => $userId, ':livre' => $livreId]);
    }

    public function trouverFavorisParUtilisateur(int $userId): array
    {
        $stmt = $this->pdo->prepare("
            SELECT l.* 
            FROM livres l
            INNER JOIN favoris f ON l.id = f.livre_id
            WHERE f.utilisateur_id = :user
        ");
        $stmt->execute([':user' => $userId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $livres = [];
        foreach ($rows as $row) {
            $livres[] = new Livre($row['titre'], $row['auteur'], (int)$row['id']);
        }
        return $livres;
    }
}
