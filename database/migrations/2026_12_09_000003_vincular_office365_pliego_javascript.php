<?php

use App\Models\Curso;
use App\Models\Software;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Ejemplo de pliego: el curso de JavaScript avanzado e Ionic
     * requiere Office 365 según el pliego.
     */
    public function up(): void
    {
        $curso = Curso::where('cod_especialidad', 'IFCD65EXP')->first();

        if (! $curso) {
            return;
        }

        $software = Software::firstOrCreate(['nombre' => 'Office 365']);

        $curso->software()->syncWithoutDetaching([$software->id]);
        $curso->update(['software_pliego' => true]);
    }

    public function down(): void
    {
        $curso = Curso::where('cod_especialidad', 'IFCD65EXP')->first();
        $software = Software::where('nombre', 'Office 365')->first();

        if ($curso && $software) {
            $curso->software()->detach($software->id);
        }
    }
};
