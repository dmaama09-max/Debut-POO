<?php
require_once dirname(__DIR__) . "/Controller/NotesController.php";






class Router
{
    public function dispatch(string $uri): void
    {
        switch ($uri) {
            case '/':
                $controller = new NotesController();
                $controller->acceuil();
                break;

            default:
                http_response_code(404);
                echo "Page non trouvée";
                break;
        }
    }
}