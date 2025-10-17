<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // List all users
    public function index()
    {
        return User::all();
    }

    // Create a new user
    public function store(Request $request)
    {
        $user = User::create($request->only(['name', 'email', 'role']));
        return response()->json($user, 201);
    }

    // Show one user
    public function show($id)
    {
        return User::findOrFail($id);
    }

    // Update an existing user
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $user->update([
            'name'  => $request->name,
            'email' => $request->email,
            'role'  => $request->role,
        ]);

        return response()->json($user);
    }

    // Delete a user
    public function destroy($id)
    {
        User::destroy($id);
        return response()->json(null, 204);
    }
}
