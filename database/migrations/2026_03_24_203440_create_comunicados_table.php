<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('comunicados', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 200);
            $table->text('contenido');
            $table->enum('dirigido_a', ['todos','seccion','grado','alumno_especifico']);
            $table->foreignId('seccion_id')->nullable()->constrained('secciones')->nullOnDelete();
            $table->foreignId('grado_id')->nullable()->constrained('grados')->nullOnDelete();
            $table->foreignId('alumno_id')->nullable()->constrained('alumnos')->nullOnDelete();
            $table->foreignId('anio_lectivo_id')->constrained('anios_lectivos')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->date('fecha_publicacion');
            $table->boolean('activo')->default(true);
            $table->timestamps();

            $table->index(['anio_lectivo_id', 'activo']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('comunicados');
    }
};