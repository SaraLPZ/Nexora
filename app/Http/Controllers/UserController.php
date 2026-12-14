<?php

namespace App\Http\Controllers;

use App\Models\Rol;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Inertia\Inertia;
use Inertia\Response;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response
    {
        return Inertia::render('Users', [
            'users' => User::query()
                ->with('rol:id,nombre')
                ->orderByDesc('id')
                ->get(['id', 'name', 'email', 'rol_id', 'activo', 'created_at']),
            'roles' => Rol::orderBy('nombre')->get(['id', 'nombre']),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'password' => ['required', 'string', Password::defaults()],
            'rol_id' => ['nullable', 'integer', 'exists:roles,id'],
            'activo' => ['boolean'],
        ]);

        User::create([
            ...$validated,
            'activo' => $validated['activo'] ?? true,
        ]);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Usuario creado correctamente.',
        ]);

        return back();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['sometimes', 'nullable', 'string', Password::defaults()],
            'rol_id' => ['sometimes', 'nullable', 'integer', 'exists:roles,id'],
            'activo' => ['sometimes', 'boolean'],
        ]);

        if (blank($validated['password'] ?? null)) {
            unset($validated['password']);
        }

        $autenticado = $request->user();

        if ($autenticado?->is($user)) {
            $cambiaRol = array_key_exists('rol_id', $validated)
                && (int) ($validated['rol_id'] ?? 0) !== (int) $user->rol_id;

            if ($cambiaRol) {
                Inertia::flash('toast', [
                    'type' => 'error',
                    'message' => 'No puedes cambiar tu propio rol.',
                ]);

                return back();
            }

            if (array_key_exists('activo', $validated) && ! $validated['activo']) {
                Inertia::flash('toast', [
                    'type' => 'error',
                    'message' => 'No puedes desactivar tu propio usuario.',
                ]);

                return back();
            }
        }

        $user->update($validated);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Usuario actualizado correctamente.',
        ]);

        return back();
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()?->is($user)) {
            Inertia::flash('toast', [
                'type' => 'error',
                'message' => 'No puedes eliminar tu propio usuario.',
            ]);

            return back();
        }

        $user->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Usuario eliminado correctamente.',
        ]);

        return back();
    }
}
