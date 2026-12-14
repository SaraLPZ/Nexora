<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ediciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curso_id')->constrained('cursos')->restrictOnDelete();
            $table->string('num_curso')->unique();
            $table->unsignedInteger('num_ediciones')->nullable();
            $table->foreignId('profesor_id')->nullable()->constrained('profesores')->nullOnDelete();
            $table->foreignId('aula_id')->nullable()->constrained('aulas')->nullOnDelete();
            $table->foreignId('turno_id')->nullable()->constrained('turnos')->nullOnDelete();
            $table->foreignId('usuario_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('f_inicio')->nullable();
            $table->date('f_final')->nullable();
            $table->timestamps();
            $table->index(['curso_id', 'f_inicio']);
        });

        Schema::create('matriculas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumno_id')->constrained('alumnos')->restrictOnDelete();
            $table->foreignId('edicion_id')->constrained('ediciones')->restrictOnDelete();
            $table->date('fecha_matricula');
            $table->string('estado')->default('activa');
            $table->text('observaciones')->nullable();
            $table->timestamps();
            $table->unique(['alumno_id', 'edicion_id']);
        });

        Schema::create('asistencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('matricula_id')->constrained('matriculas')->cascadeOnDelete();
            $table->date('fecha');
            $table->timestamps();
            $table->unique(['matricula_id', 'fecha']);
        });

        Schema::create('tipo_faltas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre')->unique();
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });

        Schema::create('faltas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('matricula_id')->constrained('matriculas')->cascadeOnDelete();
            $table->date('fecha');
            $table->foreignId('tipo_falta_id')->constrained('tipo_faltas')->restrictOnDelete();
            $table->string('estado_justificacion')->default('pendiente');
            $table->text('motivo')->nullable();
            $table->string('justificante_pdf')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();
            $table->index(['matricula_id', 'fecha']);
        });

        Schema::create('incidencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('edicion_id')->constrained('ediciones')->cascadeOnDelete();
            $table->foreignId('equipo_id')->nullable()->constrained('equipos')->nullOnDelete();
            $table->string('titulo');
            $table->text('descripcion')->nullable();
            $table->date('fecha');
            $table->string('estado')->default('pendiente');
            $table->string('prioridad')->default('media');
            $table->date('fecha_resolucion')->nullable();
            $table->timestamps();
        });

        Schema::create('licencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('software_id')->constrained('software')->restrictOnDelete();
            $table->foreignId('aula_id')->nullable()->constrained('aulas')->nullOnDelete();
            $table->string('nombre_licencia');
            $table->string('correo')->nullable();
            $table->unsignedInteger('cantidad')->default(1);
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_caducidad')->nullable();
            $table->string('estado')->default('activa');
            $table->text('observaciones')->nullable();
            $table->timestamps();
            $table->index('fecha_caducidad');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('licencias');
        Schema::dropIfExists('incidencias');
        Schema::dropIfExists('faltas');
        Schema::dropIfExists('tipo_faltas');
        Schema::dropIfExists('asistencias');
        Schema::dropIfExists('matriculas');
        Schema::dropIfExists('ediciones');
    }
};
