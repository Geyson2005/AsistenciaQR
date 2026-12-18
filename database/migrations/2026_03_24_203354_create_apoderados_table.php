<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('apoderados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumno_id')->constrained('alumnos')->cascadeOnDelete();
            $table->string('dni', 8)->nullable();
            $table->string('nombres', 100);
            $table->string('apellidos', 100);
            $table->enum('parentesco', ['padre', 'madre', 'tutor', 'otro']);
            $table->string('telefono', 15);
            $table->string('email', 100)->nullable();
            $table->boolean('es_principal')->default(true);
            $table->timestamps();

            $table->index('alumno_id');
        });
    }

    public function down(): void {
        Schema::dropIfExists('apoderados');
    }
};