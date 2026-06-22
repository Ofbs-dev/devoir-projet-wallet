<?php
namespace App\Core;

abstract class Controller
{
    protected function __construct() {}

    protected function render(string $view, array $data = []): void
    {
        $viewData = $data;
        require_once dirname(dirname(__DIR__)) . "/Pages/$view";
    }

    protected function redirectUrl(string $uri): void
    {
        $url = WEBROOT . "/$uri";
        header("location: $url");
        exit;
    }

    // Vérifie que l'utilisateur est connecté, sinon redirige vers login
    protected function requireAuth(): void
    {
        if (!isset($_SESSION['user'])) {
            $this->redirectUrl('auth/login');
        }
    }
}
