<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\RegisterRequest;

class AuthController extends Controller
{
    public function login(LoginRequest $request): JsonResponse
    {
        $credentials = $request->validated();

        $user = User::query()->where('username', $credentials['username'])->get()->first();

        if (Hash::check($credentials['password'], $user->password)) {
            
            $token = $user->createToken('login', ['*'], now()->addDay());
            return response()->json([
                'username' => $user->username,
                'token' => $token->plainTextToken
            ]);
        }

        throw new Exception('Something went wrong logging in');
    }

    public function register(RegisterRequest $request):JsonResponse
    {
        $credentials = $request->validated();

        $user = new User($credentials);
        $user->save();

        return response()->json(['username' => $user->username]);
    }
}
