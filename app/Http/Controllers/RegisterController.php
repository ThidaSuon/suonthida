<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Fetch all branches to display in the dropdown
        $branches = Branch::all();
        return view('auth.register', compact('branches'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validate the incoming data
        $request->validate([
            'branch_id' => ['required', 'exists:branches,id'],
            'username' => ['required', 'string', 'max:255', 'unique:users'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        // 2. Create the new user
        $user = User::create([
            'branch_id' => $request->branch_id,
            'username' => $request->username,
            'password' => Hash::make($request->password),
        ]);

        
        

        // 4. Redirect to the dashboard
        return redirect()->route('dashboard')->with('success', 'Account created successfully!');
    }
}
