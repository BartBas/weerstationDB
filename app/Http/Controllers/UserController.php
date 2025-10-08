<?php

namespace App\Http\Controllers;

use App\Http\Requests\ChangePasswordRequest;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        $credentials = $request->validated();

        $user = $request->user();

        if (Hash::check($credentials['oldPassword'], $user->password)) {

            $user->password = $credentials['newPassword'];
            $user->save();

            return response()->json(['username' => $user->username]);
        }

        throw new Exception('Old password is incorrect');
    }
}
