<?php
namespace App\Controller;

use App\Controller\AccueilController;
use App\Controller\RegisterController;
use App\Controller\LoginController;
use \App\Controller\DashboardController;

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
            case 'dashboard':
                $controller = new DashboardController();
                $controller->index();
                break;
            case 'edit-user':
                $controller = new DashboardController();
                $controller->edit();
                break;
            case 'toggle-favori':
                $controller = new \App\Controller\DashboardController();
                $controller->toggleFavori();
                break;
            case 'add-livre':
                $controller = new \App\Controller\DashboardController();
                $controller->addLivre();
                break;
            default:
                echo "<h2>Erreur 404 : page non trouvée</h2>";
                break;
        }
    }
}
