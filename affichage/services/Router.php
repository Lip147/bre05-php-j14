<?php

require_once __DIR__ . '/../controllers/BlogController.php';

class Router
{
    public function handleRequest() : void
    {
        if (empty($_GET['route'])) {
            $controller = new BlogController();
            $controller->index();
            return;
        }

        if (str_contains($_GET['route'], 'articles')) {
            $controller = new BlogController();
            $controller->article();
            return;
        }

        $controller = new BlogController();
        $controller->notFound();
    }
}

?>