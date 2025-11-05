<?php
namespace App\Controller;

use App\Model\Livre;
use App\Repository\LivreRepository;
use App\Db\Database;

class AccueilController
{
    private LivreRepository $livreRepository;

    public function __construct()
    {
        $pdo = $pdo = Database::getConnection();
        $this->livreRepository = new LivreRepository($pdo);
    }

    public function index(): void
    {
        $livres = $this->livreRepository->trouverTous();

        require __DIR__ . '/../view/accueil.php';
    }
}
