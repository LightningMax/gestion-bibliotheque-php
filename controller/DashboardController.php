<?php
namespace App\Controller;

use App\Repository\LivreRepository;
use App\Repository\UtilisateurRepository;
use App\Model\Utilisateur;
use App\Repository\FavorisRepository;

use App\Db\Database;

class DashboardController
{
    private LivreRepository $livreRepo;
    private UtilisateurRepository $userRepo;
    private FavorisRepository $favorisRepo;

    public function __construct()
    {
        session_start();
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?action=login');
            exit;
        }

        $pdo = $pdo = Database::getConnection();
        $this->livreRepo = new LivreRepository($pdo);
        $this->userRepo = new UtilisateurRepository($pdo);
        $this->favorisRepo = new FavorisRepository($pdo);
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

    public function toggleFavori(): void
    {
        $userId = $_SESSION['user_id'];
        $livreId = (int)($_POST['livre_id'] ?? 0);

        if ($livreId > 0) {
            $favoris = $this->favorisRepo->trouverFavorisParUtilisateur($userId);
            $existe = false;
            foreach ($favoris as $livre) {
                if ($livre->getId() === $livreId) {
                    $existe = true;
                    break;
                }
            }

            if ($existe) {
                $this->favorisRepo->supprimer($userId, $livreId);
            } else {
                $this->favorisRepo->ajouter($userId, $livreId);
            }
        }

        header('Location: index.php?action=dashboard');
        exit;
    }

    // Méthode pour récupérer les favoris de l'utilisateur connecté
    public function mesFavoris(): array
    {
        return $this->favorisRepo->trouverFavorisParUtilisateur($_SESSION['user_id']);
    }

    public function addLivre(): void
    {
        $message = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titre = trim($_POST['titre'] ?? '');
            $auteur = trim($_POST['auteur'] ?? '');

            if ($titre === '' || $auteur === '') {
                $message = "Veuillez remplir le titre et l'auteur.";
            } else {
                $this->livreRepo->ajouter($titre, $auteur, $_SESSION['user_id']);
                $message = "Livre ajouté avec succès !";
            }
        }

        $livres = $this->livreRepo->trouverTous();
        $user_nom = $_SESSION['user_nom'] ?? 'Utilisateur';
        require __DIR__ . '/../view/dashboard.php';
    }

}
