<?php
namespace App\Repository;

use App\Model\Livre;
use PDO;

class LivreRepository
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function ajouter(string $titre, string $auteur, int $userId): bool
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO livres (titre, auteur, utilisateur_id)
            VALUES (:titre, :auteur, :userId)
        ");
        return $stmt->execute([
            ':titre' => $titre,
            ':auteur' => $auteur,
            ':userId' => $userId
        ]);
    }

    public function trouverTous(): array
    {
        $sql = "SELECT * FROM livres";
        $stmt = $this->pdo->query($sql);
        $livres = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $livres[] = new Livre($row['titre'], $row['auteur'], (int)$row['id']);
        }

        return $livres;
    }

    public function trouverParId(int $id): ?Livre
    {
        $sql = "SELECT * FROM livres WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ? new Livre($row['titre'], $row['auteur'], (int)$row['id']) : null;
    }

    public function supprimer(int $id): bool
    {
        $sql = "DELETE FROM livres WHERE id = :id";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }
}
