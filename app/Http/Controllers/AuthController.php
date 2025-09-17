<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Branch; // <-- Make sure to import the Branch model
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function create()
    {
        // 1. Fetch all branches from the database
        $branches = Branch::all();

        // 2. Pass the branches to the view using an associative array
        return view('auth.login', ['branches' => $branches]);
    }

    /**
     * Handle a user login request for a traditional web form.
     */
    public function store(Request $request)
    {
        $request->validate([
            'branch_id' => 'required|integer|exists:branches,id',
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('branch_id', 'username', 'password');

        

        throw ValidationException::withMessages([
            'username' => __('auth.failed'),
        ]);
    }

    /**
     * Handle a user logout request.
     */
    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
    public function login(Request $request)
    {
        // 1. Validate the incoming data
        $credentials = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'username' => 'required',
            'password' => 'required',
        ]);

        // 2. Attempt to log the user in
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // 3. On success, redirect to the welcome page (POS screen)
            return redirect()->intended('/')->with('success', 'Logged in successfully!');
        }

        // 4. If login fails, send them back with an error
        return back()->withErrors([
            'username' => 'The provided credentials do not match our records.',
        ])->onlyInput('username', 'branch_id');
    }
    public function logout(Request $request)
    {
        // 1. Log the user out
        Auth::logout();

        // 2. Invalidate their session
        $request->session()->invalidate();

        // 3. Regenerate the CSRF token
        $request->session()->regenerateToken();

        // 4. Redirect them to the login page
        return redirect('/');
    }
    public function register(Request $request)
    {
        // 1. Validate the user's input
        $validatedData = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'username'  => 'required|string|max:255|unique:users',
            'password'  => 'required|string|min:8|confirmed',
        ]);

        // 2. Create the new user
        $user = User::create([
            'branch_id' => $validatedData['branch_id'],
            'username'  => $validatedData['username'],
            'password'  => Hash::make($validatedData['password']), // IMPORTANT: Always hash passwords!
        ]);

        // 3. Log the new user in automatically
        Auth::login($user);

        // 4. Redirect to the welcome page with a success message
        return redirect('/')->with('success', 'User created successfully!');
    }
}

