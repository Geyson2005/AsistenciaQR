<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('qr_alumnos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumno_id')->unique()->constrained('alumnos')->cascadeOnDelete();
            $table->string('qr_codigo', 100)->unique();
            $table->string('qr_incidencias_codigo', 100)->unique();
            $table->string('qr_asistencia_path', 255)->nullable();
            $table->string('qr_incidencias_path', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('qr_alumnos');
    }
};