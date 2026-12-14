<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
#[Fillable(['name', 'email', 'password', 'rol_id', 'activo'])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
class User extends Authenticatable implements PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, PasskeyAuthenticatable, TwoFactorAuthenticatable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'two_factor_confirmed_at' => 'datetime',
            'activo' => 'boolean',
        ];
    }

    /** @return BelongsTo<Rol, $this> */
    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class, 'rol_id');
    }

    /** @return HasMany<Edicion, $this> */
    public function edicionesGestionadas(): HasMany
    {
        return $this->hasMany(Edicion::class, 'usuario_id');
    }

    public function esSuperAdmin(): bool
    {
        return $this->rol?->nombre === 'super_admin';
    }

    /**
     * Códigos de los permisos efectivos del usuario.
     *
     * @return array<int, string>
     */
    public function permisosEfectivos(): array
    {
        if ($this->esSuperAdmin()) {
            return Permiso::query()
                ->where('activo', true)
                ->orderBy('modulo')
                ->orderBy('id_codigo')
                ->pluck('id_codigo')
                ->all();
        }

        return $this->rol?->permisos()
            ->where('permisos.activo', true)
            ->wherePivot('permitido', true)
            ->pluck('permisos.id_codigo')
            ->all() ?? [];
    }

    public function tienePermiso(string $modulo, string $tipo = 'lectura'): bool
    {
        return $this->esSuperAdmin()
            || in_array("{$modulo}.{$tipo}", $this->permisosEfectivos(), true);
    }
}
