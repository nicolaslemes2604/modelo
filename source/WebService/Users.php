<?php

namespace Source\WebService;

use Source\Models\User;
use Source\Models\UserSoft;
use Source\Models\ValueObjects\UserType;
use Source\Core\JWTToken;

class Users extends Api
{
    public function listUsers(): void
    {
        $this->auth();
        $isAdmin = $this->isAdmin();

        if (!$isAdmin) {
            $this->call(403, "forbidden", "You don't have permission to list users", "error")->back();
            return;
        }
        $result = User::all()->toArray();

        $this->call(200, "success", "Lista de usuários", "success")
            ->back($result);
    }

    public function listUserById(array $data): void
    {
        $this->auth();
        $isAdmin = $this->isAdmin();
        $id = $data['id'];

        if (!$isAdmin) {
            $this->call(403, "forbidden", "You don't have permission to list users", "error")->back();
            return;
        }
        if (!isset($id) || !filter_var($id, FILTER_VALIDATE_INT)) {
            $this->call(400, "bad_request", "ID inválido", "error")->back();
            return;
        }

        $result = User::find($id);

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

        $user = new User();

        $user->id_user_type = $data['id_user_type'];
        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->password = $data['password'];

        if (!$user->insert()) {
            $this->call(500, "internal_server_error", $user->getErrorMessage(), "error")->back();
            return;
        }

        $this->call(201, "created", "Usuário criado com sucesso", "success")
            ->back();

    }

    public function deleteUser(?array $data): void
    {
        if (!isset($data["id"]) || !filter_var($data["id"], FILTER_VALIDATE_INT)) {
            $this->call(400, "bad_request", "ID inválido", "error")->back();
            return;
        }


        $this->auth();
        $isAdmin = $this->isAdmin();

        $isSelf = $this->isSelf($data["id"]);

        if (!$isAdmin && !$isSelf) {
            $this->call(403, "forbidden", "Você não tem permissão para excluir usuários", "error")->back();
            return;
        }

        if (!isset($data["id"]) || !filter_var($data["id"], FILTER_VALIDATE_INT)) {
            $this->call(400, "bad_request", "ID inválido", "error")->back();
            return;
        }

        $user = User::where('id', $data['id'])->first();
        $result = $user->delete();
        if (!$result) {
            $this->call(500, "internal_server_error", $user->getErrorMessage(), "error")->back();
            return;
        }

        $this->call(200, "success", "Usuário excluído com sucesso", "success")
            ->back();
    }

    public function updateUser(array $data): void
    {
        if (!isset($data["id"]) || !filter_var($data["id"], FILTER_VALIDATE_INT)) {
            $this->call(400, "bad_request", "ID inválido", "error")->back();
            return;
        }

        $allowed = ["name", "photo", "phone"];
        $fields = [];

        $this->auth();
        $isAdmin = $this->isAdmin();

        if (!$isAdmin) {
            $this->call(403, "forbidden", "Você não tem permissão para atualizar", "error")->back();
            return;
        }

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

        $user = User::find($data['id']);

        $result = $user->update($fields);

        if (!$result) {
            $this->call(500, "internal_server_error", $user->getErrorMessage(), "error")->back();
            return;
        }

        $this->call(200, "success", "Salvo com sucesso", "success")
            ->back();
    }

    public function login(array $data): void
    {

        if (empty($data["email"]) || empty($data["password"])) {
            $this->call(400, "bad_request", "Credenciais inválidas", "error")->back();
            return;
        }

        $user = User::where('email', $data['email'])->first();

        if (!$user || !password_verify($data["password"], $user->password)) {
            $this->call(401, "unauthorized", "Email ou senha inválida", "error")->back();
            return;
        }

        $jwt = new JWTToken();
        $token = $jwt->create([
            "id" => $user->id,
            "email" => $user->email,
            "name" => $user->name,
            "photo" => $user->photo,
            "phone" => $user->phone,
            "id_user_type" => $user->id_user_type
        ]);

        setcookie("token", $token, [
            "expires" => time() + 3600,
            "path" => "/virtus/",
            "httponly" => true,
            "secure" => false,
            "samesite" => "Lax"
        ]);

        $this->call(200, "success", "Login realizado com sucesso", "success")
            ->back();

    }
}