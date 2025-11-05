<?php
namespace App\Controller;
use App\Controller\AccueilController;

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
            default:
                echo "<h2>Erreur 404 : page non trouvée</h2>";
                break;
        }
    }
}
