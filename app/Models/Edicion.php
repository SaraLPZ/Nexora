<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Edicion extends Model
{
    protected $table = 'ediciones';

    protected $fillable = [
        'curso_id',
        'num_curso',
        'num_ediciones',
        'profesor_id',
        'aula_id',
        'turno_id',
        'usuario_id',
        'f_inicio',
        'f_final',
    ];

    protected function casts(): array
    {
        return [
            'f_inicio' => 'date',
            'f_final' => 'date',
            'num_ediciones' => 'integer',
        ];
    }

    /** @return BelongsTo<Curso, $this> */
    public function curso(): BelongsTo
    {
        return $this->belongsTo(Curso::class);
    }

    /** @return BelongsTo<Profesor, $this> */
    public function profesor(): BelongsTo
    {
        return $this->belongsTo(Profesor::class);
    }

    /** @return BelongsTo<Aula, $this> */
    public function aula(): BelongsTo
    {
        return $this->belongsTo(Aula::class);
    }

    /** @return BelongsTo<Turno, $this> */
    public function turno(): BelongsTo
    {
        return $this->belongsTo(Turno::class);
    }

    /** @return BelongsTo<User, $this> */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    /** @return HasMany<Matricula, $this> */
    public function matriculas(): HasMany
    {
        return $this->hasMany(Matricula::class);
    }

    /** @return HasMany<Incidencia, $this> */
    public function incidencias(): HasMany
    {
        return $this->hasMany(Incidencia::class);
    }
}
