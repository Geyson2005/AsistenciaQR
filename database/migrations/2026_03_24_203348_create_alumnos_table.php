<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('alumnos', function (Blueprint $table) {
            $table->id();
            $table->string('dni', 8)->unique()->nullable();
            $table->string('codigo_alumno', 20)->unique();
            $table->string('nombres', 100);
            $table->string('apellidos', 100);
            $table->date('fecha_nacimiento')->nullable();
            $table->enum('genero', ['M', 'F']);
            $table->text('direccion')->nullable();
            $table->string('telefono_casa', 15)->nullable();
            $table->string('foto', 255)->nullable();
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();

            $table->index('codigo_alumno');
            $table->index('apellidos');
        });
    }

    public function down(): void {
        Schema::dropIfExists('alumnos');
    }
};