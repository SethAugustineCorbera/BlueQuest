<?php

namespace App\Http\Controllers;
use App\Models\Profile;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string|max:255|unique:users',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            // Return JSON so JS can show the errors below the inputs
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Automatically create profile
        $user->profile()->create([
            'username' => $user->username,
            'bio' => '',
            'points' => 0,
            'achievements' => json_encode([]),
        ]);

        Auth::login($user);

        return response()->json(['success' => true, 'message' => 'Registration successful!']);
    }

    public function login(Request $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json(['status' => 'not_found']);
        }

        if (!Hash::check($request->password, $user->password)) {
            return response()->json(['status' => 'wrong_password']);
        }

        Auth::login($user);
        // Determine if this user should be considered an admin
        $adminEmails = array_filter(array_map('trim', explode(',', env('ADMIN_EMAILS', ''))));
        $isAdmin = in_array($user->email, $adminEmails) || $user->id === 1;
        
        return response()->json(['status' => 'ok', 'is_admin' => $isAdmin]);

    }

    public function checkAvailability(Request $request)
    {
        $field = $request->query('field');
        $value = $request->query('value');
        $exists = User::where($field, $value)->exists();

        return response()->json(['available' => !$exists]);
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/');
    }
}
