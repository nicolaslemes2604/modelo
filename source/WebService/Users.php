<?php

namespace Source\WebService;

use Source\Models\User;
use Source\Models\ValueObjects\UserType;
use Source\Core\JWTToken;

class Users extends Api
{
    public function listUsers(): void
    {
        $users = new User();
        $result = $users->findAll();
        foreach ($result as &$user) {
            unset($user["password"]);
        }
        unset($user);
        $this->call(200, "success", "Lista de usuários", "success")
            ->back($result);
    }

    public function listUserById(array $data): void
    {

        if (!isset($data["id"]) || !filter_var($data["id"], FILTER_VALIDATE_INT)) {
            $this->call(400, "bad_request", "ID inválido", "error")->back();
            return;
        }

        $user = new User();
        $result = $user->findById($data['id']);

        if (!$result) {
            $this->call(404, "not_found", "User not found", "error")->back();
            return;
        }

        $this->call(200, "success", "Encontrado com sucesso", "success")->back([
            "name" => $result["name"],
            "email" => $result["email"]
        ]);
    }

    public function createUser(array $data)
    {

        $required = ["name", "email", "password"];

        foreach ($required as $field) {
            if (!isset($data[$field]) || trim((string) $data[$field]) === "") {
                $this->call(400, "bad_request", "Campo obrigatório: {$field}", "error")->back();
                return;
            }
        }

        $user = new User(
            id_user_type: User::TYPE_COMMON,
            name: $data["name"],
            email: $data["email"],
            password: $data["password"],
            photo: $data["photo"] ?? null,
            phone: $data["phone"] ?? null
        );

        if (!$user->insert()) {
            $this->call(500, "internal_server_error", $user->getErrorMessage(), "error")->back();
            return;
        }

        $response = [
            "name" => $user->getName(),
            "email" => $user->getEmail(),
            "photo" => $user->getPhoto(),
            "phone" => $user->getphone()
        ];

        $this->call(201, "created", "Usuário criado com sucesso", "success")
            ->back($response);

    }

    public function deleteUser(?array $data): void
    {
        $this->auth();
        $auth = $this->userAuth;

        $isAdmin = UserType::fromId($auth->id_user_type)->isAdmin();
        $isSelf = $auth->id == $data["id"];

        if (!$isAdmin && !$isSelf) {
            $this->call(403, "forbidden", "Você não tem permissão para excluir usuários", "error")->back();
            return;
        }

        if (!isset($data["id"]) || !filter_var($data["id"], FILTER_VALIDATE_INT)) {
            $this->call(400, "bad_request", "ID inválido", "error")->back();
            return;
        }

        $user = new User();
        $result = $user->deleteById($data['id']);
        if (!$result) {
            $this->call(500, "internal_server_error", $user->getErrorMessage(), "error")->back();
            return;
        }

        $this->call(200, "success", "Usuário excluído com sucesso", "success")
            ->back();
    }

    public function updateUser(array $data): void
    {
        //$this->auth();
        $allowed = ["name", "photo", "phone"];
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

        if (empty($fields)) {
            $this->call(400, "bad_request", "Nenhum campo para atualizar", "error")->back();
            return;
        }

        if (!isset($data["id"]) || !filter_var($data["id"], FILTER_VALIDATE_INT)) {
            $this->call(400, "bad_request", "ID inválido", "error")->back();
            return;
        }

        $user = new User(
            id: $data["id"],
            name: $data["name"] ?? null,
            photo: $data["photo"] ?? null,
            phone: $data["phone"] ?? null
        );

        $result = $user->updateById();

        if (!$result) {
            $this->call(500, "internal_server_error", $user->getErrorMessage(), "error")->back();
            return;
        }

        $this->call(200, "success", "Salvo com sucesso", "success")
            ->back();
    }

    public function login(array $data): void
    {
        // Verificar se os dados de login foram fornecidos
        if (empty($data["email"]) || empty($data["password"])) {
            $this->call(400, "bad_request", "Credenciais inválidas", "error")->back();
            return;
        }

        $user = new User();

        if (!$user->findByEmail($data["email"])) {
            $this->call(401, "unauthorized", "Usuário não encontrado", "error")->back();
            return;
        }

        if (!password_verify($data["password"], $user->getPassword())) {
            $this->call(401, "unauthorized", "Senha inválida", "error")->back();
            return;
        }

        // Gerar o token JWT
        $jwt = new JWTToken();
        $token = $jwt->create([
            "id" => $user->getId(),
            "email" => $user->getEmail(),
            "name" => $user->getName(),
            "photo" => $user->getPhoto(),
            "phone" => $user->getPhone(),
            "id_user_type" => $user->getid_user_type()
        ]);

        // Retornar o token JWT na resposta
        $this->call(200, "success", "Login realizado com sucesso", "success")
            ->back([
                "token" => $token,
                "user" => [
                    "id" => $user->getId(),
                    "id_user_type" => $user->getid_user_type(),
                    "name" => $user->getName(),
                    "email" => $user->getEmail(),
                    "photo" => $user->getPhoto(),
                    "phone" => $user->getPhone()
                ]
            ]);

    }
}