<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('asistencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumno_id')->constrained('alumnos')->restrictOnDelete();
            $table->foreignId('seccion_id')->constrained('secciones')->restrictOnDelete();
            $table->foreignId('anio_lectivo_id')->constrained('anios_lectivos')->restrictOnDelete();
            $table->foreignId('docente_id')->constrained('docentes')->restrictOnDelete();
            $table->date('fecha');
            $table->time('hora_registro');
            $table->enum('estado', ['presente','tardanza','falta','justificado'])->default('presente');
            $table->string('observacion', 255)->nullable();
            $table->enum('tipo_registro', ['qr', 'manual'])->default('qr');
            $table->timestamps();

            // Un alumno solo tiene una asistencia por día por sección
            $table->unique(['alumno_id', 'seccion_id', 'fecha']);
            $table->index(['seccion_id', 'fecha']);
            $table->index(['alumno_id', 'fecha']);
            $table->index('fecha');
        });
    }

    public function down(): void {
        Schema::dropIfExists('asistencias');
    }
};