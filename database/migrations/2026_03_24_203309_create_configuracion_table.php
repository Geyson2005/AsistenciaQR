<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('configuracion', function (Blueprint $table) {
            $table->id();
            $table->string('nombre_colegio', 200);
            $table->string('ruc', 11)->nullable();
            $table->text('direccion')->nullable();
            $table->string('telefono', 15)->nullable();
            $table->string('email', 100)->nullable();
            $table->string('logo_path', 255)->nullable();
            $table->time('hora_entrada')->default('07:30:00');
            $table->integer('minutos_tolerancia')->default(15);
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('configuracion');
    }
};