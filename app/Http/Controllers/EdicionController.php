<?php

namespace App\Http\Controllers;

use App\Models\Aula;
use App\Models\Curso;
use App\Models\Edicion;
use App\Models\Profesor;
use App\Models\Turno;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EdicionController extends Controller
{
    // LISTADO DE EDICIONES
    public function index(Request $request): Response
    {
        $search = trim($request->string('search')->toString());

        $ediciones = Edicion::query()
            ->with(['curso', 'profesor', 'aula', 'turno'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('num_curso', 'like', "%{$search}%")
                        ->orWhereHas('curso', function ($query) use ($search) {
                            $query->where('nombre_curso', 'like', "%{$search}%")
                                ->orWhere('cod_especialidad', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('f_inicio')
            ->orderBy('num_curso')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('ediciones/Ediciones', [
            'ediciones' => $ediciones,
            'finalizanEsteMes' => Edicion::query()
                ->with(['curso', 'profesor', 'aula', 'turno'])
                ->whereBetween('f_final', [
                    now()->startOfMonth()->toDateString(),
                    now()->endOfMonth()->toDateString(),
                ])
                ->orderBy('f_final')
                ->orderBy('num_curso')
                ->get(),
            'filters' => $request->only('search'),
        ]);
    }

    // FORMULARIO PARA CREAR UNA EDICIÓN
    public function create(): Response
    {
        return Inertia::render('ediciones/Crear', [
            'cursos' => Curso::orderBy('nombre_curso')
                ->get(['id', 'cod_especialidad', 'nombre_curso']),

            'profesores' => Profesor::orderBy('nombre')
                ->get(['id', 'nombre']),

            'aulas' => Aula::orderBy('num_aula')
                ->get(['id', 'num_aula']),

            'turnos' => Turno::orderBy('nombre')
                ->get(['id', 'nombre']),
        ]);
    }

    // GUARDAR UNA EDICIÓN
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'curso_id' => ['required', 'exists:cursos,id'],
            'num_curso' => ['required', 'string', 'max:255', 'unique:ediciones,num_curso'],
            'num_ediciones' => ['nullable', 'integer', 'min:1'],
            'profesor_id' => ['nullable', 'exists:profesores,id'],
            'aula_id' => ['nullable', 'exists:aulas,id'],
            'turno_id' => ['nullable', 'exists:turnos,id'],
            'f_inicio' => ['nullable', 'date'],
            'f_final' => ['nullable', 'date', 'after_or_equal:f_inicio'],
        ]);

        Edicion::create([
            ...$validated,
            'usuario_id' => $request->user()?->id,
        ]);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Edición creada correctamente.',
        ]);

        return to_route('ediciones');
    }

    // DETALLE DE UNA EDICIÓN
    public function show(Edicion $edicion): Response
    {
        $edicion->load([
            'curso.software',
            'curso.materiales',
            'profesor',
            'aula.equipos',
            'turno',
        ]);

        return Inertia::render('ediciones/Show', [
            'edicion' => $edicion,
            'resumen' => [
                'matriculas' => $edicion->matriculas()->count(),
                'incidencias' => $edicion->incidencias()->count(),
            ],
            'otrasEdiciones' => Edicion::query()
                ->where('curso_id', $edicion->curso_id)
                ->where('id', '!=', $edicion->id)
                ->orderBy('f_inicio')
                ->get(['id', 'num_curso', 'f_inicio', 'f_final']),
        ]);
    }

    // FORMULARIO PARA EDITAR UNA EDICIÓN
    public function edit(Edicion $edicion): Response
    {
        return Inertia::render('ediciones/Edit', [
            'edicion' => $edicion,

            'cursos' => Curso::orderBy('nombre_curso')
                ->get(['id', 'cod_especialidad', 'nombre_curso']),

            'profesores' => Profesor::orderBy('nombre')
                ->get(['id', 'nombre']),

            'aulas' => Aula::orderBy('num_aula')
                ->get(['id', 'num_aula']),

            'turnos' => Turno::orderBy('nombre')
                ->get(['id', 'nombre']),
        ]);
    }

    // ACTUALIZAR UNA EDICIÓN
    public function update(Request $request, Edicion $edicion): RedirectResponse
    {
        $validated = $request->validate([
            'curso_id' => ['required', 'exists:cursos,id'],
            'num_curso' => ['required', 'string', 'max:255', 'unique:ediciones,num_curso,'.$edicion->id],
            'num_ediciones' => ['nullable', 'integer', 'min:1'],
            'profesor_id' => ['nullable', 'exists:profesores,id'],
            'aula_id' => ['nullable', 'exists:aulas,id'],
            'turno_id' => ['nullable', 'exists:turnos,id'],
            'f_inicio' => ['nullable', 'date'],
            'f_final' => ['nullable', 'date', 'after_or_equal:f_inicio'],
        ]);

        $edicion->update($validated);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Edición actualizada correctamente.',
        ]);

        return to_route('ediciones');
    }

    // ELIMINAR UNA EDICIÓN
    public function destroy(Edicion $edicion): RedirectResponse
    {
        if ($edicion->matriculas()->exists() || $edicion->incidencias()->exists()) {
            Inertia::flash('toast', [
                'type' => 'error',
                'message' => 'No se puede eliminar una edición con matrículas o incidencias asociadas.',
            ]);

            return back();
        }

        $edicion->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Edición eliminada correctamente.',
        ]);

        return to_route('ediciones');
    }
}
