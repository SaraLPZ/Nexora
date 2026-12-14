<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Incidencia extends Model
{
    protected $table = 'incidencias';

    protected $fillable = [
        'edicion_id', 'equipo_id', 'titulo', 'descripcion',
        'fecha', 'estado', 'prioridad', 'fecha_resolucion',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'fecha_resolucion' => 'date',
        ];
    }

    /** @return BelongsTo<Edicion, $this> */
    public function edicion(): BelongsTo
    {
        return $this->belongsTo(Edicion::class);
    }

    /** @return BelongsTo<Equipo, $this> */
    public function equipo(): BelongsTo
    {
        return $this->belongsTo(Equipo::class);
    }
}
