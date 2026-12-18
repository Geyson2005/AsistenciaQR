<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GradoSeeder extends Seeder {
    public function run(): void {
        $grados = [
            // Primaria
            ['nombre' => '1°', 'nivel' => 'primaria',   'orden' => 1],
            ['nombre' => '2°', 'nivel' => 'primaria',   'orden' => 2],
            ['nombre' => '3°', 'nivel' => 'primaria',   'orden' => 3],
            ['nombre' => '4°', 'nivel' => 'primaria',   'orden' => 4],
            ['nombre' => '5°', 'nivel' => 'primaria',   'orden' => 5],
            ['nombre' => '6°', 'nivel' => 'primaria',   'orden' => 6],
            // Secundaria
            ['nombre' => '1°', 'nivel' => 'secundaria', 'orden' => 1],
            ['nombre' => '2°', 'nivel' => 'secundaria', 'orden' => 2],
            ['nombre' => '3°', 'nivel' => 'secundaria', 'orden' => 3],
            ['nombre' => '4°', 'nivel' => 'secundaria', 'orden' => 4],
            ['nombre' => '5°', 'nivel' => 'secundaria', 'orden' => 5],
        ];

        foreach ($grados as $grado) {
            DB::table('grados')->insert([
                'nombre'     => $grado['nombre'],
                'nivel'      => $grado['nivel'],
                'orden'      => $grado['orden'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}