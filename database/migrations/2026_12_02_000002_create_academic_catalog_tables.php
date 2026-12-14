<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('aulas', function (Blueprint $table) {
            $table->id();
            $table->string('num_aula')->unique();
            $table->string('planta')->nullable();
            $table->unsignedInteger('n_equipos')->default(0);
            $table->string('modelo')->nullable();
            $table->timestamps();
        });

        Schema::create('turnos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->unique();
            $table->time('h_inicio');
            $table->time('h_fin');
            $table->timestamps();
        });

        Schema::create('profesores', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('email')->nullable()->unique();
            $table->string('telefono', 30)->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });

        Schema::create('alumnos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('apellidos');
            $table->string('email')->nullable()->unique();
            $table->string('dni_nie', 20)->nullable()->unique();
            $table->string('domicilio')->nullable();
            $table->string('cod_postal', 12)->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });

        Schema::create('software', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->unique();
            $table->timestamps();
        });

        Schema::create('materiales', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->unique();
            $table->timestamps();
        });

        Schema::create('cursos', function (Blueprint $table) {
            $table->id();
            $table->string('cod_especialidad')->unique();
            $table->string('nombre_curso');
            $table->unsignedInteger('duracion')->nullable();
            $table->unsignedInteger('h_practicas')->nullable();
            $table->boolean('software_pliego')->default(false);
            $table->boolean('material_pliego')->default(false);
            $table->timestamps();
        });

        Schema::create('cursos_software', function (Blueprint $table) {
            $table->id();
            $table->foreignId('software_id')->constrained('software')->cascadeOnDelete();
            $table->foreignId('curso_id')->constrained('cursos')->cascadeOnDelete();
            $table->unique(['software_id', 'curso_id']);
            $table->timestamps();
        });

        Schema::create('cursos_materiales', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curso_id')->constrained('cursos')->cascadeOnDelete();
            $table->foreignId('material_id')->constrained('materiales')->cascadeOnDelete();
            $table->unique(['curso_id', 'material_id']);
            $table->timestamps();
        });

        Schema::create('equipos', function (Blueprint $table) {
            $table->id();
            $table->string('n_equipo')->unique();
            $table->string('numero_serie')->nullable()->unique();
            $table->foreignId('aula_id')->nullable()->constrained('aulas')->nullOnDelete();
            $table->string('puesto')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipos');
        Schema::dropIfExists('cursos_materiales');
        Schema::dropIfExists('cursos_software');
        Schema::dropIfExists('cursos');
        Schema::dropIfExists('materiales');
        Schema::dropIfExists('software');
        Schema::dropIfExists('alumnos');
        Schema::dropIfExists('profesores');
        Schema::dropIfExists('turnos');
        Schema::dropIfExists('aulas');
    }
};
