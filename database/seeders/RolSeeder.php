<?php

namespace Database\Seeders;

use App\Models\Rol;
use Illuminate\Database\Seeder;

class RolSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'administracion',
            'recepcion',
            'informaticos',
            'super_admin',
            'practicas',
        ];

        foreach ($roles as $nombre) {
            Rol::query()->firstOrCreate(['nombre' => $nombre]);
        }
    }
}
