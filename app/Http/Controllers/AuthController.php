<?php

namespace App\Http\Controllers;

use App\Services\ApiResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function login(Request $request) {
        //Validate request:
        $request->validate([
            "email" => "required|email",
            "password" => "required"
        ]);

        //Login attempt:
        $email = $request->input("email");
        $password = $request->input("password");
        $attempt = auth()->attempt([
            "email" => $email,
            "password" => $password
        ]);

        if (!$attempt) {
            return ApiResponse::unanthorized();
        }

        //Authenticate user:
        $user = auth()->user();

        //Assume o tempo de expiração que está configurado no Sanctum:
        // $token = $user->createToken($user->name)->plainTextToken;

        //Definir o tempo de expiração para o token:
        $token = $user->createToken($user->name, ["clients:list", "clients:detail"], now()->addHour())->plainTextToken;

        //Return the access token for the api requests:
        return ApiResponse::success(
            [
                "user" => $user->name,
                "email" => $user->email,
                "token" => $token
            ]
        );
    }

    public function logout(Request $request) {
        $request->user()->tokens()->delete();
        return ApiResponse::success("Logout with success.");
    }
}