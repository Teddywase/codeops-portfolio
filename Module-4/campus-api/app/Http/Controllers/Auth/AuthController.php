<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserRegistrationRequest;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class AuthController extends Controller
{
    public function register(UserRegistrationRequest $request): JsonResponse
    {
        return response()->json([
            'data' => User::create($request->validated()),
            'message' => 'Registration'
        ], 201);
    }

    public function login(): JsonResponse
    {
        return response()->json([
            'message' => 'Login'
        ], 200);
    }
}