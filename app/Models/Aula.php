<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Aula extends Model
{
    protected $table = 'aulas';

    protected $fillable = ['num_aula', 'planta', 'n_equipos', 'modelo'];

    protected function casts(): array
    {
        return ['n_equipos' => 'integer'];
    }

    /** @return HasMany<Edicion, $this> */
    public function ediciones(): HasMany
    {
        return $this->hasMany(Edicion::class);
    }

    /** @return HasMany<Equipo, $this> */
    public function equipos(): HasMany
    {
        return $this->hasMany(Equipo::class);
    }

    /** @return HasMany<Licencia, $this> */
    public function licencias(): HasMany
    {
        return $this->hasMany(Licencia::class);
    }
}
