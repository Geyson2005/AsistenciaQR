<?php

namespace App\Console\Commands;

use App\Services\QrService;
use Illuminate\Console\Command;

class GenerarQrTodos extends Command
{
    /**
     * Nombre y firma del comando.
     */
    protected $signature = 'qr:generar-todos
                            {--regenerar : Regenera QRs aunque ya existan (genera nuevos tokens)}
                            {--solo-faltantes : Solo genera QRs que no existen o tienen imágenes faltantes}';

    /**
     * Descripción del comando.
     */
    protected $description = 'Genera o regenera los códigos QR de todos los alumnos del sistema';

    public function __construct(private QrService $qrService)
    {
        parent::__construct();
    }

    /**
     * Ejecuta el comando.
     */
    public function handle(): int
    {
        $regenerar = $this->option('regenerar');

        $this->info('════════════════════════════════════════════════');
        $this->info('  Sistema de Asistencias — Generador de QR      ');
        $this->info('════════════════════════════════════════════════');

        if ($regenerar) {
            $this->warn('⚠  Modo REGENERAR: se crearán nuevos tokens para todos los alumnos.');
            $this->warn('   Los QR anteriores dejarán de funcionar.');
            if (!$this->confirm('¿Deseas continuar?')) {
                $this->info('Operación cancelada.');
                return self::SUCCESS;
            }
        }

        $total = \App\Models\Alumno::count();
        $this->info("📋 Total de alumnos a procesar: {$total}");
        $this->newLine();

        $bar = $this->output->createProgressBar($total);
        $bar->setFormat(' %current%/%max% [%bar%] %percent:3s%% — %message%');
        $bar->setMessage('Iniciando...');
        $bar->start();

        $procesados = 0;
        $errores    = 0;

        $resultados = $this->qrService->generarTodos(
            $regenerar,
            function ($alumno, $exito, $error = null) use ($bar, &$procesados, &$errores) {
                if ($exito) {
                    $procesados++;
                    $bar->setMessage("✅ {$alumno->apellidos}, {$alumno->nombres}");
                } else {
                    $errores++;
                    $bar->setMessage("❌ Error en {$alumno->codigo_alumno}: {$error}");
                }
                $bar->advance();
            }
        );

        $bar->finish();
        $this->newLine(2);

        $this->info('════════════════════════════════════════════════');
        $this->info("✅ QRs generados exitosamente : {$resultados['procesados']}");

        if ($resultados['errores'] > 0) {
            $this->error("❌ Errores encontrados       : {$resultados['errores']}");
        }

        $this->info('════════════════════════════════════════════════');
        $this->newLine();

        return self::SUCCESS;
    }
}