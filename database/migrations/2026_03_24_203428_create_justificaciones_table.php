<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('justificaciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('asistencia_id')->constrained('asistencias')->cascadeOnDelete();
            $table->text('motivo');
            $table->string('documento_path', 255)->nullable();
            $table->foreignId('registrado_por')->constrained('users')->restrictOnDelete();
            $table->date('fecha_justificacion');
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('justificaciones');
    }
};