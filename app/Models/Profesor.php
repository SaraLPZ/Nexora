<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Profesor extends Model
{
    protected $table = 'profesores';

    protected $fillable = ['nombre', 'email', 'telefono', 'observaciones'];

    /** @return HasMany<Edicion, $this> */
    public function ediciones(): HasMany
    {
        return $this->hasMany(Edicion::class);
    }
}
