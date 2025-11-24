<?php

namespace App\DTO\Auth;

class MeResponseDto
{
    public function __construct(
        public readonly UserDto $user,
        public readonly array $roles,
        public readonly array $permissions
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            user: UserDto::fromArray($data['user']),
            roles: $data['roles'],
            permissions: $data['permissions']
        );
    }

    public function toArray(): array
    {
        return [
            'user' => $this->user->toArray(),
            'roles' => $this->roles,
            'permissions' => $this->permissions,
        ];
    }
}

class UserDto
{
    public function __construct(
        public readonly int $userId,
        public readonly string $name,
        public readonly string $email
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            userId: $data['user_id'],
            name: $data['name'],
            email: $data['email']
        );
    }

    public function toArray(): array
    {
        return [
            'user_id' => $this->userId,
            'name' => $this->name,
            'email' => $this->email,
        ];
    }
}
