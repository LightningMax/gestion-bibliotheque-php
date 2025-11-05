<?php
namespace App\Controller;

use App\Model\Livre;
use App\Repository\LivreRepository;
use PDO;

class AccueilController
{
    private LivreRepository $livreRepository;

    public function __construct()
    {
        $pdo = new PDO('mysql:host=localhost;dbname=bibliotheque;charset=utf8', 'test', 'test');
        $this->livreRepository = new LivreRepository($pdo);
    }

    public function index(): void
    {
        $livres = $this->livreRepository->trouverTous();

        require __DIR__ . '/../view/accueil.php';
    }
}
