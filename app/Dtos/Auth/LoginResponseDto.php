<?php

namespace App\DTO\Auth;

class LoginResponseDto
{
    public function __construct(
        public readonly string $accessToken,
        public readonly string $refreshToken,
        public readonly string $accessTokenExpiration,
        public readonly string $refreshTokenExpiration,
        public readonly string $tokenType = 'bearer'
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            accessToken: $data['access_token'],
            refreshToken: $data['refresh_token'],
            accessTokenExpiration: $data['access_token_expiration'],
            refreshTokenExpiration: $data['refresh_token_expiration'],
            tokenType: $data['token_type'] ?? 'bearer'
        );
    }

    public function toArray(): array
    {
        return [
            'access_token' => $this->accessToken,
            'refresh_token' => $this->refreshToken,
            'access_token_expiration' => $this->accessTokenExpiration,
            'refresh_token_expiration' => $this->refreshTokenExpiration,
            'token_type' => $this->tokenType,
        ];
    }
}
