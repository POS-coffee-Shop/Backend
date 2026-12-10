<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    //
    // GET: Get all users
    public function index()
    {
        $users = User::latest()->paginate(10);

        return UserResource::collection($users);
    }

    // POST: Create a new user
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['admin', 'cashier', 'manager'])],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $user = User::create($validated);

        return (new UserResource($user))
            ->additional([
                'message' => 'User created successfully',
            ])
            ->response()
            ->setStatusCode(201);
    }

    // GET: Get one user
    public function show(string $id)
    {
        $user = User::findOrFail($id);

        return new UserResource($user);
    }

    // PUT/PATCH: Update user
    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => [
                'sometimes',
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['sometimes', 'required', 'string', 'min:8'],
            'role' => [
                'sometimes',
                'required',
                Rule::in(['admin', 'cashier', 'manager']),
            ],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $user->update($validated);

        return (new UserResource($user->fresh()))
            ->additional([
                'message' => 'User updated successfully',
            ]);
    }

    // DELETE: Delete user
    public function destroy(string $id)
    {
        $user = User::findOrFail($id);

        $user->delete();

        return response()->json([
            'message' => 'User deleted successfully',
        ], 200);
    }
}
