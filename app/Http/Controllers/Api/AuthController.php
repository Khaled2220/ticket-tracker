<?php

namespace App\Http\Controllers\Api;

use App\Services\AuthService;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    public function __construct(private AuthService $authService)
    {
        //
    }

    public function login(LoginRequest $request): JsonResponse
    {
        return response()->json($this->authService->loginApi($request->validated()));
    }

    public function logout(Request $request): JsonResponse
    {
        $this->authService->logoutApi($request->user());

        return response()->json(['message' => 'Logout successful.',]);
    }
}
