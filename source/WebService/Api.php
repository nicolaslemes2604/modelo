<?php

namespace Source\WebService;

use Source\Core\JWTToken;
use Source\Models\UserType;

class Api
{
    protected $headers;
    protected $response;
    protected $userAuth;

    public function __construct()
    {
        header('Content-Type: application/json; charset=UTF-8');
        $this->headers = getallheaders();
    }

    protected function call(int $code, string $status = null, string $message = null, $type = null): Api
    {
        http_response_code($code);
        if (!empty($status)) {
            $this->response = [
                "code" => $code,
                "type" => $type,
                "status" => $status,
                "message" => (!empty($message) ? $message : null)
            ];
        }
        return $this;
    }

    protected function back(array $data = null): Api
    {
        if ($data) {
            $this->response["data"] = $data;
        }
        echo json_encode($this->response, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        return $this;
    }

    protected function auth(): void
    {
        $token = $_COOKIE['token'] ?? null;

        if (!$token) {
            $this->call(401, "unauthorized", "Token não fornecido", "error")->back();
            exit();
        }

        $jwt = new JWTToken();
        $decoded = $jwt->decode($token);

        if (!$decoded) {
            $this->call(401, "unauthorized", "Token inválido ou expirado", "error")->back();
            exit();
        }

        $this->userAuth = $decoded->data;

    }

    protected function isAdmin(): bool
    {
        $this->auth();
        return (int) $this->userAuth->id_user_type === UserType::ADMIN;
    }

    protected function isSelf(int $userId): bool
    {
        return $this->userAuth->id === $userId;
    }

    protected function validateRequired(array $data, array $required): bool
    {
        foreach ($required as $field) {
            if (!isset($data[$field]) || $data[$field] === '') {
                return false;
            }
        }

        return true;
    }

    protected function validateAllowed(array $data, array $allowed): array
    {
        $fields = [];
        foreach ($allowed as $field) {
            if (!isset($data[$field])) {
                continue;
            }

            $value = trim((string) $data[$field]);
            if ($value === "") {
                continue;
            }

            $fields[$field] = $value;
        }
        return $fields;
    }
}