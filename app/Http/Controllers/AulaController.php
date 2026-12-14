<?php

namespace App\Http\Controllers;

use App\Models\Aula;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class AulaController extends Controller
{
    public function index(Request $request): Response
    {
        $search = trim($request->string('search')->toString());

        $aulas = Aula::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('num_aula', 'like', "%{$search}%")
                        ->orWhere('planta', 'like', "%{$search}%")
                        ->orWhere('modelo', 'like', "%{$search}%");
                });
            })
            ->orderBy('num_aula')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('aulas/Index', [
            'aulas' => $aulas,
            'filters' => $request->only('search'),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('aulas/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'num_aula' => 'required|string|max:255|unique:aulas,num_aula',
            'planta' => 'nullable|string|max:255',
            'n_equipos' => 'nullable|integer|min:0',
            'modelo' => 'nullable|string|max:255',
        ]);

        $validated['n_equipos'] ??= 0;

        Aula::create($validated);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Aula creada correctamente.',
        ]);

        return to_route('aulas');
    }

    public function edit(Aula $aula): Response
    {
        return Inertia::render('aulas/Edit', [
            'aula' => $aula,
        ]);
    }

    public function update(Request $request, Aula $aula): RedirectResponse
    {
        $validated = $request->validate([
            'num_aula' => 'required|string|max:255|unique:aulas,num_aula,'.$aula->id,
            'planta' => 'nullable|string|max:255',
            'n_equipos' => 'nullable|integer|min:0',
            'modelo' => 'nullable|string|max:255',
        ]);

        $validated['n_equipos'] ??= 0;

        $aula->update($validated);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Aula actualizada correctamente.',
        ]);

        return to_route('aulas');
    }

    public function destroy(Aula $aula): RedirectResponse
    {
        $aula->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Aula eliminada correctamente.',
        ]);

        return to_route('aulas');
    }
}
