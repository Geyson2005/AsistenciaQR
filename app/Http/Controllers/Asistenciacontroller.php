<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\AnioLectivo;
use App\Models\Asistencia;
use App\Models\Configuracion;
use App\Models\Docente;
use App\Models\Justificacion;
use App\Models\Matricula;
use App\Models\QrAlumno;
use App\Models\Seccion;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class AsistenciaController extends Controller
{
    // ─────────────────────────────────────────────────────────────────
    // VISTA PRINCIPAL: Registrar Asistencia con escaneo QR
    // ─────────────────────────────────────────────────────────────────
    public function registrar(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado', 'activo')->first();
        $config     = Configuracion::obtener();

        // Secciones del año activo para el select
        $secciones = Seccion::with('grado')
            ->where('anio_lectivo_id', $anioActivo?->id)
            ->orderBy('grado_id')
            ->get();

        $seccionId   = $request->seccion_id;
        $fecha       = $request->fecha ?? Carbon::today()->format('Y-m-d');
        $seccion     = null;
        $alumnos     = collect();
        $asistencias = collect();

        if ($seccionId) {
            $seccion = Seccion::with('grado', 'anioLectivo')->find($seccionId);

            // Alumnos matriculados en esta sección
            $alumnos = Alumno::whereHas('matriculas', fn($q) => $q
                ->where('seccion_id', $seccionId)
                ->where('anio_lectivo_id', $anioActivo?->id)
                ->where('estado', 'activo')
            )->with('qr')->orderBy('apellidos')->get();

            // Asistencias ya registradas hoy en esta sección
            $asistencias = Asistencia::with('alumno')
                ->where('seccion_id', $seccionId)
                ->whereDate('fecha', $fecha)
                ->get()
                ->keyBy('alumno_id');
        }

        return view('asistencias.registrar', compact(
            'anioActivo', 'config', 'secciones',
            'seccionId', 'fecha', 'seccion',
            'alumnos', 'asistencias'
        ));
    }

    // ─────────────────────────────────────────────────────────────────
    // ESCANEO QR — Endpoint que procesa el QR escaneado con la cámara
    // ─────────────────────────────────────────────────────────────────
    public function scanQr(Request $request, string $qrCodigo)
    {
        $config     = Configuracion::obtener();
        $anioActivo = AnioLectivo::where('estado', 'activo')->first();

        if (!$anioActivo) {
            return response()->json([
                'status'  => 'error',
                'mensaje' => 'No hay año lectivo activo en el sistema.',
            ], 400);
        }

        // Buscar el QR en la base de datos
        $qrAlumno = QrAlumno::where('qr_codigo', $qrCodigo)->with('alumno')->first();

        if (!$qrAlumno || !$qrAlumno->alumno) {
            return response()->json([
                'status'  => 'error',
                'mensaje' => 'Código QR no válido o no registrado en el sistema.',
            ], 404);
        }

        $alumno = $qrAlumno->alumno;
        $fecha  = $request->fecha ?? Carbon::today()->format('Y-m-d');

        // 🔹 Resolver automáticamente la sección desde la matrícula activa
        $matricula = Matricula::where('alumno_id', $alumno->id)
            ->where('anio_lectivo_id', $anioActivo->id)
            ->where('estado', 'activo')
            ->first();

        if (!$matricula) {
            return response()->json([
                'status'  => 'error',
                'mensaje' => "El alumno {$alumno->apellidos}, {$alumno->nombres} no tiene matrícula activa.",
            ], 422);
        }

        $seccionId = $matricula->seccion_id;

        // Verificar si ya fue registrado hoy en esta sección
        $yaRegistrado = Asistencia::where('alumno_id', $alumno->id)
            ->where('seccion_id', $seccionId)
            ->whereDate('fecha', $fecha)
            ->first();

        if ($yaRegistrado) {
            return response()->json([
                'status'  => 'duplicado',
                'mensaje' => "Ya fue registrado hoy — {$alumno->apellidos}, {$alumno->nombres}",
                'alumno'  => $alumno->apellidos . ', ' . $alumno->nombres,
                'estado'  => $yaRegistrado->estado,
                'hora'    => Carbon::parse($yaRegistrado->hora_registro)->format('h:i A'),
            ]);
        }

        // Determinar estado: PRESENTE o TARDANZA
        $horaActual     = Carbon::now();
        $horaEntrada    = Carbon::createFromFormat('H:i:s', $config->hora_entrada);
        $limitePresente = $horaEntrada->copy()->addMinutes($config->minutos_tolerancia);

        $estado = $horaActual->lte($limitePresente) ? 'presente' : 'tardanza';

        // Obtener el docente autenticado
        $docente = Docente::where('user_id', Auth::id())->first();

        if (!$docente) {
            return response()->json([
                'status'  => 'error',
                'mensaje' => 'Tu usuario no tiene un perfil de docente asignado.',
            ], 403);
        }

        // Registrar la asistencia
        Asistencia::create([
            'alumno_id'       => $alumno->id,
            'seccion_id'      => $seccionId,
            'anio_lectivo_id' => $anioActivo->id,
            'docente_id'      => $docente->id,
            'fecha'           => $fecha,
            'hora_registro'   => $horaActual->format('H:i:s'),
            'estado'          => $estado,
            'tipo_registro'   => 'qr',
        ]);

        // Preparar datos del alumno para la respuesta
        $fotoUrl = $alumno->foto
            ? asset('storage/' . $alumno->foto)
            : null;

        $estadoTexto = $estado === 'presente' ? 'PRESENTE' : '🟠 TARDANZA';
        $emoji = $estado === 'presente' ? '✅' : '';

        return response()->json([
            'status'      => 'ok',
            'mensaje'     => "{$emoji} {$estadoTexto} — {$alumno->apellidos}, {$alumno->nombres}",
            'alumno'      => $alumno->apellidos . ', ' . $alumno->nombres,
            'alumno_id'   => $alumno->id,
            'codigo'      => $alumno->codigo_alumno,
            'foto_url'    => $fotoUrl,
            'estado'      => $estado,
            'hora'        => $horaActual->format('h:i A'),
            'seccion_id'  => $seccionId,
            'fecha'       => $fecha,
        ]);
    }

    // ─────────────────────────────────────────────────────────────────
    // GUARDAR ASISTENCIA MANUAL INDIVIDUAL (desde la lista de la sección)
    // ─────────────────────────────────────────────────────────────────
    public function guardar(Request $request)
{
    $request->validate([
        'alumno_id'   => 'required|exists:alumnos,id',
        'seccion_id'  => 'required|exists:secciones,id',
        'fecha'       => 'required|date',
        'estado'      => 'required|in:presente,tardanza,falta,justificado',
        'observacion' => 'nullable|string|max:255',
    ]);

    $anioActivo = AnioLectivo::where('estado', 'activo')->first();
    $docente    = Docente::where('user_id', Auth::id())->first();

    if (!$docente) {
        return response()->json([
            'status'  => 'error',
            'mensaje' => 'Tu usuario no tiene un perfil de docente asignado.',
        ], 403);
    }

    // Evitar duplicados
    $existe = Asistencia::where('alumno_id', $request->alumno_id)
        ->where('seccion_id', $request->seccion_id)
        ->whereDate('fecha', $request->fecha)
        ->exists();

    if ($existe) {
        return response()->json(['status' => 'duplicado'], 409);
    }

    $asistencia = Asistencia::create([
        'alumno_id'       => $request->alumno_id,
        'seccion_id'      => $request->seccion_id,
        'anio_lectivo_id' => $anioActivo->id,
        'docente_id'      => $docente->id,
        'fecha'           => $request->fecha,
        'hora_registro'   => Carbon::now()->format('H:i:s'),
        'estado'          => $request->estado,
        'observacion'     => $request->observacion,
        'tipo_registro'   => 'manual',
    ]);

    return response()->json([
        'status'        => 'ok',
        'asistencia_id' => $asistencia->id,
        'mensaje'       => "Asistencia registrada correctamente para el alumno ID {$request->alumno_id}"
    ]);
}

    // ─────────────────────────────────────────────────────────────────
    // MARCAR TODOS PRESENTES (botón de la vista registrar)
    // ─────────────────────────────────────────────────────────────────

    public function marcarTodosPresentes(Request $request)
    {
        $request->validate([
            'seccion_id' => 'required|exists:secciones,id',
            'fecha'      => 'required|date',
        ]);

        $anioActivo = AnioLectivo::where('estado', 'activo')->first();
        $docente    = Docente::where('user_id', Auth::id())->first();

        $alumnos = Alumno::whereHas('matriculas', fn($q) => $q
            ->where('seccion_id', $request->seccion_id)
            ->where('anio_lectivo_id', $anioActivo->id)
            ->where('estado', 'activo')
        )->get();

        $registrados = 0;
        foreach ($alumnos as $alumno) {
            $existe = Asistencia::where('alumno_id', $alumno->id)
                ->where('seccion_id', $request->seccion_id)
                ->whereDate('fecha', $request->fecha)
                ->exists();

            if (!$existe) {
                Asistencia::create([
                    'alumno_id'       => $alumno->id,
                    'seccion_id'      => $request->seccion_id,
                    'anio_lectivo_id' => $anioActivo->id,
                    'docente_id'      => $docente->id,
                    'fecha'           => $request->fecha,
                    'hora_registro'   => Carbon::now()->format('H:i:s'),
                    'estado'          => 'presente',
                    'tipo_registro'   => 'manual',
                    'observacion'     => 'Marcado masivo como presente',
                ]);
                $registrados++;
            }
        }

        return redirect()->route('asistencia.registrar', [
            'seccion_id' => $request->seccion_id,
            'fecha'      => $request->fecha,
        ])->with('success', "{$registrados} alumnos marcados como presentes.");
    }

    // ─────────────────────────────────────────────────────────────────
    // ASISTENCIA MANUAL
    // ─────────────────────────────────────────────────────────────────

    public function manual(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado', 'activo')->first();
        $secciones  = Seccion::with('grado')
            ->where('anio_lectivo_id', $anioActivo?->id)
            ->get();

        $seccionId = $request->seccion_id;
        $fecha     = $request->fecha ?? Carbon::today()->format('Y-m-d');
        $alumnos   = collect();

        if ($seccionId) {
            $alumnos = Alumno::whereHas('matriculas', fn($q) => $q
                ->where('seccion_id', $seccionId)
                ->where('anio_lectivo_id', $anioActivo->id)
                ->where('estado', 'activo')
            )->orderBy('apellidos')->get();
        }

        return view('asistencias.manual', compact(
            'anioActivo', 'secciones', 'seccionId', 'fecha', 'alumnos'
        ));
    }

    public function guardarManual(Request $request)
    {
        $request->validate([
            'alumno_id'   => 'required|exists:alumnos,id',
            'seccion_id'  => 'required|exists:secciones,id',
            'fecha'       => 'required|date',
            'estado'      => 'required|in:presente,tardanza,falta,justificado',
            'observacion' => 'nullable|string|max:255',
        ]);

        $anioActivo = AnioLectivo::where('estado', 'activo')->first();
        $docente    = Docente::where('user_id', Auth::id())->first();

        // Verificar duplicado
        $existe = Asistencia::where('alumno_id', $request->alumno_id)
            ->where('seccion_id', $request->seccion_id)
            ->whereDate('fecha', $request->fecha)
            ->first();

        if ($existe) {
            return back()->withInput()
                ->with('warning', 'Ya existe un registro de asistencia para este alumno en esa fecha. Edítalo desde "Ver Asistencias".');
        }

        Asistencia::create([
            'alumno_id'       => $request->alumno_id,
            'seccion_id'      => $request->seccion_id,
            'anio_lectivo_id' => $anioActivo->id,
            'docente_id'      => $docente->id,
            'fecha'           => $request->fecha,
            'hora_registro'   => Carbon::now()->format('H:i:s'),
            'estado'          => $request->estado,
            'observacion'     => $request->observacion,
            'tipo_registro'   => 'manual',
        ]);

        return redirect()->route('asistencia.manual', [
            'seccion_id' => $request->seccion_id,
            'fecha'      => $request->fecha,
        ])->with('success', 'Asistencia registrada manualmente.');
    }

    // ─────────────────────────────────────────────────────────────────
    // VER ASISTENCIAS — Listado con filtros
    // ─────────────────────────────────────────────────────────────────

    public function ver(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado', 'activo')->first();
        $secciones  = Seccion::with('grado')
            ->where('anio_lectivo_id', $anioActivo?->id)
            ->get();

        $query = Asistencia::with(['alumno', 'seccion.grado', 'docente', 'justificacion'])
            ->when($anioActivo, fn($q) => $q->where('anio_lectivo_id', $anioActivo->id));

        // Filtros
        if ($request->filled('seccion_id')) {
            $query->where('seccion_id', $request->seccion_id);
        }
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }
        if ($request->filled('fecha_desde')) {
            $query->whereDate('fecha', '>=', $request->fecha_desde);
        }
        if ($request->filled('fecha_hasta')) {
            $query->whereDate('fecha', '<=', $request->fecha_hasta);
        }
        if ($request->filled('alumno_id')) {
            $query->where('alumno_id', $request->alumno_id);
        }

        $asistencias = $query->orderByDesc('fecha')
            ->orderByDesc('hora_registro')
            ->get();

        // Para el filtro de alumnos
        $alumnos = Alumno::whereHas('matriculas', fn($q) => $q
            ->where('anio_lectivo_id', $anioActivo?->id)
            ->where('estado', 'activo')
        )->orderBy('apellidos')->get();

        return view('asistencias.ver', compact(
            'asistencias', 'secciones', 'alumnos', 'anioActivo'
        ));
    }

    // ─────────────────────────────────────────────────────────────────
    // EDITAR / ACTUALIZAR ESTADO DE ASISTENCIA
    // ─────────────────────────────────────────────────────────────────

    public function actualizar(Request $request, int $id)
    {
        $request->validate([
            'estado'      => 'required|in:presente,tardanza,falta,justificado',
            'observacion' => 'nullable|string|max:255',
        ]);

        $asistencia = Asistencia::findOrFail($id);
        $asistencia->update([
            'estado'      => $request->estado,
            'observacion' => $request->observacion,
        ]);

        return redirect()->route('asistencia.ver')
            ->with('success', 'Asistencia actualizada correctamente.');
    }

    // ─────────────────────────────────────────────────────────────────
    // JUSTIFICAR FALTA
    // ─────────────────────────────────────────────────────────────────

    public function justificar(Request $request, int $id)
    {
        $request->validate([
            'motivo'            => 'required|string|max:500',
            'documento'         => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'fecha_justificacion'=> 'required|date',
        ]);

        $asistencia = Asistencia::findOrFail($id);

        $docPath = null;
        if ($request->hasFile('documento')) {
            $docPath = $request->file('documento')->store('justificaciones', 'public');
        }

        Justificacion::updateOrCreate(
            ['asistencia_id' => $asistencia->id],
            [
                'motivo'              => $request->motivo,
                'documento_path'      => $docPath,
                'registrado_por'      => Auth::id(),
                'fecha_justificacion' => $request->fecha_justificacion,
            ]
        );

        // Cambiar estado a justificado
        $asistencia->update(['estado' => 'justificado']);

        return redirect()->route('asistencia.ver')
            ->with('success', 'Falta justificada correctamente.');
    }

    // ─────────────────────────────────────────────────────────────────
    // RESUMEN MENSUAL POR SECCIÓN (grilla)
    // ─────────────────────────────────────────────────────────────────

    public function resumenMensual(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado', 'activo')->first();
        $secciones  = Seccion::with('grado')
            ->where('anio_lectivo_id', $anioActivo?->id)
            ->get();

        $seccionId = $request->seccion_id;
        $mes       = $request->mes   ?? Carbon::now()->month;
        $anio      = $request->anio  ?? Carbon::now()->year;

        $grilla    = [];
        $alumnos   = collect();
        $diasMes   = [];
        $seccion   = null;

        if ($seccionId) {
            $seccion = Seccion::with('grado', 'anioLectivo')->find($seccionId);

            $alumnos = Alumno::whereHas('matriculas', fn($q) => $q
                ->where('seccion_id', $seccionId)
                ->where('anio_lectivo_id', $anioActivo->id)
                ->where('estado', 'activo')
            )->orderBy('apellidos')->get();

            // Días del mes (solo lunes a sábado)
            $inicio = Carbon::createFromDate($anio, $mes, 1);
            $fin    = $inicio->copy()->endOfMonth();
            $dia    = $inicio->copy();
            while ($dia->lte($fin)) {
                if ($dia->dayOfWeek !== Carbon::SUNDAY) {
                    $diasMes[] = $dia->format('Y-m-d');
                }
                $dia->addDay();
            }

            // Asistencias del mes para la sección
            $asistencias = Asistencia::where('seccion_id', $seccionId)
                ->whereYear('fecha', $anio)
                ->whereMonth('fecha', $mes)
                ->get()
                ->groupBy('alumno_id');

            foreach ($alumnos as $alumno) {
                $fila = ['alumno' => $alumno, 'dias' => []];
                foreach ($diasMes as $dia) {
                    $reg = $asistencias[$alumno->id]?->firstWhere('fecha', $dia);
                    $fila['dias'][$dia] = $reg?->estado ?? null;
                }
                $grilla[] = $fila;
            }
        }

        return view('asistencias.resumen_mensual', compact(
            'anioActivo', 'secciones', 'seccionId',
            'mes', 'anio', 'grilla', 'diasMes', 'seccion'
        ));
    }
    
    public function cerrarAsistencia(Request $request)
{
    $anioActivo = AnioLectivo::where('estado','activo')->first();
    $fecha      = $request->fecha ?? Carbon::today()->format('Y-m-d');
    $seccionId  = $request->seccion_id;

    $docente    = Docente::where('user_id', Auth::id())->first();
    if (!$docente) {
        return back()->with('error','Tu usuario no tiene un perfil de docente asignado.');
    }

    $alumnos = Alumno::whereHas('matriculas', fn($q) =>
        $q->where('seccion_id',$seccionId)
          ->where('anio_lectivo_id',$anioActivo?->id)
          ->where('estado','activo')
    )->get();

    foreach ($alumnos as $alumno) {
        $existe = Asistencia::where('alumno_id',$alumno->id)
            ->where('seccion_id',$seccionId)
            ->whereDate('fecha',$fecha)
            ->exists();

        if (!$existe) {
            Asistencia::create([
                'alumno_id'       => $alumno->id,
                'seccion_id'      => $seccionId,
                'anio_lectivo_id' => $anioActivo->id,
                'docente_id'      => $docente->id,
                'fecha'           => $fecha,
                'hora_registro'   => Carbon::now()->format('H:i:s'),
                'estado'          => 'falta',
                'tipo_registro'   => 'manual',
            ]);
        }
    }

    return back()->with('success','Se cerró la asistencia y se asignaron faltas automáticamente.');
}
}