<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Generate JWT token
        $token = JWTAuth::fromUser($user);

        return redirect()->route('dashboard')
            ->cookie('token', $token, 60 * 24 * 7); // 7 days
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Attempt login dengan JWT
        $token = JWTAuth::attempt($credentials);

        if (!$token) {
            return back()
                ->withErrors(['email' => 'Invalid credentials'])
                ->withInput();
        }

        return redirect()->route('dashboard')
            ->cookie('token', $token, 60 * 24 * 7); // 7 days
    }

    public function logout(Request $request)
    {
        try {
            $token = $request->cookie('token');
            if ($token) {
                JWTAuth::setToken($token)->invalidate();
            }
        } catch (\Exception $e) {
            // Ignore if already logged out
        }

        return redirect()->route('login')
            ->withCookie(cookie()->forget('token'))
            ->with('success', 'Logged out successfully');
    }
}
