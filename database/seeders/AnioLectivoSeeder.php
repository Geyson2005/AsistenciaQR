<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AnioLectivoSeeder extends Seeder {
    public function run(): void {
        DB::table('anios_lectivos')->insert([
            'nombre'      => date('Y'),
            'fecha_inicio'=> date('Y') . '-03-01',
            'fecha_fin'   => date('Y') . '-12-20',
            'estado'      => 'activo',
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);
    }
}