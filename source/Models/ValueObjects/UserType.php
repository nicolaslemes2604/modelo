<?php

namespace Source\Models\ValueObjects;

final class UserType
{
    public const ADMIN = 1;
    public const COMMON = 2;

    private int $id;
    private string $name;

    private function __construct(int $id, string $name)
    {
        $this->id = $id;
        $this->name = $name;
    }

    public static function fromId(?string $id): self
    {
        return match ((int) $id) {
            self::ADMIN => new self(self::ADMIN, 'Administrador'),
            self::COMMON => new self(self::COMMON, 'Comum'),
            default => throw new \InvalidArgumentException("Tipo de usuário inválido: {$id}"),
        };
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function isAdmin(): bool
    {
        return $this->id === self::ADMIN;
    }
}