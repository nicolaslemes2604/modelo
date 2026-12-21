<?php
namespace Source\Controllers;

use Source\Core\JWTToken;
use Source\Models\ValueObjects\UserType;

class Auth
{
    protected $user = null;

    public function __construct()
    {
        $this->validateToken();
    }
    protected function validateToken(): void
    {
        $token = $_COOKIE['token'] ?? null;

        if (!$token) {
            return;
        }

        $jwt = new JWTToken();
        $decoded = $jwt->decode($token);

        if (!$decoded) {
            return;
        }

        $this->setUser($decoded->data);
    }
    public function login()
    {
        require __DIR__ . "/../../Views/login.php";
    }
    protected function setUser(?object $user)
    {
        $this->user = $user;
    }

    public function getUser()
    {
        return $this->user;
    }
    public function home()
    {
        $this->validateAuth();

        if ($this->isAdmin()) {
            header('Location: /virtus/adm/home');
            exit();
        }
        require __DIR__ . "/../../Views/home.php";
    }
    public function admHome()
    {
        $this->validateAuth();

        if (!$this->isAdmin()) {
            header('Location: /virtus/home');
            exit();
        }
        require __DIR__ . "/../../Views/adm/home.php";

    }
    protected function isAdmin(): bool
    {
        if (!$this->getUser()) {
            return false;
        }
        return $this->getUser()->id_user_type === UserType::ADMIN;
    }
    protected function validateAuth(): void
    {
        if (!$this->getUser()) {
            header('Location: /virtus/login');
            exit();
        }
    }
}