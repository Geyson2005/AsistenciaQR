<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('horarios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seccion_id')->constrained('secciones')->cascadeOnDelete();
            $table->foreignId('docente_id')->constrained('docentes')->restrictOnDelete();
            $table->enum('dia_semana', ['lunes','martes','miercoles','jueves','viernes','sabado']);
            $table->time('hora_inicio');
            $table->time('hora_fin');
            $table->string('curso', 100);
            $table->timestamps();

            $table->index(['seccion_id', 'dia_semana']);
            $table->index(['docente_id', 'dia_semana']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('horarios');
    }
};