<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConfiguracionSeeder extends Seeder {
    public function run(): void {
        DB::table('configuracion')->insert([
            'nombre_colegio'    => 'Institución Educativa Mi Colegio',
            'ruc'               => '20000000001',
            'direccion'         => 'Av. Principal 123, Piura',
            'telefono'          => '073-000000',
            'email'             => 'colegio@colegio.com',
            'hora_entrada'      => '07:30:00',
            'minutos_tolerancia'=> 15,
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);
    }
}