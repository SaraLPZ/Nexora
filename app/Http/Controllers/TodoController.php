<?php

namespace App\Http\Controllers;

use App\Models\Tarea;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class TodoController extends Controller
{
    // LISTADO DE TAREAS
    public function index(Request $request): Response
    {
        $filtro = $request->string('estado')->toString();

        if (! in_array($filtro, ['todas', 'pendientes', 'completadas'], true)) {
            $filtro = 'todas';
        }

        $tareas = Tarea::query()
            ->when($filtro === 'pendientes', fn ($query) => $query->where('completada', false))
            ->when($filtro === 'completadas', fn ($query) => $query->where('completada', true))
            ->orderBy('completada')
            ->orderByRaw("case prioridad when 'alta' then 0 when 'media' then 1 else 2 end")
            ->orderByRaw('fecha_limite is null')
            ->orderBy('fecha_limite')
            ->orderByDesc('created_at')
            ->get();

        return Inertia::render('todo/To-do', [
            'tareas' => $tareas,
            'filtro' => $filtro,
            'resumen' => [
                'total' => Tarea::count(),
                'pendientes' => Tarea::where('completada', false)->count(),
                'completadas' => Tarea::where('completada', true)->count(),
                'vencidas' => Tarea::where('completada', false)
                    ->whereNotNull('fecha_limite')
                    ->whereDate('fecha_limite', '<', now()->toDateString())
                    ->count(),
                'hoy' => Tarea::where('completada', false)
                    ->whereDate('fecha_limite', now()->toDateString())
                    ->count(),
            ],
        ]);
    }

    // CREAR UNA TAREA
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'titulo' => ['required', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string', 'max:2000'],
            'prioridad' => ['required', 'in:baja,media,alta'],
            'fecha_limite' => ['nullable', 'date'],
        ]);

        Tarea::create($validated);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Tarea creada correctamente.',
        ]);

        return to_route('todo.index');
    }

    // ACTUALIZAR / MARCAR UNA TAREA
    public function update(Request $request, Tarea $tarea): RedirectResponse
    {
        $validated = $request->validate([
            'titulo' => ['sometimes', 'required', 'string', 'max:255'],
            'descripcion' => ['sometimes', 'nullable', 'string', 'max:2000'],
            'prioridad' => ['sometimes', 'required', 'in:baja,media,alta'],
            'fecha_limite' => ['sometimes', 'nullable', 'date'],
            'completada' => ['sometimes', 'boolean'],
        ]);

        if (array_key_exists('completada', $validated)) {
            $validated['completada_en'] = $validated['completada'] ? now() : null;
        }

        $tarea->update($validated);

        return back();
    }

    // ELIMINAR UNA TAREA
    public function destroy(Tarea $tarea): RedirectResponse
    {
        $tarea->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Tarea eliminada correctamente.',
        ]);

        return back();
    }
}
