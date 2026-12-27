<?php

namespace Source\WebService;

use Source\Models\User;
use Source\Core\JWTToken;

class Users extends Api
{
    public function listUsers(): void
    {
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
        $this->auth();
        $isAdmin = $this->isAdmin();


        $required = ["name", "email", "password"];

        if (!$this->validateRequired($data, $required) || !$isAdmin) {
            $this->call(500, "internal_server_error", "Erro ao cadastrar usuário", "error")->back();
            return;
        }

        $user = new User();
        $user->fill($data);

        if (!$user->insert()) {
            $this->call(500, "internal_server_error", $user->getErrorMessage(), "error")->back();
            return;
        }

        $this->call(201, "created", "Usuário criado com sucesso", "success")
            ->back();

    }

    public function deleteUser(?array $data): void
    {
        $id = $data['id'] ?? null;
        $this->auth();

        $isAdmin = $this->isAdmin();

        if ($id) {

            if (!$isAdmin && !$this->isSelf($id)) {
                $this->call(403, "forbidden", "Você não tem permissão para excluir esse usuário", "error")->back();
                return;
            }

        } else {
            $id = $this->userAuth->id;
        }

        $user = User::where('id', $id)->first();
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
        $id = $data['id'] ?? null;
        $this->auth();

        $allowed = ["name", "photo", "phone"];
        $fields = [];

        $isAdmin = $this->isAdmin();

        if ($id) {

            if (!$isAdmin && !$this->isSelf($id)) {
                $this->call(403, "forbidden", "Você não tem permissão para atualizar", "error")->back();
                return;
            }

            $id = $data['id'];

        } else {

            $id = $this->userAuth->id;
        }

        $fields = $this->validateAllowed($data, $allowed);

        if (empty($fields)) {
            $this->call(400, "bad_request", "Nenhum campo para atualizar", "error")->back();
            return;
        }

        $user = User::find($id);

        if (!$user) {
            $this->call(500, "internal_server_error", $user->getErrorMessage(), "error")->back();
            return;
        }

        unset($data['id']);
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
        if (!isset($data['email'], $data['password'])) {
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