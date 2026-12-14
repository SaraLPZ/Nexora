<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tareas', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->text('descripcion')->nullable();
            $table->string('prioridad', 10)->default('media');
            $table->date('fecha_limite')->nullable();
            $table->boolean('completada')->default(false);
            $table->timestamp('completada_en')->nullable();
            $table->timestamps();

            $table->index(['completada', 'fecha_limite']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tareas');
    }
};
