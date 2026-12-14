<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mensaje extends Model
{
    protected $table = 'mensajes';

    protected $fillable = ['conversacion_id', 'user_id', 'cuerpo', 'leido_en'];

    protected function casts(): array
    {
        return [
            'leido_en' => 'datetime',
        ];
    }

    /** @return BelongsTo<Conversacion, $this> */
    public function conversacion(): BelongsTo
    {
        return $this->belongsTo(Conversacion::class);
    }

    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
