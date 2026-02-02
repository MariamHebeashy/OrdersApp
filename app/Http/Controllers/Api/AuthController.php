<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $user = User::create([
            'name' => $request->get('name'),
            'email' => $request->get('email'),
            'password' => Hash::make($request->get('password')),
        ]);

        try {
            $token = JWTAuth::fromUser($user);
        } catch (JWTException $e) {
            return response()->failure(message: 'Could not create token', code: 500);
        }

        return response()->success(
            message: 'you are registered successfully',
            data: [
                'token' => $token,
                'user' => $user,
            ],
            code: 201
        );
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->only('email', 'password');

        try {
            if (!$token = JWTAuth::attempt($credentials)) {
                return response()->failure(message: 'Invalid credentials', code: 401);
            }
        } catch (JWTException $e) {
            return response()->failure(message: 'Could not create token', code: 500);
        }

        return response()->success(
            message: 'you have successfully logged in',
            data: [
                'token' => $token,
                'expires_in' => auth('api')->factory()->getTTL() * 60,
            ]
        );
    }
}
