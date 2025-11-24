<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AuthService;
use App\DTO\Auth\LoginRequestDto;
use App\Http\Requests\Auth\LoginRequest;
use App\Utils\ApiResponse;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    use ApiResponse;

    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    /**
     * Login
     */
    public function login(LoginRequest $request)
    {
        try {
            $dto = LoginRequestDto::fromRequest($request->validated());

            $response = $this->authService->login($dto);

            return $this->successResponse(
                $response->toArray(),
                'Login successful'
            );
        } catch (\Exception $e) {
            return $this->errorResponse(
                $e->getMessage(),
                401
            );
        }
    }

    /**
     * Get /me data
     */
    public function me()
    {
        try {
            $user = Auth::user();

            if (!$user) {
                return $this->unauthorizedResponse('User not authenticated');
            }

            $response = $this->authService->getMe($user->user_id);

            return $this->successResponse(
                $response->toArray(),
                'User data retrieved successfully'
            );
        } catch (\Exception $e) {
            return $this->errorResponse(
                $e->getMessage(),
                404
            );
        }
    }
}
