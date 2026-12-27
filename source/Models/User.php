<?php

namespace Source\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Source\Models\UserType;
use Illuminate\Database\Capsule\Manager as Capsule;

class User extends Model
{
    use softDeletes;
    public string $errorMessage;
    protected $fillable = [
        'id_user_type',
        'name',
        'email',
        'phone',
        'photo',
        'active',
        'password'
    ];

    public function getErrorMessage(): ?string
    {
        return $this->errorMessage;
    }
    public function insert(): bool
    {
        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $this->errorMessage = "E-mail inválido";
            return false;
        }

        if (User::where('email', $this->email)->exists()) {
            $this->errorMessage = "E-mail já cadastrado";
            return false;
        }

        if (
            !preg_match('/[A-Za-z]/', $this->password) ||
            !preg_match('/[0-9]/', $this->password)
        ) {
            $this->errorMessage = "Senha inválida";
            return false;
        }

        $this->password = password_hash(
            $this->password,
            PASSWORD_DEFAULT
        );

        try {
            $user = User::create([
                'id_user_type' => UserType::COMMON,
                'name' => $this->name,
                'email' => $this->email,
                'password' => $this->password,
                'photo' => $this->photo,
                'phone' => $this->phone
            ]);

            $this->id = $user->id;

            return true;

        } catch (\Throwable $e) {
            $this->errorMessage = "Erro ao inserir usuário: {$e->getMessage()}";
            return false;
        }
    }

    public function isAdmin(): bool
    {
        return (int) $this->id_user_type === UserType::ADMIN;
    }
    public function userType()
    {
        return $this->belongsTo(UserType::class, 'user_type_id');
    }

}