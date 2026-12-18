<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('secciones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anio_lectivo_id')->constrained('anios_lectivos')->restrictOnDelete();
            $table->foreignId('grado_id')->constrained('grados')->restrictOnDelete();
            $table->string('nombre', 10);
            $table->enum('turno', ['mañana', 'tarde', 'noche'])->default('mañana');
            $table->foreignId('docente_id')->nullable()->constrained('docentes')->nullOnDelete();
            $table->timestamps();

            $table->unique(['anio_lectivo_id', 'grado_id', 'nombre']);
        });
    }

    public function down(): void {
        Schema::dropIfExists('secciones');
    }
};