<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        return response()->json(User::with(['persona', 'roles'])->get());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'persona_id' => 'required|exists:personas,id|unique:users,persona_id',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'estado' => 'sometimes|boolean',
        ]);
        $data['password'] = Hash::make($data['password']);
        $user = User::create($data);
        return response()->json($user->load(['persona', 'roles']), 201);
    }

    public function show(User $user)
    {
        return response()->json($user->load(['persona', 'roles']));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'persona_id' => 'sometimes|required|exists:personas,id|unique:users,persona_id,' . $user->id,
            'email' => 'sometimes|required|email|unique:users,email,' . $user->id,
            'password' => 'sometimes|string|min:6',
            'estado' => 'sometimes|boolean',
            'ultimo_acceso' => 'nullable|date',
        ]);
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }
        $user->update($data);
        return response()->json($user->load(['persona', 'roles']));
    }

    public function destroy(User $user)
    {
        $user->delete();
        return response()->noContent();
    }
}
