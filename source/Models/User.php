<?php

namespace Source\Models;

use Source\Core\Connect;
use Source\Core\Model;
use PDO;
use PDOException;

class User extends Model
{
    protected $id;
    public const TYPE_ADMIN = 1;
    public const TYPE_COMMON = 2;
    protected $id_user_type;
    protected $name;
    protected $email;
    protected $password;
    protected $photo;
    protected $phone;
    protected $table = 'users';

    public function __construct(
        int $id = null,
        int $id_user_type = User::TYPE_COMMON,
        string $name = null,
        string $email = null,
        string $password = null,
        string $photo = null,
        string $phone = null
    ) {
        $this->id = $id;
        $this->id_user_type = $id_user_type;
        $this->name = $name;
        $this->email = $email;
        $this->password = $password;
        $this->photo = $photo;
        $this->phone = $phone;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getid_user_type(): ?int
    {
        return $this->id_user_type;
    }

    public function setid_user_type(?int $id_user_type): void
    {
        $this->id_user_type = $id_user_type;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(?string $name): void
    {
        $this->name = $name;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): void
    {
        $this->email = $email;
    }

    public function getPassword(): ?string
    {
        return $this->password;
    }

    public function setPassword(?string $password): void
    {
        $this->password = $password;
    }

    public function getPhoto(): ?string
    {
        return $this->photo;
    }

    public function setPhoto(?string $photo): void
    {
        $this->photo = $photo;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }
    public function setPhone(?string $phone): void
    {
        $this->phone = $phone;
    }

    public function login()
    {
        echo "Olá, {$this->name}! Você está logado!";
    }

    public function insert(): bool
    {
        if (!filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $this->errorMessage = "E-mail inválido";
            return false;
        }

        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = Connect::getInstance()->prepare($sql);
        $stmt->bindValue(":email", $this->email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $this->errorMessage = "E-mail já cadastrado";
            return false;
        }

        if (!preg_match('/[A-Za-z]/', $this->password) || !preg_match('/[0-9]/', $this->password)) {
            $this->errorMessage = "Senha inválida";
            return false;
        }
        $this->password = password_hash($this->password, PASSWORD_DEFAULT);

        if (!parent::insert()) {
            $this->errorMessage = "Erro ao inserir o registro: {$this->getErrorMessage()}";
            return false;
        }

        return true;
    }

    public function updateById(): bool
    {
        $sql = "SELECT * FROM users WHERE id = :id";
        $stmt = Connect::getInstance()->prepare($sql);
        $stmt->bindValue(":id", $this->getId());
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row == 0) {
            $this->errorMessage = "Nenhum usuário encontrado";
            return false;
        }

        $this->setName($this->getName() ?: $row["name"]);
        $this->setPhone($this->getPhone() ?: $row["phone"]);
        $this->setPhoto($this->getPhoto() ?: $row["photo"]);
        $this->setEmail($row["email"]);
        $this->setPassword($row["password"]);
        $this->setid_user_type($row["id_user_type"]);

        if (!parent::updateById()) {
            $this->errorMessage = "Erro ao atualizar o registro: {$this->getErrorMessage()}";
            return false;
        }

        return true;

    }
    public function findByEmail(string $email): bool
    {
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = Connect::getInstance()->prepare($sql);
        $stmt->bindValue(":email", $email);

        try {
            $stmt->execute();
            $result = $stmt->fetch();
            if (!$result) {
                return false;
            }
            $this->id = $result->id;
            $this->id_user_type = $result->id_user_type;
            $this->name = $result->name;
            $this->email = $result->email;
            $this->password = $result->password;
            $this->photo = $result->photo;

            return true;
        } catch (PDOException $e) {
            $this->errorMessage = "Erro ao buscar o registro: {$e->getMessage()}";
            return false;
        }

    }

}