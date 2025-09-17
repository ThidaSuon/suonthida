<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     * GET /api/users
     */
    public function index()
    {
        return User::with('branch')->get();
    }

    /**
     * Store a newly created resource in storage.
     * POST /api/users
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'branch_id' => 'required|exists:branches,id',
            'username' => 'required|string|max:255|unique:users,username',
            'password' => 'required|string|min:6',
        ]);

        // IMPORTANT: Always hash passwords before saving!
        $validatedData['password'] = Hash::make($validatedData['password']);

        $user = User::create($validatedData);

        return response()->json($user, 201);
    }

    
    public function show(User $user)
    {
        return $user->load('branch');
    }

    /**
     * Update the specified resource in storage.
     * PUT/PATCH /api/users/{user}
     */
    public function update(Request $request, User $user)
    {
        $validatedData = $request->validate([
            'branch_id' => 'sometimes|required|exists:branches,id',
            'username' => [
                'sometimes',
                'required',
                'string',
                'max:255',
                Rule::unique('users')->ignore($user->id), // Check for uniqueness except for the current user
            ],
            'password' => 'sometimes|string|min:6', // Password is not always required on update
        ]);

        // Check if a new password was provided and hash it
        if ($request->has('password')) {
            $validatedData['password'] = Hash::make($validatedData['password']);
        }

        $user->update($validatedData);

        return response()->json($user);
    }

    /**
     * Remove the specified resource from storage.
     * DELETE /api/users/{user}
     */
    public function destroy(User $user)
    {
        $user->delete();

        return response()->noContent();
    }
}