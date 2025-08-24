<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Userdetail;

class UserController extends Controller
{
    // Show registration form
    public function showRegisterForm() {
        return view('register');
    }

    // Handle form submission
    public function register(Request $request) {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'phone' => 'required'
        ]);

        // Insert into database
        Userdetail::create($request->all());

        return redirect('/login')->with('success', 'Registration successful! Please login.');

    }

    // Show login form
    public function showLoginForm() {
        return view('login');
    }

    // Handle login
    public function login(Request $request) {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',

        ]);

        $user = Userdetail::where('name', $request->name)
                    ->where('email', $request->email)
                    ->first();

        if ($user) {
            // Store user in session
            session(['user' => $user]);
            return redirect('/dashboard');
        }

        return back()->with('error', 'Invalid credentials');
    }

    // Dashboard
    public function dashboard() {
        $user = session('user');
        if (!$user) {
            return redirect('/login');
        }
        return view('dashboard', compact('user'));
    }

    // Logout
    public function logout() {
        session()->forget('user');
        return redirect('/login');
    }
}
