<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function authenticate(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $credentials = $validator->validated();

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            // Log failed attempt
            Log::warning('Failed login attempt', [
                'ip' => $request->ip(),
                'email_hash' => $credentials['email']
            ]);

            return response()->json([
                'message' => 'Invalid credentials',
                'errors' => [
                    'email' => ['Your e-mail or password was incorrect.'],
                ],
            ], 401);
        }

        $request->session()->regenerate();

        // Log successful attempt
        Log::info('Successful login', [
            'ip' => $request->ip(),
            'user_id' => $request->user()->id,
        ]);

        return response()->json([
            'message' => 'Logged in',
            'user' => $request->user(),
        ]);
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'message' => 'Logged out',
        ], 200);
    }
}
