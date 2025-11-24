<?php

namespace App\Services;

use App\Repositories\Contracts\UserRepositoryInterface;
use App\DTO\Auth\LoginRequestDto;
use App\DTO\Auth\LoginResponseDto;
use App\DTO\Auth\MeResponseDto;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class AuthService
{
    protected UserRepositoryInterface $userRepo;

    public function __construct(UserRepositoryInterface $userRepo)
    {
        $this->userRepo = $userRepo;
    }

    /**
     * Login dan mengembalikan LoginResponseDto
     */
    public function login(LoginRequestDto $dto): LoginResponseDto
    {
        $credentials = $dto->toArray();

        try {
            if (!$accessToken = JWTAuth::attempt($credentials)) {
                throw new \Exception('Invalid credentials');
            }

            // Generate refresh token
            $refreshToken = $this->generateRefreshToken($accessToken);

            // Ambil TTL dari config
            $accessTokenTTL = config('jwt.ttl', 60);
            $refreshTokenTTL = config('jwt.refresh_ttl', 20160);

            return new LoginResponseDto(
                accessToken: $accessToken,
                refreshToken: $refreshToken,
                accessTokenExpiration: now()->addMinutes($accessTokenTTL)->toDateTimeString(),
                refreshTokenExpiration: now()->addMinutes($refreshTokenTTL)->toDateTimeString(),
                tokenType: 'bearer'
            );
        } catch (JWTException $e) {
            throw new \Exception('Could not create token: ' . $e->getMessage());
        }
    }

    /**
     * Mengambil data user + roles + permissions sebagai MeResponseDto
     */
    public function getMe(int $userId): MeResponseDto
    {
        $user = $this->userRepo->findByIdWithPermissions($userId);

        if (!$user) {
            throw new \Exception("User not found");
        }

        // Format permissions
        $permissions = [];
        foreach ($user->roles as $role) {
            foreach ($role->permissions as $perm) {
                $permissions[] = [
                    'module' => $perm->module->name ?? null,
                    'create' => (bool) $perm->create,
                    'read'   => (bool) $perm->read,
                    'update' => (bool) $perm->update,
                    'delete' => (bool) $perm->delete,
                    'print'  => (bool) $perm->print,
                ];
            }
        }

        $data = [
            'user' => [
                'user_id' => $user->user_id,
                'name' => $user->name,
                'email' => $user->email,
            ],
            'roles' => $user->roles->map(function ($r) {
                return [
                    'role_id' => $r->role_id,
                    'name' => $r->name,
                ];
            })->toArray(),
            'permissions' => $permissions,
        ];

        return MeResponseDto::fromArray($data);
    }

    /**
     * Generate refresh token
     * Karena stateless, kita bisa generate token baru dengan TTL lebih panjang
     */
    private function generateRefreshToken(string $accessToken): string
    {
        try {
            // Parse token untuk ambil user
            $user = JWTAuth::setToken($accessToken)->authenticate();

            // Generate token baru dengan custom TTL untuk refresh
            $customClaims = ['type' => 'refresh'];

            return JWTAuth::customClaims($customClaims)
                ->fromUser($user);
        } catch (JWTException $e) {
            throw new \Exception('Could not generate refresh token');
        }
    }
}
