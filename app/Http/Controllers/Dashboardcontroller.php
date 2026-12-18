<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\AnioLectivo;
use App\Models\Asistencia;
use App\Models\Incidencia;
use App\Models\Seccion;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Año lectivo activo
        $anioActivo = AnioLectivo::where('estado', 'activo')->first();

        // ── CARDS PRINCIPALES ──────────────────────────────────────────────

        // Total de alumnos activos (matriculados en el año activo)
        $totalAlumnos = 0;
        $seccionesActivas = 0;
        $asistenciaHoyPct = 0;
        $incidenciasMes = 0;

        if ($anioActivo) {
            $totalAlumnos = \App\Models\Matricula::where('anio_lectivo_id', $anioActivo->id)
                ->where('estado', 'activo')
                ->count();

            $seccionesActivas = Seccion::where('anio_lectivo_id', $anioActivo->id)->count();

            // Asistencia de hoy
            $hoy = Carbon::today();
            $totalHoy     = Asistencia::whereDate('fecha', $hoy)
                ->where('anio_lectivo_id', $anioActivo->id)
                ->count();
            $presentesHoy = Asistencia::whereDate('fecha', $hoy)
                ->where('anio_lectivo_id', $anioActivo->id)
                ->whereIn('estado', ['presente', 'tardanza'])
                ->count();

            $asistenciaHoyPct = $totalHoy > 0
                ? round(($presentesHoy / $totalHoy) * 100, 1)
                : 0;

            // Incidencias del mes actual
            $incidenciasMes = Incidencia::where('anio_lectivo_id', $anioActivo->id)
                ->whereYear('fecha_incidencia', $hoy->year)
                ->whereMonth('fecha_incidencia', $hoy->month)
                ->count();
        }

        // ── GRÁFICO DE BARRAS: Asistencia de la semana actual ──────────────
        $semana = [];
        if ($anioActivo) {
            $inicioSemana = Carbon::now()->startOfWeek(Carbon::MONDAY);
            for ($i = 0; $i < 6; $i++) {
                $dia = $inicioSemana->copy()->addDays($i);
                $semana[] = [
                    'dia'        => $dia->isoFormat('ddd D'),
                    'presentes'  => Asistencia::whereDate('fecha', $dia)
                        ->where('anio_lectivo_id', $anioActivo->id)
                        ->where('estado', 'presente')->count(),
                    'tardanzas'  => Asistencia::whereDate('fecha', $dia)
                        ->where('anio_lectivo_id', $anioActivo->id)
                        ->where('estado', 'tardanza')->count(),
                    'faltas'     => Asistencia::whereDate('fecha', $dia)
                        ->where('anio_lectivo_id', $anioActivo->id)
                        ->where('estado', 'falta')->count(),
                ];
            }
        }

        // ── GRÁFICO DE DONA: Tipos de incidencias del mes ─────────────────
        $incidenciasPorTipo = [];
        if ($anioActivo) {
            $hoy = Carbon::today();
            $incidenciasPorTipo = Incidencia::where('anio_lectivo_id', $anioActivo->id)
                ->whereYear('fecha_incidencia', $hoy->year)
                ->whereMonth('fecha_incidencia', $hoy->month)
                ->select('tipo', DB::raw('count(*) as total'))
                ->groupBy('tipo')
                ->pluck('total', 'tipo')
                ->toArray();
        }

        // ── ÚLTIMAS 10 ASISTENCIAS DE HOY ─────────────────────────────────
        $ultimasAsistencias = [];
        if ($anioActivo) {
            $ultimasAsistencias = Asistencia::with(['alumno', 'seccion.grado', 'docente'])
                ->whereDate('fecha', Carbon::today())
                ->where('anio_lectivo_id', $anioActivo->id)
                ->latest('hora_registro')
                ->take(10)
                ->get();
        }

        // ── ÚLTIMAS 5 INCIDENCIAS ──────────────────────────────────────────
        $ultimasIncidencias = [];
        if ($anioActivo) {
            $ultimasIncidencias = Incidencia::with(['alumno', 'docente'])
                ->where('anio_lectivo_id', $anioActivo->id)
                ->latest()
                ->take(5)
                ->get();
        }

        return view('dashboard', compact(
            'anioActivo',
            'totalAlumnos',
            'seccionesActivas',
            'asistenciaHoyPct',
            'incidenciasMes',
            'semana',
            'incidenciasPorTipo',
            'ultimasAsistencias',
            'ultimasIncidencias'
        ));
    }
}