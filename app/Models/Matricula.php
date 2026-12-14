<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Matricula extends Model
{
    protected $table = 'matriculas';

    protected $fillable = [
        'alumno_id', 'edicion_id', 'fecha_matricula', 'estado', 'observaciones',
    ];

    protected function casts(): array
    {
        return ['fecha_matricula' => 'date'];
    }

    /** @return BelongsTo<Alumno, $this> */
    public function alumno(): BelongsTo
    {
        return $this->belongsTo(Alumno::class);
    }

    /** @return BelongsTo<Edicion, $this> */
    public function edicion(): BelongsTo
    {
        return $this->belongsTo(Edicion::class);
    }

    /** @return HasMany<Asistencia, $this> */
    public function asistencias(): HasMany
    {
        return $this->hasMany(Asistencia::class);
    }

    /** @return HasMany<Falta, $this> */
    public function faltas(): HasMany
    {
        return $this->hasMany(Falta::class);
    }
}
