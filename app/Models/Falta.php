<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Falta extends Model
{
    protected $table = 'faltas';

    protected $fillable = [
        'matricula_id', 'fecha', 'tipo_falta_id',
        'estado_justificacion', 'motivo', 'justificante_pdf', 'observaciones',
    ];

    protected function casts(): array
    {
        return ['fecha' => 'date'];
    }

    /** @return BelongsTo<Matricula, $this> */
    public function matricula(): BelongsTo
    {
        return $this->belongsTo(Matricula::class);
    }

    /** @return BelongsTo<TipoFalta, $this> */
    public function tipoFalta(): BelongsTo
    {
        return $this->belongsTo(TipoFalta::class);
    }
}
