<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\Front\Auth\LoginRequest;
use App\Http\Requests\Front\Auth\RegisterRequest;
use App\Http\Requests\Front\ChangePasswordRequest;
use App\Http\Resources\Front\AuthResource;
use App\Models\User;
use App\Services\Front\AuthService;
use App\Traits\ApiResponseAble;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    use ApiResponseAble;
    public function __construct(public AuthService $authService){}
    public function register(RegisterRequest $request) : JsonResponse
    {
        return $this->authService->register($request);
    }
    public function login(LoginRequest $request) :JsonResponse
    {
        return $this->authService->login($request);
    }
    public function logout() : JsonResponse
    {
        return $this->authService->logout();
    }
    public function profile()
    {
        return $this->authService->profile();
    }
    public function changePassword(ChangePasswordRequest $request) : JsonResponse
    {
        return $this->authService->changePassword($request);
    }
}
