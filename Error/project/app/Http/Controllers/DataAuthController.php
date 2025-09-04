<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\DataAuthService;
use App\Models\Data;

class DataAuthController extends Controller
{
    protected $authService;

    public function __construct(DataAuthService $authService)
    {
        $this->authService = $authService;
    }

    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|string|unique:datas,username',
            'email' => 'required|email|unique:datas,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = $this->authService->register($request->only('username', 'email', 'password'));

        return response()->json([
            'message' => 'Registration successful',
            'user' => $user,
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = $this->authService->login($request->email, $request->password);

        if (!$user) {
            return response()->json(['error' => 'Invalid credentials'], 401);
        }

        // Create token for user
        $token = $user->createToken('auth_token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'access_token' => $token,
            'token_type' => 'Bearer',
            'user' => $user,
        ]);
    }

    public function logout(Request $request)
    {
        // Revoke current token
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out successfully']);
    }
    public function getAllUsers()
{
    $users = \App\Models\Data::all();

    return response()->json([
        'users' => $users
    ]);
}
     public function profile(Request $request)
{
    // Return authenticated user's profile info
    return response()->json([
        'id' => $request->user()->id,
        'username' => $request->user()->username,
        'email' => $request->user()->email,
        // add more fields if needed
    ]);
}

       public function showProfile(Request $request)
    {
        $user = $request->user(); // Authenticated user
        return view('admin.profile', compact('user'));
    }

}
