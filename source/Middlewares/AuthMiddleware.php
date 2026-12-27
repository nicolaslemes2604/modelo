<?php
namespace Source\Middlewares;

use CoffeeCode\Router\Router;
use Source\Controllers\Auth;

class AuthMiddleware
{
    public function handle(Router $router): bool
    {
        $auth = new Auth(); //verifica se há um token válido

        if (!$auth->getUser()) {
            header('Location: /virtus/login');
            exit();
        }
        return true;
    }
}