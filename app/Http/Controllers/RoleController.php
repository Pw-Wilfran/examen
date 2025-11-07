<?php

namespace App\Http\Controllers;

use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::included()->filter()->sort()->getOrPaginate();

        return response()->json($roles, 200);
    }

    public function store(Request $request)
    {
            $validated = $request->validate([
            'name'   => ['required', 'string']
            ]);

            $role = Role::create($validated);

            return response()->json($role, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $role = Role::findOrFail($id);

        return response()->json($role, 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
            $role = Role::findOrFail($id);

            $validated = $request->validate([
            'name'   => ['required', 'string']
            ]);
            $role->update($validated);

            return response()->json($role);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
        $role->delete();

        return response()->json($role);
    }
}
