<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $user = User::included()->filter()->sort()->getOrPaginate();

        return response()->json($user);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
        
            'name' => ['required', 'string'],
            'last_name' => ['required', 'string', 'max:45'],
            'email' => ['required', 'email', 'max:45'],
            'country' => ['required', 'string', 'max:45'],
            'phone' => ['required', 'string', 'max:45'],
            'password' => ['required', 'string', 'min:8'], 

        ]);

        $user = User::create($validated);
        return response()->json($user, 201);
    }

    public function show($id)
    {
        $user = User::findOrFail($id);

        return response()->json($user);
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            
        'name' => ['sometimes', 'string'],
        'last_name' => ['sometimes', 'string', 'max:100'],
        'email' => ['sometimes', 'email', 'max:150'],
        'country' => ['sometimes', 'string', 'max:45'],
        'phone' => ['sometimes', 'string', 'max:45'],
        'password' => ['sometimes', 'string', 'min:8'], 
        
    ]);

        $user->update($validated);
        return response()->json($user);
    }

    public function destroy(User $user)
    {
        $user->delete();

        return $user;
    }
}
