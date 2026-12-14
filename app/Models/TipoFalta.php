<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoFalta extends Model
{
    protected $table = 'tipo_faltas';

    protected $fillable = ['nombre', 'descripcion'];

    /** @return HasMany<Falta, $this> */
    public function faltas(): HasMany
    {
        return $this->hasMany(Falta::class);
    }
}
