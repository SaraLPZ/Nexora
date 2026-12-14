<?php

namespace Database\Seeders;

use App\Models\Permiso;
use App\Models\Rol;
use Illuminate\Database\Seeder;

class PermisoSeeder extends Seeder
{
    /**
     * Módulos de la aplicación con permisos de lectura y escritura.
     *
     * @var array<string, string>
     */
    private const MODULOS = [
        'cursos' => 'Cursos',
        'ediciones' => 'Ediciones',
        'profesores' => 'Profesores',
        'aulas' => 'Aulas',
        'turnos' => 'Turnos',
        'pliego' => 'Software y materiales',
    ];

    public function run(): void
    {
        foreach (self::MODULOS as $modulo => $etiqueta) {
            Permiso::query()->updateOrCreate(
                ['id_codigo' => "{$modulo}.lectura"],
                [
                    'nombre' => 'Lectura',
                    'descripcion' => "Puede consultar {$etiqueta}.",
                    'modulo' => $modulo,
                    'activo' => true,
                ],
            );

            Permiso::query()->updateOrCreate(
                ['id_codigo' => "{$modulo}.escritura"],
                [
                    'nombre' => 'Escritura',
                    'descripcion' => "Puede crear, editar y eliminar en {$etiqueta}.",
                    'modulo' => $modulo,
                    'activo' => true,
                ],
            );
        }

        $todos = Permiso::query()->pluck('id_codigo')->all();
        $soloLectura = Permiso::query()->where('nombre', 'Lectura')->pluck('id_codigo')->all();

        $asignaciones = [
            'super_admin' => $todos,
            'administracion' => $todos,
            'recepcion' => $soloLectura,
            'informaticos' => [
                ...$soloLectura,
                'pliego.escritura',
                'aulas.escritura',
                'turnos.escritura',
            ],
            'practicas' => $soloLectura,
        ];

        foreach ($asignaciones as $nombreRol => $codigos) {
            $rol = Rol::query()->where('nombre', $nombreRol)->first();

            if ($rol === null) {
                continue;
            }

            $rol->permisos()->sync(
                collect($codigos)
                    ->unique()
                    ->mapWithKeys(fn (string $codigo): array => [$codigo => ['permitido' => true]])
                    ->all(),
            );
        }
    }
}
