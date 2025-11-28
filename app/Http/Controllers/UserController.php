<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Models\User;

class UserController extends Controller
{
    //

 // Register (create user)
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email' => ['required','email','max:255','unique:users,email'],
            'password' => ['required','confirmed', Password::min(8)],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        // create token (personal access token)
        $token = $user->createToken('remember_token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ], 201);
    }

    // Login (returns token)
    public function login(Request $request)
    {
        // Validate input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Check user
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        // Create token here
        $token = $user->createToken('api-token')->plainTextToken;

        // Return token in response
        return response()->json([
            'user' => $user,
            'token' => $token
        ]);
    }

    // Logout (revoke current token)
    public function logout(Request $request)
    {
        // for token-based auth (sanctum/personal access tokens)
       $request->user()->currentAccessToken()->delete();


        return response()->json(['message' => 'Logged out']);
    }

    // Show profile
    public function profile(Request $request)
    {
        return response()->json($request->user());
    }

    // Update profile (name, email)
    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['sometimes','string','max:255'],
            'email' => ['sometimes','email','max:255','unique:users,email,'.$user->id],
        ]);

        $user->update($data);

        return response()->json($user);
    }

    // Change password
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password' => ['required','confirmed', Password::min(8)],
        ]);

        $user = $request->user();

        if (! Hash::check($request->current_password, $user->password)) {
            return response()->json(['message' => 'Current password wrong'], 422);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        // Optionally revoke tokens (force re-login)
        $user->tokens()->delete();

        return response()->json(['message' => 'Password changed']);
    }
}


