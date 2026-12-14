<?php

namespace App\Http\Controllers;

use App\Models\Permiso;
use App\Models\Rol;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class PermisoController extends Controller
{
    public function index(): Response
    {
        $roles = Rol::query()
            ->with([
                'permisos' => fn (BelongsToMany $query) => $query
                    ->where('permisos.activo', true)
                    ->wherePivot('permitido', true),
            ])
            ->orderBy('nombre')
            ->get()
            ->map(fn (Rol $rol): array => [
                'id' => $rol->id,
                'nombre' => $rol->nombre,
                'permisos' => $rol->permisos->pluck('id_codigo')->all(),
            ]);

        return Inertia::render('permisos/Index', [
            'roles' => $roles,
            'permisos' => Permiso::query()
                ->where('activo', true)
                ->orderBy('modulo')
                ->orderBy('id_codigo')
                ->get(['id_codigo', 'nombre', 'modulo']),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'roles' => ['required', 'array'],
            'roles.*' => ['array'],
            'roles.*.*' => [
                'string',
                Rule::exists('permisos', 'id_codigo')->where('activo', true),
            ],
        ]);

        $roles = Rol::query()
            ->whereIn('id', array_keys($validated['roles']))
            ->get();

        foreach ($roles as $rol) {
            if ($rol->nombre === 'super_admin') {
                continue;
            }

            $codigos = $this->normalizarPermisos($validated['roles'][$rol->id] ?? []);

            $rol->permisos()->sync(
                collect($codigos)
                    ->mapWithKeys(fn (string $codigo): array => [$codigo => ['permitido' => true]])
                    ->all(),
            );
        }

        Inertia::flash('toast', [
            'type' => 'success',
            'message' => 'Permisos actualizados correctamente.',
        ]);

        return back();
    }

    /**
     * La escritura implica siempre la lectura del mismo módulo.
     *
     * @param  array<int, string>  $codigos
     * @return array<int, string>
     */
    private function normalizarPermisos(array $codigos): array
    {
        $normalizados = [];

        foreach ($codigos as $codigo) {
            $normalizados[$codigo] = true;

            if (str_ends_with($codigo, '.escritura')) {
                $normalizados[str_replace('.escritura', '.lectura', $codigo)] = true;
            }
        }

        return array_keys($normalizados);
    }
}
