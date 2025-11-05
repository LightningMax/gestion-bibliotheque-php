<?php
namespace App\Controller;

use App\Controller\AccueilController;
use App\Controller\RegisterController;
use App\Controller\LoginController;

class Route
{
    public static function handleRequest(): void
    {
        $action = $_GET['action'] ?? 'accueil';

        switch ($action) {
            case 'accueil':
                $controller = new AccueilController();
                $controller->index();
                break;
            case 'register':
                $controller = new RegisterController();
                $controller->register();
                break;
            case 'login':
                $controller = new LoginController();
                $controller->login();
                break;
            case 'logout':
                LoginController::logout();
                break;
            default:
                echo "<h2>Erreur 404 : page non trouvée</h2>";
                break;
        }
    }
}
