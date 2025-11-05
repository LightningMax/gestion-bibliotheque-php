<?php
namespace App\Controller;

use App\Repository\UtilisateurRepository;
use App\Model\Utilisateur;
use App\Db\Database;

class RegisterController
{
    private UtilisateurRepository $repo;

    public function __construct()
    {
        $pdo = $pdo = Database::getConnection();
        $this->repo = new UtilisateurRepository($pdo);
    }

    public function register(): void
    {
        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nom = $_POST['nom'] ?? '';
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            if (!empty($nom) && !empty($email) && !empty($password)) {
                if ($this->repo->emailExiste($email)) {
                    $message = "Cet email est déjà utilisé.";
                } else {
                    $utilisateur = new Utilisateur($nom, $email, $password);
                    $this->repo->ajouter($utilisateur);
                    header('Location: index.php?action=login');
                    exit;
                }
            } else {
                $message = "Veuillez remplir tous les champs.";
            }
        }

        require __DIR__ . '/../view/register.php';
    }
}
