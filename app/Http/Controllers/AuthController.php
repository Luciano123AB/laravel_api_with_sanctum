<?php

namespace App\Http\Controllers;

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
            return response()->json(
                [
                    "error" => "Unauthorized"
                ],
                401
            );
        }

        //Authenticate user:
        $user = auth()->user();
        $token = $user->createToken($user->name)->plainTextToken;

        //Return the access token for the api requests:
        return response()->json(["token" => $token]);
    }
}
