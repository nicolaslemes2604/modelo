<?php
namespace Source\Controllers;

use Source\Core\JWTToken;
use Source\Models\UserType;
use Source\Models\User;

class Auth
{
    protected $user = null;

    public function __construct()
    {
        $this->validateToken();
    }
    protected function validateToken(): ?object
    {
        $token = $_COOKIE['token'] ?? null;

        if (!$token) {
            return null;
        }

        $jwt = new JWTToken();
        $decoded = $jwt->decode($token);

        if (!$decoded) {
            return null;
        }

        $this->setUser($decoded->data);
        return $this->getUser();
    }
    public function login()
    {
        require __DIR__ . "/../../Views/login.php";
    }
    protected function setUser(?object $user)
    {
        $this->user = isset($user->id) ? User::find($user->id) : null;
    }

    public function getUser(): ?object
    {
        return $this->user;
    }
    public function home(): void
    {
        if (!$this->user) {
            header('Location: /virtus/login');
            return;
        }
        if ($this->user->isAdmin()) {
            require __DIR__ . "/../../Views/adm/home.php";
            return;
        }
        require __DIR__ . "/../../Views/home.php";
    }
}