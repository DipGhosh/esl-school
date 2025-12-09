<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
class AuthController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'level' => 'nullable|string|max:50',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'level' => $request->level,
        ]);
        $userData = User::find($user->id);
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
                'errorMessage' => null,
                'data' => $userData,
                'access_token' => $token,
                'errors' => null
            ], 200);
        // return response()->json([
        //     'access_token' => $token,
        //     'token_type' => 'Bearer',
        //     'data' => $userData,
            
        // 'user_role' => $userData->user_role,
        // ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Invalid credentials.'
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
                'errorMessage' => null,
                'data' => $user,
                'access_token' => $token,
                'errors' => null
            ], 200);
    }

    public function adminLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->where('user_role',"admin")->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'errorMessage' => 'Invalid credentials.',
                'data' => $user,
                'errors' => null
            ], 401);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
                'errorMessage' => null,
                'data' => $user,
                'access_token' => $token,
                'errors' => null
            ], 200);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logged out successfully.'
        ]);
    }


}
