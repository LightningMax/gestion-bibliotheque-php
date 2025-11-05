<?php
namespace App\Controller;

use App\Repository\LoginRepository;
use PDO;

class LoginController
{
    private LoginRepository $repo;

    public function __construct()
    {
        session_start();
        $pdo = new PDO('mysql:host=localhost;dbname=bibliotheque;charset=utf8', 'test', 'test');
        $this->repo = new LoginRepository($pdo);
    }

    public function login(): void
    {
        $message = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['password'] ?? '';

            if (!empty($email) && !empty($password)) {
                $utilisateur = $this->repo->trouverParEmail($email);

                if ($utilisateur && password_verify($password, $utilisateur->getPassword())) {
                    $_SESSION['user_id'] = $utilisateur->getId();
                    $_SESSION['user_nom'] = $utilisateur->getNom();

                    header('Location: index.php?action=dashboard');
                    exit;
                } else {
                    $message = "Email ou mot de passe incorrect.";
                }
            } else {
                $message = "Veuillez remplir tous les champs.";
            }
        }

        require __DIR__ . '/../view/login.php';
    }

    public static function isLogged(): bool
    {
        session_start();
        return isset($_SESSION['user_id']);
    }

    public static function logout(): void
    {
        session_start();
        session_unset();
        session_destroy();
        header('Location: index.php?action=login');
        exit;
    }
}
