<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use App\Models\Material;
use App\Models\Software;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class SoftwareMaterialesController extends Controller
{
    // VISTA DE SOFTWARE Y MATERIALES DEL PLIEGO
    public function index(Request $request): Response
    {
        $cursos = Curso::query()
            ->with(['software:id,nombre', 'materiales:id,nombre'])
            ->orderBy('nombre_curso')
            ->get([
                'id',
                'cod_especialidad',
                'nombre_curso',
                'software_pliego',
                'material_pliego',
            ]);

        return Inertia::render('software-materiales/Index', [
            'cursos' => $cursos,
            'software' => Software::orderBy('nombre')->get(['id', 'nombre']),
            'materiales' => Material::orderBy('nombre')->get(['id', 'nombre']),
            'filters' => [
                'curso' => $request->integer('curso') ?: null,
            ],
        ]);
    }

    // GUARDAR EL SOFTWARE Y MATERIAL DEL PLIEGO DE UN CURSO
    public function update(Request $request, Curso $curso): RedirectResponse
    {
        $validated = $request->validate([
            'software_ids' => ['array'],
            'software_ids.*' => ['integer', 'exists:software,id'],
            'material_ids' => ['array'],
            'material_ids.*' => ['integer', 'exists:materiales,id'],
            'software_pliego' => ['boolean'],
            'material_pliego' => ['boolean'],
        ]);

        $curso->update([
            'software_pliego' => $validated['software_pliego'] ?? $curso->software_pliego,
            'material_pliego' => $validated['material_pliego'] ?? $curso->material_pliego,
        ]);

        if (array_key_exists('software_ids', $validated)) {
            $curso->software()->sync($validated['software_ids']);
        }

        if (array_key_exists('material_ids', $validated)) {
            $curso->materiales()->sync($validated['material_ids']);
        }

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Pliego del curso actualizado correctamente.',
        ]);

        return back();
    }

    // CATÁLOGO DE SOFTWARE
    public function storeSoftware(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255', 'unique:software,nombre'],
        ]);

        Software::create($validated);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Software añadido al catálogo.',
        ]);

        return back();
    }

    public function destroySoftware(Software $software): RedirectResponse
    {
        if ($software->licencias()->exists()) {
            Inertia::flash('toast', [
                'type' => 'error',
                'message' => 'No se puede eliminar un software que tiene licencias asociadas.',
            ]);

            return back();
        }

        $software->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Software eliminado del catálogo.',
        ]);

        return back();
    }

    // CATÁLOGO DE MATERIALES
    public function storeMaterial(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nombre' => ['required', 'string', 'max:255', 'unique:materiales,nombre'],
        ]);

        Material::create($validated);

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Material añadido al catálogo.',
        ]);

        return back();
    }

    public function destroyMaterial(Material $material): RedirectResponse
    {
        $material->delete();

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Material eliminado del catálogo.',
        ]);

        return back();
    }
}
