<?php

namespace App\Http\Controllers;

use App\Models\Turno;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TurnoController extends Controller
{
    public function index(Request $request): Response
    {
        $search = trim($request->string('search')->toString());

        $turnos = Turno::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('nombre', 'like', "%{$search}%");
            })
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('turnos/Index', [
            'turnos' => $turnos,
            'filters' => $request->only('search'),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('turnos/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255|unique:turnos,nombre',
            'h_inicio' => 'required|date_format:H:i',
            'h_fin' => 'required|date_format:H:i|after:h_inicio',
        ]);

        Turno::create($validated);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Turno creado correctamente.',
        ]);

        return to_route('turnos');
    }

    public function edit(Turno $turno): Response
    {
        return Inertia::render('turnos/Edit', [
            'turno' => $turno,
        ]);
    }

    public function update(Request $request, Turno $turno): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255|unique:turnos,nombre,'.$turno->id,
            'h_inicio' => 'required|date_format:H:i',
            'h_fin' => 'required|date_format:H:i|after:h_inicio',
        ]);

        $turno->update($validated);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Turno actualizado correctamente.',
        ]);

        return to_route('turnos');
    }

    public function destroy(Turno $turno): RedirectResponse
    {
        $turno->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Turno eliminado correctamente.',
        ]);

        return to_route('turnos');
    }
}
