<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
    protected $table = 'tareas';

    protected $fillable = [
        'titulo',
        'descripcion',
        'prioridad',
        'fecha_limite',
        'completada',
        'completada_en',
    ];

    protected function casts(): array
    {
        return [
            'completada' => 'boolean',
            'fecha_limite' => 'date',
            'completada_en' => 'datetime',
        ];
    }
}
