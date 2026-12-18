<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('incidencias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumno_id')->constrained('alumnos')->restrictOnDelete();
            $table->foreignId('docente_id')->constrained('docentes')->restrictOnDelete();
            $table->foreignId('seccion_id')->nullable()->constrained('secciones')->nullOnDelete();
            $table->foreignId('anio_lectivo_id')->constrained('anios_lectivos')->restrictOnDelete();
            $table->enum('tipo', ['comportamiento','academico','disciplina','logro','otro']);
            $table->string('titulo', 200);
            $table->text('descripcion');
            $table->enum('nivel_gravedad', ['leve','moderado','grave','logro'])->default('leve');
            $table->date('fecha_incidencia');
            $table->time('hora_incidencia')->nullable();
            $table->boolean('es_visible_padre')->default(true);
            $table->timestamps();

            $table->index(['alumno_id', 'fecha_incidencia']);
            $table->index(['seccion_id', 'fecha_incidencia']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('incidencias');
    }
};