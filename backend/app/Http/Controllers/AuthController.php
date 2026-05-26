<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Jobs\InviteUser;
use App\Models\Invite;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function invite(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => ['required'],
            'email' => ['required', 'email'],
            'role' => ['required', Rule::enum(UserRole::class)],
            'organization_id' => ['nullable', 'exists:organizations,id'],
            'message' => ['nullable'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $data = $validator->validated();

        // Create the invitation in the database.
        $inv = new Invite($data);

        $inv->invited_by = Auth::id();
        $inv->token = Str::random(64);
        $inv->expires_at = now()->addDays(7);
        $inv->save();

        InviteUser::dispatch($inv);

        return response()->json([
            'message' => 'Invited user',
            'invite_id' => $inv->id,
        ]);
    }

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
