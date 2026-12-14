<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CursoController extends Controller
{
    public function index(Request $request): Response
    {
        $search = trim($request->string('search')->toString());

        $cursos = Curso::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('nombre_curso', 'like', "%{$search}%")
                        ->orWhere('cod_especialidad', 'like', "%{$search}%");
                });
            })
            ->orderBy('nombre_curso')
            ->paginate(10)
            ->withQueryString();

        return Inertia::render('cursos/Index', [
            'cursos' => $cursos,
            'filters' => $request->only('search'),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('cursos/Create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'cod_especialidad' => 'required|string|max:255|unique:cursos,cod_especialidad',
            'nombre_curso' => 'required|string|max:255',
            'duracion' => 'nullable|integer|min:0',
            'h_practicas' => 'nullable|integer|min:0',
            'software_pliego' => 'boolean',
            'material_pliego' => 'boolean',
        ]);

        Curso::create($validated);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Curso creado correctamente.',
        ]);

        return to_route('cursos');
    }

    public function show(Curso $curso): Response
    {
        $curso->load(['software', 'materiales']);

        return Inertia::render('cursos/Show', [
            'curso' => $curso,
            'ediciones' => $curso->ediciones()
                ->with(['profesor', 'aula', 'turno'])
                ->orderBy('f_inicio')
                ->orderBy('num_curso')
                ->get(),
        ]);
    }

    public function edit(Curso $curso): Response
    {
        return Inertia::render('cursos/Edit', [
            'curso' => $curso,
        ]);
    }

    public function update(Request $request, Curso $curso): RedirectResponse
    {
        $validated = $request->validate([
            'cod_especialidad' => 'required|string|max:255|unique:cursos,cod_especialidad,'.$curso->id,
            'nombre_curso' => 'required|string|max:255',
            'duracion' => 'nullable|integer|min:0',
            'h_practicas' => 'nullable|integer|min:0',
            'software_pliego' => 'boolean',
            'material_pliego' => 'boolean',
        ]);

        $curso->update($validated);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Curso actualizado correctamente.',
        ]);

        return to_route('cursos');
    }

    public function destroy(Curso $curso): RedirectResponse
    {
        if ($curso->ediciones()->exists()) {
            Inertia::flash('toast', [
                'type' => 'error',
                'message' => 'No se puede eliminar un curso que tiene ediciones asociadas.',
            ]);

            return back();
        }

        $curso->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Curso eliminado correctamente.',
        ]);

        return to_route('cursos');
    }
}
