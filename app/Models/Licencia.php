<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Licencia extends Model
{
    protected $table = 'licencias';

    protected $fillable = [
        'software_id', 'aula_id', 'nombre_licencia', 'correo', 'cantidad',
        'fecha_inicio', 'fecha_caducidad', 'estado', 'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'cantidad' => 'integer',
            'fecha_inicio' => 'date',
            'fecha_caducidad' => 'date',
        ];
    }

    /** @return BelongsTo<Software, $this> */
    public function software(): BelongsTo
    {
        return $this->belongsTo(Software::class);
    }

    /** @return BelongsTo<Aula, $this> */
    public function aula(): BelongsTo
    {
        return $this->belongsTo(Aula::class);
    }
}
