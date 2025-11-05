<?php
namespace App\Controller;

use App\Repository\LivreRepository;
use App\Repository\UtilisateurRepository;
use App\Model\Utilisateur;
use PDO;

class DashboardController
{
    private LivreRepository $livreRepo;
    private UtilisateurRepository $userRepo;

    public function __construct()
    {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }

        $pdo = new PDO('mysql:host=localhost;dbname=bibliotheque;charset=utf8', 'test', 'test');
        $this->livreRepo = new LivreRepository($pdo);
        $this->userRepo = new UtilisateurRepository($pdo);
    }

    public function index(): void
    {
        $livres = $this->livreRepo->trouverTous();
        $user_nom = $_SESSION['user_nom'] ?? 'Utilisateur';
        require __DIR__ . '/../view/dashboard.php';
    }

    public function edit(): void
    {
        $message = '';
        $user_id = $_SESSION['user_id'];
        $utilisateur = $this->userRepo->trouverParId($user_id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = $_POST['nom'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            if (!empty($nom) && !empty($email)) {
                // Si le password est vide, on garde l'ancien
                if (empty($password)) {
                    $password = $utilisateur->getPassword();
                }

                $utilisateur->setNom($nom);
                $utilisateur->setEmail($email);
                $utilisateur->setPassword($password);

                $this->userRepo->update($utilisateur);

                // Mettre à jour la session
                $_SESSION['user_nom'] = $nom;

                header('Location: index.php?action=dashboard');
                exit;
            } else {
                $message = "Veuillez remplir tous les champs.";
            }
        }

        require __DIR__ . '/../view/editUser.php';
    }
}
