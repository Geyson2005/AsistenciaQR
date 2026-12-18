<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('matriculas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumno_id')->constrained('alumnos')->restrictOnDelete();
            $table->foreignId('seccion_id')->constrained('secciones')->restrictOnDelete();
            $table->foreignId('anio_lectivo_id')->constrained('anios_lectivos')->restrictOnDelete();
            $table->date('fecha_matricula');
            $table->enum('estado', ['activo', 'retirado', 'trasladado'])->default('activo');
            $table->timestamps();

            // Un alumno solo puede matricularse una vez por año lectivo
            $table->unique(['alumno_id', 'anio_lectivo_id']);
            $table->index(['seccion_id', 'anio_lectivo_id']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('matriculas');
    }
};