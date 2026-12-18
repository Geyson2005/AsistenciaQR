<?php

namespace App\Http\Controllers;


use App\Models\Alumno;
use App\Models\AnioLectivo;
use App\Models\Asistencia;
use App\Models\Configuracion;
use App\Models\Docente;
use App\Models\Grado;
use App\Models\Incidencia;
use App\Models\Matricula;
use App\Models\Seccion;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ReporteController extends Controller
{
    // ── Página principal ────────────────────────────────────────────
    public function index()
    {
        $anioActivo = AnioLectivo::where('estado', 'activo')->first();
        return view('reportes.index', compact('anioActivo'));
    }

    // ══════════════════════════════════════════════════════════════
    // R1 — ASISTENCIA DIARIA POR SECCIÓN
    // ══════════════════════════════════════════════════════════════

    public function asistenciaDiaria(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado', 'activo')->first();
        $secciones  = Seccion::with('grado')->where('anio_lectivo_id', $anioActivo?->id)->get();
        $seccion    = null;
        $datos      = collect();
        $resumen    = [];
        $fecha      = $request->fecha ?? Carbon::today()->format('Y-m-d');

        if ($request->filled('seccion_id')) {
            $seccion = Seccion::with('grado', 'anioLectivo')->find($request->seccion_id);
            ['datos' => $datos, 'resumen' => $resumen] = $this->calcularAsistenciaDiaria($seccion->id, $fecha, $anioActivo->id);
        }

        return view('reportes.asistencia_diaria', compact('anioActivo','secciones','seccion','datos','fecha','resumen'));
    }

    public function asistenciaDiariaPdf(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado', 'activo')->first();
        $seccion    = Seccion::with('grado', 'anioLectivo')->find($request->seccion_id);
        $fecha      = $request->fecha ?? Carbon::today()->format('Y-m-d');
        ['datos' => $datos, 'resumen' => $resumen] = $this->calcularAsistenciaDiaria($seccion->id, $fecha, $anioActivo->id);
        $config = Configuracion::obtener();
        $pdf = Pdf::loadView('reportes.pdf.asistencia_diaria', compact('anioActivo','seccion','datos','fecha','resumen','config'))
            ->setPaper('a4', 'portrait');
        return $pdf->stream("asistencia_diaria_{$fecha}.pdf");
    }

    public function asistenciaDiariaExcel(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado', 'activo')->first();
        $seccion    = Seccion::with('grado', 'anioLectivo')->find($request->seccion_id);
        $fecha      = $request->fecha ?? Carbon::today()->format('Y-m-d');
        ['datos' => $datos, 'resumen' => $resumen] = $this->calcularAsistenciaDiaria($seccion->id, $fecha, $anioActivo->id);
        return Excel::download(new \App\Exports\AsistenciaDiariaExport(compact('anioActivo','seccion','datos','fecha','resumen')), "asistencia_diaria_{$fecha}.xlsx");
    }

    private function calcularAsistenciaDiaria(int $seccionId, string $fecha, int $anioId): array
    {
        $alumnos = Alumno::whereHas('matriculas', fn($q) => $q
            ->where('seccion_id', $seccionId)->where('anio_lectivo_id', $anioId)->where('estado','activo')
        )->orderBy('apellidos')->get();

        $asistencias = Asistencia::where('seccion_id', $seccionId)->whereDate('fecha', $fecha)
            ->get()->keyBy('alumno_id');

        $datos = collect();
        foreach ($alumnos as $alumno) {
            $reg = $asistencias[$alumno->id] ?? null;
            $datos->push(['alumno'=>$alumno,'estado'=>$reg?->estado??'sin_registro','hora'=>$reg?->hora_registro,'observacion'=>$reg?->observacion,'tipo'=>$reg?->tipo_registro]);
        }

        $resumen = [
            'presentes'   => $datos->where('estado','presente')->count(),
            'tardanzas'   => $datos->where('estado','tardanza')->count(),
            'faltas'      => $datos->where('estado','falta')->count(),
            'justificados'=> $datos->where('estado','justificado')->count(),
            'sin_registro'=> $datos->where('estado','sin_registro')->count(),
            'total'       => $datos->count(),
        ];
        $resumen['pct'] = $resumen['total'] > 0
            ? round((($resumen['presentes'] + $resumen['tardanzas']) / $resumen['total']) * 100, 1) : 0;

        return compact('datos', 'resumen');
    }

    // ══════════════════════════════════════════════════════════════
    // R2 — KARDEX DE ALUMNO (ASISTENCIA MENSUAL)
    // ══════════════════════════════════════════════════════════════

    public function asistenciaAlumno(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado', 'activo')->first();
        $alumnos    = Alumno::whereHas('matriculas', fn($q) => $q->where('anio_lectivo_id', $anioActivo?->id)->where('estado','activo'))->orderBy('apellidos')->get();
        $alumno     = null; $datos = collect(); $diasMes = []; $resumen = [];
        $mes        = $request->mes  ?? Carbon::now()->month;
        $anio       = $request->anio ?? Carbon::now()->year;

        if ($request->filled('alumno_id')) {
            $alumno  = Alumno::find($request->alumno_id);
            $diasMes = $this->diasHabilesMes($mes, $anio);
            $asists  = Asistencia::where('alumno_id', $alumno->id)->whereYear('fecha',$anio)->whereMonth('fecha',$mes)->get()->keyBy(fn($a) => $a->fecha->format('Y-m-d'));
            foreach ($diasMes as $dia) { $reg = $asists[$dia] ?? null; $datos->push(['dia'=>$dia,'estado'=>$reg?->estado,'hora'=>$reg?->hora_registro]); }
            $resumen = $this->calcularResumen($datos);
        }
        $config = Configuracion::obtener();

        return view('reportes.asistencia_alumno', compact('anioActivo','alumnos','alumno','datos','mes','anio','diasMes','resumen','config'));
    }

    public function asistenciaAlumnoPdf(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado','activo')->first();
        $alumno     = Alumno::find($request->alumno_id);
        $mes        = $request->mes  ?? Carbon::now()->month;
        $anio       = $request->anio ?? Carbon::now()->year;
        $diasMes    = $this->diasHabilesMes($mes, $anio);
        $asists     = Asistencia::where('alumno_id', $alumno->id)->whereYear('fecha',$anio)->whereMonth('fecha',$mes)->get()->keyBy(fn($a) => $a->fecha->format('Y-m-d'));
        $datos      = collect();
        foreach ($diasMes as $dia) { $reg = $asists[$dia] ?? null; $datos->push(['dia'=>$dia,'estado'=>$reg?->estado,'hora'=>$reg?->hora_registro]); }
        $resumen    = $this->calcularResumen($datos);
        $config     = Configuracion::obtener();
        $pdf = Pdf::loadView('reportes.pdf.asistencia_alumno', compact('anioActivo','alumno','datos','mes','anio','diasMes','resumen','config'))->setPaper('a4','landscape');
        return $pdf->stream("kardex_{$alumno->codigo_alumno}.pdf");
    }

    public function asistenciaAlumnoExcel(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado','activo')->first();
        $alumno     = Alumno::find($request->alumno_id);
        $mes        = $request->mes  ?? Carbon::now()->month;
        $anio       = $request->anio ?? Carbon::now()->year;
        $diasMes    = $this->diasHabilesMes($mes, $anio);
        $asists     = Asistencia::where('alumno_id', $alumno->id)->whereYear('fecha',$anio)->whereMonth('fecha',$mes)->get()->keyBy(fn($a) => $a->fecha->format('Y-m-d'));
        $datos      = collect();
        foreach ($diasMes as $dia) { $reg = $asists[$dia] ?? null; $datos->push(['dia'=>$dia,'estado'=>$reg?->estado]); }
        $resumen = $this->calcularResumen($datos);
        return Excel::download(new \App\Exports\AsistenciaAlumnoExport(compact('anioActivo','alumno','datos','mes','anio','diasMes','resumen')), "kardex_{$alumno->codigo_alumno}.xlsx");
    }

    // ══════════════════════════════════════════════════════════════
    // R3 — ASISTENCIA MENSUAL POR SECCIÓN (GRILLA)
    // ══════════════════════════════════════════════════════════════

    public function asistenciaSeccionMensual(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado','activo')->first();
        $secciones  = Seccion::with('grado')->where('anio_lectivo_id', $anioActivo?->id)->get();
        $seccion    = null; $grilla = []; $diasMes = [];
        $mes        = $request->mes  ?? Carbon::now()->month;
        $anio       = $request->anio ?? Carbon::now()->year;

        if ($request->filled('seccion_id')) {
            $seccion = Seccion::with('grado','anioLectivo')->find($request->seccion_id);
            $diasMes = $this->diasHabilesMes($mes, $anio);
            $grilla  = $this->construirGrillaSeccion($seccion->id, $diasMes, $anioActivo->id);
        }
        $config = Configuracion::obtener();

        return view('reportes.asistencia_seccion_mensual', compact('anioActivo','secciones','seccion','grilla','diasMes','mes','anio'));
    }

    public function asistenciaSeccionMensualPdf(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado','activo')->first();
        $seccion    = Seccion::with('grado','anioLectivo')->find($request->seccion_id);
        $mes        = $request->mes  ?? Carbon::now()->month;
        $anio       = $request->anio ?? Carbon::now()->year;
        $diasMes    = $this->diasHabilesMes($mes, $anio);
        $grilla     = $this->construirGrillaSeccion($seccion->id, $diasMes, $anioActivo->id);
        $config     = Configuracion::obtener();
        $pdf = Pdf::loadView('reportes.pdf.asistencia_seccion_mensual', compact('anioActivo','seccion','grilla','diasMes','mes','anio','config'))->setPaper('a4','landscape');
        return $pdf->stream('asistencia_seccion_mensual.pdf');
    }

    public function asistenciaSeccionMensualExcel(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado','activo')->first();
        $seccion    = Seccion::with('grado','anioLectivo')->find($request->seccion_id);
        $mes        = $request->mes  ?? Carbon::now()->month;
        $anio       = $request->anio ?? Carbon::now()->year;
        $diasMes    = $this->diasHabilesMes($mes, $anio);
        $grilla     = $this->construirGrillaSeccion($seccion->id, $diasMes, $anioActivo->id);
        return Excel::download(new \App\Exports\AsistenciaSeccionMensualExport(compact('anioActivo','seccion','grilla','diasMes','mes','anio')), 'asistencia_seccion_mensual.xlsx');
    }

    private function construirGrillaSeccion(int $seccionId, array $diasMes, int $anioId): array
    {
        $alumnos = Alumno::whereHas('matriculas', fn($q) => $q->where('seccion_id',$seccionId)->where('anio_lectivo_id',$anioId)->where('estado','activo'))->orderBy('apellidos')->get();
        $asistencias = Asistencia::where('seccion_id',$seccionId)->whereIn('fecha',$diasMes)->get()->groupBy('alumno_id');
        $grilla = [];
        foreach ($alumnos as $alumno) {
            $fila = ['alumno'=>$alumno,'dias'=>[],'resumen'=>[]];
            foreach ($diasMes as $dia) {
                $reg = $asistencias[$alumno->id]?->firstWhere(fn($a) => $a->fecha->format('Y-m-d') === $dia);
                $fila['dias'][$dia] = $reg?->estado;
            }
            $col = collect(array_values($fila['dias']))->map(fn($e) => ['estado'=>$e]);
            $fila['resumen'] = $this->calcularResumen($col);
            $grilla[] = $fila;
        }
        return $grilla;
    }

    // ══════════════════════════════════════════════════════════════
    // R4 — ASISTENCIA POR PERÍODO
    // ══════════════════════════════════════════════════════════════

    public function asistenciaPeriodo(Request $request)
{
    $anioActivo = AnioLectivo::where('estado','activo')->first();
    $secciones  = Seccion::with('grado')->where('anio_lectivo_id',$anioActivo?->id)->get();
    $grados     = Grado::orderBy('nivel')->orderBy('orden')->get();
    $alumnos    = Alumno::whereHas('matriculas', function($q) use ($anioActivo) {
                        $q->where('anio_lectivo_id',$anioActivo?->id)
                          ->where('estado','activo');
                    })
                    ->orderBy('apellidos')
                    ->get();

    $alumno     = null; // 🔹 inicializamos
    $datos      = collect();
    $fechaDesde = $request->fecha_desde ?? Carbon::now()->startOfMonth()->format('Y-m-d');
    $fechaHasta = $request->fecha_hasta ?? Carbon::today()->format('Y-m-d');

    if ($request->filled('alumno_id')) {
        $alumno = Alumno::find($request->alumno_id);
        $datos  = $this->calcularPeriodo($request, $anioActivo, $fechaDesde, $fechaHasta);
    }

    $config = Configuracion::obtener();

    return view('reportes.asistencia_periodo', compact(
        'anioActivo','secciones','grados','alumnos','datos','fechaDesde','fechaHasta','config','alumno'
    ));
}



    public function asistenciaPeriodoPdf(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado','activo')->first();
        $fechaDesde = $request->fecha_desde ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $fechaHasta = $request->fecha_hasta ?? Carbon::today()->format('Y-m-d');
        $datos      = $this->calcularPeriodo($request, $anioActivo, $fechaDesde, $fechaHasta);
        $config     = Configuracion::obtener();
        $pdf = Pdf::loadView('reportes.pdf.asistencia_periodo', compact('anioActivo','datos','fechaDesde','fechaHasta','config'))->setPaper('a4','portrait');
        return $pdf->stream('asistencia_periodo.pdf');
    }

    public function asistenciaPeriodoExcel(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado','activo')->first();
        $fechaDesde = $request->fecha_desde ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $fechaHasta = $request->fecha_hasta ?? Carbon::today()->format('Y-m-d');
        $datos      = $this->calcularPeriodo($request, $anioActivo, $fechaDesde, $fechaHasta);
        return Excel::download(new \App\Exports\AsistenciaPeriodoExport(compact('anioActivo','datos','fechaDesde','fechaHasta')), 'asistencia_periodo.xlsx');
    }

    private function calcularPeriodo(Request $request, $anioActivo, string $desde, string $hasta)
{
    $query = Alumno::whereHas('matriculas', fn($q) => $q->where('anio_lectivo_id',$anioActivo->id)->where('estado','activo')
        ->when($request->seccion_id, fn($q2) => $q2->where('seccion_id',$request->seccion_id))
    )->orderBy('apellidos');

    if ($request->filled('grado_id')) {
        $query->whereHas('matriculas.seccion', fn($q) => $q->where('grado_id',$request->grado_id));
    }

    $alumnos = $query->get();

    $totalDias = 0;
    $d = Carbon::parse($desde);
    while ($d->lte(Carbon::parse($hasta))) {
        if (!$d->isSunday()) $totalDias++;
        $d->addDay();
    }

    return $alumnos->map(function($alumno) use ($totalDias, $desde, $hasta) {
        $stats = Asistencia::where('alumno_id',$alumno->id)
            ->whereDate('fecha','>=',$desde)
            ->whereDate('fecha','<=',$hasta)
            ->select('estado',DB::raw('count(*) as total'))
            ->groupBy('estado')
            ->pluck('total','estado');

        $presentes = ($stats['presente']??0) + ($stats['tardanza']??0);
        $pct = $totalDias > 0 ? round(($presentes / $totalDias) * 100, 1) : 0;

        // 🔹 Aquí agregamos la fecha de inicio y fin del período
        return [
            'alumno'       => $alumno,
            'fecha_desde'  => $desde,
            'fecha_hasta'  => $hasta,
            'total_dias'   => $totalDias,
            'presentes'    => $presentes,
            'tardanzas'    => $stats['tardanza']??0,
            'faltas'       => $stats['falta']??0,
            'justificados' => $stats['justificado']??0,
            'pct'          => $pct
        ];
    })->sortByDesc('pct')->values();
}

    // ══════════════════════════════════════════════════════════════
    // R5 — FALTAS FRECUENTES
    // ══════════════════════════════════════════════════════════════

    public function faltasFrecuentes(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado','activo')->first();
        $secciones  = Seccion::with('grado')->where('anio_lectivo_id',$anioActivo?->id)->get();
        $minFaltas  = $request->min_faltas ?? 3;
        $mes        = $request->mes  ?? Carbon::now()->month;
        $anio       = $request->anio ?? Carbon::now()->year;
        $datos      = collect();

        if ($request->filled('seccion_id') || $request->boolean('buscar')) {
            $datos = $this->calcularFaltasFrecuentes($request, $anioActivo, $minFaltas, $mes, $anio);
        }
        $config = Configuracion::obtener();

        return view('reportes.faltas_frecuentes', compact('anioActivo','secciones','datos','minFaltas','mes','anio'));
    }

    public function faltasFrecuentesPdf(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado','activo')->first();
        $minFaltas  = $request->min_faltas ?? 3;
        $mes        = $request->mes  ?? Carbon::now()->month;
        $anio       = $request->anio ?? Carbon::now()->year;
        $datos      = $this->calcularFaltasFrecuentes($request, $anioActivo, $minFaltas, $mes, $anio);
        $config     = Configuracion::obtener();
        $pdf = Pdf::loadView('reportes.pdf.faltas_frecuentes', compact('anioActivo','datos','minFaltas','mes','anio','config'))->setPaper('a4','portrait');
        return $pdf->stream('faltas_frecuentes.pdf');
    }

    public function faltasFrecuentesExcel(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado','activo')->first();
        $minFaltas  = $request->min_faltas ?? 3;
        $mes        = $request->mes  ?? Carbon::now()->month;
        $anio       = $request->anio ?? Carbon::now()->year;
        $datos      = $this->calcularFaltasFrecuentes($request, $anioActivo, $minFaltas, $mes, $anio);
        return Excel::download(new \App\Exports\FaltasFrecuentesExport(compact('anioActivo','datos','minFaltas','mes','anio')), 'faltas_frecuentes.xlsx');
    }

    private function calcularFaltasFrecuentes(Request $request, $anioActivo, int $minFaltas, int $mes, int $anio)
    {
        $rows = Asistencia::where('anio_lectivo_id',$anioActivo->id)->where('estado','falta')
            ->whereYear('fecha',$anio)->whereMonth('fecha',$mes)
            ->when($request->seccion_id, fn($q) => $q->where('seccion_id',$request->seccion_id))
            ->select('alumno_id',DB::raw('count(*) as total_faltas'))
            ->groupBy('alumno_id')->having('total_faltas','>=',$minFaltas)->orderByDesc('total_faltas')->get();

        return $rows->map(function($row) {
            $alumno    = Alumno::with('apoderados')->find($row->alumno_id);
            $apoderado = $alumno?->apoderados->where('es_principal',true)->first() ?? $alumno?->apoderados->first();
            return ['alumno'=>$alumno,'total_faltas'=>$row->total_faltas,'apoderado'=>$apoderado];
        });
    }

    // ══════════════════════════════════════════════════════════════
    // R6 — ASISTENCIA POR DOCENTE
    // ══════════════════════════════════════════════════════════════

    public function asistenciaDocente(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado','activo')->first();
        $docentes   = Docente::where('status','active')->orderBy('apellidos')->get();
        $fechaDesde = $request->fecha_desde ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $fechaHasta = $request->fecha_hasta ?? Carbon::today()->format('Y-m-d');
        $datos      = $this->calcularAsistenciaDocente($request, $anioActivo, $fechaDesde, $fechaHasta);
        $config = Configuracion::obtener();
        return view('reportes.asistencia_docente', compact('anioActivo','docentes','datos','fechaDesde','fechaHasta'));
    }

    public function asistenciaDocentePdf(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado','activo')->first();
        $fechaDesde = $request->fecha_desde ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $fechaHasta = $request->fecha_hasta ?? Carbon::today()->format('Y-m-d');
        $datos      = $this->calcularAsistenciaDocente($request, $anioActivo, $fechaDesde, $fechaHasta);
        $config     = Configuracion::obtener();
        $pdf = Pdf::loadView('reportes.pdf.asistencia_docente', compact('anioActivo','datos','fechaDesde','fechaHasta','config'))->setPaper('a4','portrait');
        return $pdf->stream('asistencia_docente.pdf');
    }

    public function asistenciaDocenteExcel(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado','activo')->first();
        $fechaDesde = $request->fecha_desde ?? Carbon::now()->startOfMonth()->format('Y-m-d');
        $fechaHasta = $request->fecha_hasta ?? Carbon::today()->format('Y-m-d');
        $datos      = $this->calcularAsistenciaDocente($request, $anioActivo, $fechaDesde, $fechaHasta);
        return Excel::download(new \App\Exports\AsistenciaDocenteExport(compact('anioActivo','datos','fechaDesde','fechaHasta')), 'asistencia_docente.xlsx');
    }

    private function calcularAsistenciaDocente(Request $request, $anioActivo, string $desde, string $hasta)
    {
        $rows = Asistencia::with('docente','seccion.grado')
            ->where('anio_lectivo_id',$anioActivo?->id)
            ->whereDate('fecha','>=',$desde)->whereDate('fecha','<=',$hasta)
            ->when($request->docente_id, fn($q) => $q->where('docente_id',$request->docente_id))
            ->select('docente_id','seccion_id','fecha',DB::raw('count(*) as total'))
            ->groupBy('docente_id','seccion_id','fecha')->get();

        return $rows->groupBy('docente_id')->map(function($group) {
            return ['docente'=>$group->first()->docente,'total_registros'=>$group->sum('total'),'dias_lista'=>$group->count(),'secciones'=>$group->groupBy('seccion_id')->count()];
        })->values();
    }

    // ══════════════════════════════════════════════════════════════
    // R7 — INCIDENCIAS POR ALUMNO
    // ══════════════════════════════════════════════════════════════

   public function incidenciasAlumno(Request $request)
{
    $anioActivo = AnioLectivo::where('estado','activo')->first();
    $alumnos    = Alumno::whereHas('matriculas', fn($q) =>
        $q->where('anio_lectivo_id',$anioActivo?->id)
          ->where('estado','activo')
    )->orderBy('apellidos')->get();

    $alumno = null;
    $datos  = collect(); // 🔹 inicializamos vacío

    if ($request->filled('alumno_id')) {
        $alumno = Alumno::find($request->alumno_id);
        $datos  = Incidencia::where('alumno_id',$alumno->id)
    ->orderBy('fecha_incidencia','asc')
    ->get();

    }

    $config = Configuracion::obtener();

    return view('reportes.incidencias_alumno', compact(
        'anioActivo','alumnos','alumno','datos','config'
    ));
}

    public function incidenciasAlumnoPdf(Request $request)
    {
        $anioActivo  = AnioLectivo::where('estado','activo')->first();
        $alumno      = Alumno::find($request->alumno_id);
        $fechaDesde  = $request->fecha_desde; $fechaHasta = $request->fecha_hasta;
        $incidencias = Incidencia::with('docente')->where('alumno_id',$alumno->id)->where('anio_lectivo_id',$anioActivo->id)->when($fechaDesde,fn($q)=>$q->whereDate('fecha_incidencia','>=',$fechaDesde))->when($fechaHasta,fn($q)=>$q->whereDate('fecha_incidencia','<=',$fechaHasta))->orderByDesc('fecha_incidencia')->get();
        $resumen     = ['total'=>$incidencias->count(),'por_tipo'=>$incidencias->groupBy('tipo')->map->count(),'por_gravedad'=>$incidencias->groupBy('nivel_gravedad')->map->count()];
        $config      = Configuracion::obtener();
        $pdf = Pdf::loadView('reportes.pdf.incidencias_alumno', compact('anioActivo','alumno','incidencias','resumen','fechaDesde','fechaHasta','config'))->setPaper('a4','portrait');
        return $pdf->stream("incidencias_{$alumno->codigo_alumno}.pdf");
    }

    public function incidenciasAlumnoExcel(Request $request)
    {
        $anioActivo  = AnioLectivo::where('estado','activo')->first();
        $alumno      = Alumno::find($request->alumno_id);
        $fechaDesde  = $request->fecha_desde; $fechaHasta = $request->fecha_hasta;
        $incidencias = Incidencia::with('docente')->where('alumno_id',$alumno->id)->where('anio_lectivo_id',$anioActivo->id)->when($fechaDesde,fn($q)=>$q->whereDate('fecha_incidencia','>=',$fechaDesde))->when($fechaHasta,fn($q)=>$q->whereDate('fecha_incidencia','<=',$fechaHasta))->orderByDesc('fecha_incidencia')->get();
        return Excel::download(new \App\Exports\IncidenciasAlumnoExport(compact('alumno','incidencias','fechaDesde','fechaHasta')), "incidencias_{$alumno->codigo_alumno}.xlsx");
    }

    // ══════════════════════════════════════════════════════════════
    // R8 — INCIDENCIAS POR SECCIÓN
    // ══════════════════════════════════════════════════════════════

    public function incidenciasSeccion(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado','activo')->first();
        $secciones  = Seccion::with('grado')->where('anio_lectivo_id',$anioActivo?->id)->get();
        $seccion    = null; $datos = collect();
        $fechaDesde = $request->fecha_desde; $fechaHasta = $request->fecha_hasta;

        if ($request->filled('seccion_id')) {
            $seccion = Seccion::with('grado','anioLectivo')->find($request->seccion_id);
            $datos   = Incidencia::with(['alumno','docente'])->where('seccion_id',$seccion->id)->where('anio_lectivo_id',$anioActivo->id)
                ->when($request->tipo,fn($q)=>$q->where('tipo',$request->tipo))
                ->when($request->nivel_gravedad,fn($q)=>$q->where('nivel_gravedad',$request->nivel_gravedad))
                ->when($fechaDesde,fn($q)=>$q->whereDate('fecha_incidencia','>=',$fechaDesde))
                ->when($fechaHasta,fn($q)=>$q->whereDate('fecha_incidencia','<=',$fechaHasta))
                ->orderByDesc('fecha_incidencia')->get();
        }
        $config = Configuracion::obtener();
        return view('reportes.incidencias_seccion', compact('anioActivo','secciones','seccion','datos','fechaDesde','fechaHasta'));
    }

    public function incidenciasSeccionPdf(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado','activo')->first();
        $seccion    = Seccion::with('grado','anioLectivo')->find($request->seccion_id);
        $fechaDesde = $request->fecha_desde; $fechaHasta = $request->fecha_hasta;
        $datos      = Incidencia::with(['alumno','docente'])->where('seccion_id',$seccion->id)->where('anio_lectivo_id',$anioActivo->id)->when($fechaDesde,fn($q)=>$q->whereDate('fecha_incidencia','>=',$fechaDesde))->when($fechaHasta,fn($q)=>$q->whereDate('fecha_incidencia','<=',$fechaHasta))->orderByDesc('fecha_incidencia')->get();
        $config     = Configuracion::obtener();
        $pdf = Pdf::loadView('reportes.pdf.incidencias_seccion', compact('anioActivo','seccion','datos','fechaDesde','fechaHasta','config'))->setPaper('a4','portrait');
        return $pdf->stream('incidencias_seccion.pdf');
    }

    public function incidenciasSeccionExcel(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado','activo')->first();
        $seccion    = Seccion::with('grado','anioLectivo')->find($request->seccion_id);
        $fechaDesde = $request->fecha_desde; $fechaHasta = $request->fecha_hasta;
        $datos      = Incidencia::with(['alumno','docente'])->where('seccion_id',$seccion->id)->where('anio_lectivo_id',$anioActivo->id)->when($fechaDesde,fn($q)=>$q->whereDate('fecha_incidencia','>=',$fechaDesde))->when($fechaHasta,fn($q)=>$q->whereDate('fecha_incidencia','<=',$fechaHasta))->orderByDesc('fecha_incidencia')->get();
        return Excel::download(new \App\Exports\IncidenciasSeccionExport(compact('seccion','datos','fechaDesde','fechaHasta')), 'incidencias_seccion.xlsx');
    }

    // ══════════════════════════════════════════════════════════════
    // R9 — ESTADÍSTICA INCIDENCIAS
    // ══════════════════════════════════════════════════════════════
public function incidenciasEstadistica(Request $request)
{
    $anioActivo = AnioLectivo::where('estado','activo')->first();
    $fechaDesde = $request->fecha_desde ?? Carbon::now()->startOfYear()->format('Y-m-d');
    $fechaHasta = $request->fecha_hasta ?? Carbon::today()->format('Y-m-d');

    ['porTipo'=>$porTipo,'porGravedad'=>$porGravedad,'porMes'=>$porMes] =
        $this->calcularEstadIncidencias($anioActivo, $fechaDesde, $fechaHasta);

    $estadisticas = [
        'tipos'          => $porTipo->pluck('total','tipo')->toArray(),
        'nivel_gravedad' => $porGravedad->pluck('total','nivel_gravedad')->toArray(),
        'meses'          => $porMes->pluck('total','mes')->toArray(),
    ];

    $config = Configuracion::obtener();

    return view('reportes.incidencias_estadistica',
        compact('anioActivo','estadisticas','fechaDesde','fechaHasta','config'));
}

    public function incidenciasEstadisticaPdf(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado','activo')->first();
        $fechaDesde = $request->fecha_desde ?? Carbon::now()->startOfYear()->format('Y-m-d');
        $fechaHasta = $request->fecha_hasta ?? Carbon::today()->format('Y-m-d');
        ['porTipo'=>$porTipo,'porGravedad'=>$porGravedad,'porMes'=>$porMes] = $this->calcularEstadIncidencias($anioActivo, $fechaDesde, $fechaHasta);
        $config = Configuracion::obtener();
        $pdf = Pdf::loadView('reportes.pdf.incidencias_estadistica', compact('anioActivo','porTipo','porGravedad','porMes','fechaDesde','fechaHasta','config'))->setPaper('a4','portrait');
        return $pdf->stream('incidencias_estadistica.pdf');
    }

    public function incidenciasEstadisticaExcel(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado','activo')->first();
        $fechaDesde = $request->fecha_desde ?? Carbon::now()->startOfYear()->format('Y-m-d');
        $fechaHasta = $request->fecha_hasta ?? Carbon::today()->format('Y-m-d');
        ['porTipo'=>$porTipo,'porGravedad'=>$porGravedad,'porMes'=>$porMes] = $this->calcularEstadIncidencias($anioActivo, $fechaDesde, $fechaHasta);
        return Excel::download(new \App\Exports\IncidenciasEstadisticaExport(compact('porTipo','porGravedad','porMes','fechaDesde','fechaHasta')), 'incidencias_estadistica.xlsx');
    }

    private function calcularEstadIncidencias($anioActivo, $desde, $hasta)
{
    $porTipo = Incidencia::where('anio_lectivo_id',$anioActivo->id)
        ->whereBetween('fecha_incidencia', [$desde, $hasta])
        ->select('tipo', DB::raw('count(*) as total'))
        ->groupBy('tipo')
        ->get();

    $porGravedad = Incidencia::where('anio_lectivo_id',$anioActivo->id)
        ->whereBetween('fecha_incidencia', [$desde, $hasta])
        ->select('nivel_gravedad', DB::raw('count(*) as total'))
        ->groupBy('nivel_gravedad')
        ->get();

    $porMes = Incidencia::where('anio_lectivo_id',$anioActivo->id)
        ->whereBetween('fecha_incidencia', [$desde, $hasta])
        ->select(DB::raw('MONTH(fecha_incidencia) as mes'), DB::raw('count(*) as total'))
        ->groupBy('mes')
        ->orderBy('mes')
        ->get();

    return ['porTipo'=>$porTipo,'porGravedad'=>$porGravedad,'porMes'=>$porMes];
}

    // ══════════════════════════════════════════════════════════════
    // R10 — RANKING INCIDENCIAS
    // ══════════════════════════════════════════════════════════════

    public function incidenciasRanking(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado','activo')->first();
        $secciones  = Seccion::with('grado')->where('anio_lectivo_id',$anioActivo?->id)->get();
        $fechaDesde = $request->fecha_desde ?? Carbon::now()->startOfYear()->format('Y-m-d');
        $fechaHasta = $request->fecha_hasta ?? Carbon::today()->format('Y-m-d');
        $datos      = $this->calcularRanking($request, $anioActivo, $fechaDesde, $fechaHasta);
        $config = Configuracion::obtener();
        return view('reportes.incidencias_ranking', compact('anioActivo','secciones','datos','fechaDesde','fechaHasta'));
    }

    public function incidenciasRankingPdf(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado','activo')->first();
        $fechaDesde = $request->fecha_desde ?? Carbon::now()->startOfYear()->format('Y-m-d');
        $fechaHasta = $request->fecha_hasta ?? Carbon::today()->format('Y-m-d');
        $datos      = $this->calcularRanking($request, $anioActivo, $fechaDesde, $fechaHasta);
        $config     = Configuracion::obtener();
        $pdf = Pdf::loadView('reportes.pdf.incidencias_ranking', compact('anioActivo','datos','fechaDesde','fechaHasta','config'))->setPaper('a4','portrait');
        return $pdf->stream('incidencias_ranking.pdf');
    }

    public function incidenciasRankingExcel(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado','activo')->first();
        $fechaDesde = $request->fecha_desde ?? Carbon::now()->startOfYear()->format('Y-m-d');
        $fechaHasta = $request->fecha_hasta ?? Carbon::today()->format('Y-m-d');
        $datos      = $this->calcularRanking($request, $anioActivo, $fechaDesde, $fechaHasta);
        return Excel::download(new \App\Exports\IncidenciasRankingExport(compact('datos','fechaDesde','fechaHasta')), 'incidencias_ranking.xlsx');
    }

    private function calcularRanking(Request $request, $anioActivo, string $desde, string $hasta)
{
    return Incidencia::where('anio_lectivo_id',$anioActivo?->id)
        ->whereDate('fecha_incidencia','>=',$desde)
        ->whereDate('fecha_incidencia','<=',$hasta)
        ->when($request->tipo, fn($q) => $q->where('tipo',$request->tipo))
        ->when($request->seccion_id, fn($q) => $q->where('seccion_id',$request->seccion_id))
        ->select(
            'alumno_id',
            DB::raw('count(*) as total'),
            DB::raw("SUM(CASE WHEN nivel_gravedad='grave' THEN 1 ELSE 0 END) as graves")
        )
        ->groupBy('alumno_id')
        ->orderByDesc('graves')
        ->orderByDesc('total')
        ->take(20)
        ->get()
        ->map(function($row) use ($anioActivo) {
            $alumno  = Alumno::find($row->alumno_id);
            $seccion = $alumno->matriculas()
                ->where('anio_lectivo_id',$anioActivo->id)
                ->where('estado','activo')
                ->first()?->seccion;

            return array_merge($row->toArray(), [
                'alumno'  => $alumno,
                'seccion' => $seccion,
            ]);
        });
}

    // ══════════════════════════════════════════════════════════════
    // R11 — ESTADÍSTICA GENERAL
    // ══════════════════════════════════════════════════════════════

    public function estadisticaGeneral()
        {
            $anioActivo    = AnioLectivo::where('estado','activo')->first();

            // Total de alumnos activos
            $totalAlumnos  = Matricula::where('anio_lectivo_id',$anioActivo?->id)
                                ->where('estado','activo')
                                ->count();

            // Distribución por género
            $porGenero     = Alumno::whereHas('matriculas', fn($q) =>
                                $q->where('anio_lectivo_id',$anioActivo?->id)
                                ->where('estado','activo'))
                                ->select('genero', DB::raw('count(*) as total'))
                                ->groupBy('genero')
                                ->pluck('total','genero');

            // Distribución por grado
            $porGrado = Matricula::join('secciones','matriculas.seccion_id','=','secciones.id')
                ->join('grados','secciones.grado_id','=','grados.id')
                ->where('matriculas.anio_lectivo_id',$anioActivo?->id)
                ->where('matriculas.estado','activo')
                ->select('grados.nombre','grados.nivel',DB::raw('count(*) as total'))
                ->groupBy('grados.id','grados.nombre','grados.nivel','grados.orden')
                ->orderBy('grados.nivel')
                ->orderBy('grados.orden')
                ->get();

            // Asistencias del año lectivo activo
            $totalReg = Asistencia::where('anio_lectivo_id',$anioActivo?->id)->count();
            $presentes = Asistencia::where('anio_lectivo_id',$anioActivo?->id)
                ->whereIn('estado',['presente','tardanza'])
                ->count();
            $pctAsistencia = $totalReg > 0 ? round(($presentes/$totalReg)*100,1) : 0;

            // Incidencias por tipo
            $incidenciasMes = Incidencia::where('anio_lectivo_id',$anioActivo?->id)
                ->select('tipo', DB::raw('count(*) as total'))
                ->groupBy('tipo')
                ->pluck('total','tipo');

            // Resumen para las tarjetas y gráfico principal
            $resumen = [
                'alumnos'     => $totalAlumnos,
                'asistencia'  => $pctAsistencia, // número, el % se agrega en la vista
                'incidencias' => $incidenciasMes->sum(),
            ];

            $config = Configuracion::obtener();

            return view('reportes.estadistica_general',
                compact('anioActivo','resumen','porGenero','porGrado','incidenciasMes','config'));
        }

    public function estadisticaGeneralPdf()
    {
        $data   = $this->datosEstGen();
        $config = Configuracion::obtener();
        $pdf    = Pdf::loadView('reportes.pdf.estadistica_general', array_merge($data,compact('config')))->setPaper('a4','portrait');
        return $pdf->stream('estadistica_general.pdf');
    }

    public function estadisticaGeneralExcel()
    {
        $data = $this->datosEstGen();
        return Excel::download(new \App\Exports\EstadisticaGeneralExport($data), 'estadistica_general.xlsx');
    }

    private function datosEstGen(): array
    {
        $anioActivo    = AnioLectivo::where('estado','activo')->first();
        $totalAlumnos  = Matricula::where('anio_lectivo_id',$anioActivo?->id)->where('estado','activo')->count();
        $porGenero     = Alumno::whereHas('matriculas',fn($q)=>$q->where('anio_lectivo_id',$anioActivo?->id)->where('estado','activo'))->select('genero',DB::raw('count(*) as total'))->groupBy('genero')->pluck('total','genero');
        $porGrado      = Matricula::where('anio_lectivo_id',$anioActivo?->id)->where('estado','activo')->join('secciones','matriculas.seccion_id','=','secciones.id')->join('grados','secciones.grado_id','=','grados.id')->select('grados.nombre','grados.nivel',DB::raw('count(*) as total'))->groupBy('grados.id','grados.nombre','grados.nivel','grados.orden')->orderBy('grados.nivel')->orderBy('grados.orden')->get();
        $mes           = Carbon::now()->month; $anioNum = Carbon::now()->year;
        $totalReg      = Asistencia::where('anio_lectivo_id',$anioActivo?->id)->whereYear('fecha',$anioNum)->whereMonth('fecha',$mes)->count();
        $presentesMes  = Asistencia::where('anio_lectivo_id',$anioActivo?->id)->whereYear('fecha',$anioNum)->whereMonth('fecha',$mes)->whereIn('estado',['presente','tardanza'])->count();
        $pctMes        = $totalReg > 0 ? round(($presentesMes/$totalReg)*100,1) : 0;
        $incidenciasMes= Incidencia::where('anio_lectivo_id',$anioActivo?->id)->whereYear('fecha_incidencia',$anioNum)->whereMonth('fecha_incidencia',$mes)->select('tipo',DB::raw('count(*) as total'))->groupBy('tipo')->pluck('total','tipo');
        return compact('anioActivo','totalAlumnos','porGenero','porGrado','pctMes','incidenciasMes','mes','anioNum');
    }

    // ══════════════════════════════════════════════════════════════
    // R12 — COMPARATIVO MENSUAL
    // ══════════════════════════════════════════════════════════════

    public function comparativoAsistencia(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado','activo')->first();
        $secciones  = Seccion::with('grado')->where('anio_lectivo_id',$anioActivo?->id)->get();
        $datos      = $this->calcularComparativo($request, $anioActivo);
        $config = Configuracion::obtener();
        return view('reportes.comparativo_asistencia', compact('anioActivo','secciones','datos'));
    }

    public function comparativoAsistenciaPdf(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado','activo')->first();
        $datos      = $this->calcularComparativo($request, $anioActivo);
        $config     = Configuracion::obtener();
        $pdf = Pdf::loadView('reportes.pdf.comparativo_asistencia', compact('anioActivo','datos','config'))->setPaper('a4','landscape');
        return $pdf->stream('comparativo_asistencia.pdf');
    }

    public function comparativoAsistenciaExcel(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado','activo')->first();
        $datos      = $this->calcularComparativo($request, $anioActivo);
        return Excel::download(new \App\Exports\ComparativoAsistenciaExport(compact('anioActivo','datos')), 'comparativo_asistencia.xlsx');
    }

    private function calcularComparativo(Request $request, $anioActivo)
    {
        if (!$anioActivo) return collect();
        return Asistencia::where('anio_lectivo_id',$anioActivo->id)
            ->when($request->seccion_id,fn($q)=>$q->where('seccion_id',$request->seccion_id))
            ->select(DB::raw('MONTH(fecha) as mes'),DB::raw('count(*) as total'),DB::raw("SUM(CASE WHEN estado IN ('presente','tardanza') THEN 1 ELSE 0 END) as presentes"))
            ->groupBy('mes')->orderBy('mes')->get()
            ->map(fn($row) => ['mes'=>Carbon::create()->month($row->mes)->isoFormat('MMMM'),'mes_n'=>$row->mes,'total'=>$row->total,'pct'=>$row->total>0?round(($row->presentes/$row->total)*100,1):0]);
    }

    // ══════════════════════════════════════════════════════════════
    // HELPERS
    // ══════════════════════════════════════════════════════════════

    private function diasHabilesMes(int $mes, int $anio): array
    {
        $dias = []; $d = Carbon::createFromDate($anio,$mes,1); $fin = $d->copy()->endOfMonth();
        while ($d->lte($fin)) { if (!$d->isSunday()) $dias[] = $d->format('Y-m-d'); $d->addDay(); }
        return $dias;
    }

    private function calcularResumen($datos): array
    {
        $p = $datos->where('estado','presente')->count();
        $t = $datos->where('estado','tardanza')->count();
        $f = $datos->where('estado','falta')->count();
        $j = $datos->where('estado','justificado')->count();
        $r = $p + $t + $f + $j;
        return ['presentes'=>$p,'tardanzas'=>$t,'faltas'=>$f,'justificados'=>$j,'registrados'=>$r,'total'=>$datos->count(),'pct'=>$r>0?round((($p+$t)/$r)*100,1):0];
    }
}