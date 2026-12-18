<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\AnioLectivo;
use App\Models\Comunicado;
use App\Models\Docente;
use App\Models\Incidencia;
use App\Models\Matricula;
use App\Models\QrAlumno;
use App\Models\Seccion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IncidenciaController extends Controller
{
    // ─────────────────────────────────────────────────────────────────
    // LISTADO DE INCIDENCIAS
    // ─────────────────────────────────────────────────────────────────

    public function index(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado', 'activo')->first();
        $secciones  = Seccion::with('grado')
            ->where('anio_lectivo_id', $anioActivo?->id)
            ->get();
        $alumnos = Alumno::whereHas('matriculas', fn($q) => $q
            ->where('anio_lectivo_id', $anioActivo?->id)
            ->where('estado', 'activo')
        )->orderBy('apellidos')->get();

        $query = Incidencia::with(['alumno', 'docente', 'seccion.grado'])
            ->when($anioActivo, fn($q) => $q->where('anio_lectivo_id', $anioActivo->id));

        // Filtros
        if ($request->filled('alumno_id'))      $query->where('alumno_id', $request->alumno_id);
        if ($request->filled('tipo'))           $query->where('tipo', $request->tipo);
        if ($request->filled('nivel_gravedad')) $query->where('nivel_gravedad', $request->nivel_gravedad);
        if ($request->filled('seccion_id'))     $query->where('seccion_id', $request->seccion_id);
        if ($request->filled('visible_padre'))  $query->where('es_visible_padre', $request->visible_padre);
        if ($request->filled('fecha_desde'))    $query->whereDate('fecha_incidencia', '>=', $request->fecha_desde);
        if ($request->filled('fecha_hasta'))    $query->whereDate('fecha_incidencia', '<=', $request->fecha_hasta);

        $incidencias = $query->orderByDesc('fecha_incidencia')->orderByDesc('id')->get();

        return view('incidencias.index', compact(
            'incidencias', 'secciones', 'alumnos', 'anioActivo'
        ));
    }

    // ─────────────────────────────────────────────────────────────────
    // FORMULARIO CREAR
    // ─────────────────────────────────────────────────────────────────

    public function create(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado', 'activo')->first();
        $alumnos    = Alumno::whereHas('matriculas', fn($q) => $q
            ->where('anio_lectivo_id', $anioActivo?->id)
            ->where('estado', 'activo')
        )->with('qr')->orderBy('apellidos')->get();

        $secciones = Seccion::with('grado')
            ->where('anio_lectivo_id', $anioActivo?->id)
            ->get();

        // Alumno preseleccionado (desde perfil del alumno)
        $alumnoPreseleccionado = $request->alumno_id
            ? Alumno::find($request->alumno_id)
            : null;

        return view('incidencias.create', compact(
            'anioActivo', 'alumnos', 'secciones', 'alumnoPreseleccionado'
        ));
    }

    // ─────────────────────────────────────────────────────────────────
    // GUARDAR INCIDENCIA
    // ─────────────────────────────────────────────────────────────────

    public function store(Request $request)
    {
        $request->validate([
            'alumno_id'       => 'required|exists:alumnos,id',
            'tipo'            => 'required|in:comportamiento,academico,disciplina,logro,otro',
            'titulo'          => 'required|string|max:200',
            'descripcion'     => 'required|string',
            'nivel_gravedad'  => 'required|in:leve,moderado,grave,logro',
            'fecha_incidencia'=> 'required|date',
            'hora_incidencia' => 'nullable',
            'seccion_id'      => 'nullable|exists:secciones,id',
            'es_visible_padre'=> 'boolean',
        ], [
            'alumno_id.required'       => 'Debes seleccionar un alumno.',
            'tipo.required'            => 'El tipo de incidencia es obligatorio.',
            'titulo.required'          => 'El título es obligatorio.',
            'descripcion.required'     => 'La descripción es obligatoria.',
            'nivel_gravedad.required'  => 'El nivel de gravedad es obligatorio.',
            'fecha_incidencia.required'=> 'La fecha es obligatoria.',
        ]);

        $anioActivo = AnioLectivo::where('estado', 'activo')->first();
        $docente    = Docente::where('user_id', Auth::id())->first();

        // Si no hay docente asignado al usuario, usar el primero disponible (para admin)
        if (!$docente) {
            $docente = Docente::first();
        }

        // Si no se seleccionó sección, buscar la matrícula actual del alumno
        $seccionId = $request->seccion_id;
        if (!$seccionId && $anioActivo) {
            $matricula = Matricula::where('alumno_id', $request->alumno_id)
                ->where('anio_lectivo_id', $anioActivo->id)
                ->where('estado', 'activo')
                ->first();
            $seccionId = $matricula?->seccion_id;
        }

        Incidencia::create([
            'alumno_id'        => $request->alumno_id,
            'docente_id'       => $docente->id,
            'seccion_id'       => $seccionId,
            'anio_lectivo_id'  => $anioActivo->id,
            'tipo'             => $request->tipo,
            'titulo'           => $request->titulo,
            'descripcion'      => $request->descripcion,
            'nivel_gravedad'   => $request->nivel_gravedad,
            'fecha_incidencia' => $request->fecha_incidencia,
            'hora_incidencia'  => $request->hora_incidencia ?: null,
            'es_visible_padre' => $request->boolean('es_visible_padre', true),
        ]);

        return redirect()->route('incidencias.index')
            ->with('success', 'Incidencia registrada correctamente.');
    }

    // ─────────────────────────────────────────────────────────────────
    // VER DETALLE
    // ─────────────────────────────────────────────────────────────────

    public function show(Incidencia $incidencia)
    {
        $incidencia->load(['alumno', 'docente', 'seccion.grado', 'anioLectivo']);
        return view('incidencias.show', compact('incidencia'));
    }

    // ─────────────────────────────────────────────────────────────────
    // FORMULARIO EDITAR
    // ─────────────────────────────────────────────────────────────────

    public function edit(Incidencia $incidencia)
    {
        $anioActivo = AnioLectivo::where('estado', 'activo')->first();
        $alumnos    = Alumno::whereHas('matriculas', fn($q) => $q
            ->where('anio_lectivo_id', $anioActivo?->id)
            ->where('estado', 'activo')
        )->orderBy('apellidos')->get();
        $secciones  = Seccion::with('grado')
            ->where('anio_lectivo_id', $anioActivo?->id)
            ->get();

        return view('incidencias.edit', compact('incidencia', 'alumnos', 'secciones'));
    }

    // ─────────────────────────────────────────────────────────────────
    // ACTUALIZAR
    // ─────────────────────────────────────────────────────────────────

    public function update(Request $request, Incidencia $incidencia)
    {
        $request->validate([
            'alumno_id'       => 'required|exists:alumnos,id',
            'tipo'            => 'required|in:comportamiento,academico,disciplina,logro,otro',
            'titulo'          => 'required|string|max:200',
            'descripcion'     => 'required|string',
            'nivel_gravedad'  => 'required|in:leve,moderado,grave,logro',
            'fecha_incidencia'=> 'required|date',
            'hora_incidencia' => 'nullable',
            'seccion_id'      => 'nullable|exists:secciones,id',
            'es_visible_padre'=> 'boolean',
        ]);

        $incidencia->update([
            'alumno_id'        => $request->alumno_id,
            'seccion_id'       => $request->seccion_id,
            'tipo'             => $request->tipo,
            'titulo'           => $request->titulo,
            'descripcion'      => $request->descripcion,
            'nivel_gravedad'   => $request->nivel_gravedad,
            'fecha_incidencia' => $request->fecha_incidencia,
            'hora_incidencia'  => $request->hora_incidencia ?: null,
            'es_visible_padre' => $request->boolean('es_visible_padre', true),
        ]);

        return redirect()->route('incidencias.index')
            ->with('success', 'Incidencia actualizada correctamente.');
    }

    // ─────────────────────────────────────────────────────────────────
    // ELIMINAR
    // ─────────────────────────────────────────────────────────────────

    public function destroy(Incidencia $incidencia)
    {
        $incidencia->delete();
        return redirect()->route('incidencias.index')
            ->with('success', 'Incidencia eliminada correctamente.');
    }

    // ─────────────────────────────────────────────────────────────────
    // CAMBIAR VISIBILIDAD PARA EL PADRE (toggle)
    // ─────────────────────────────────────────────────────────────────

    public function toggleVisibilidad(Incidencia $incidencia)
    {
        $incidencia->update([
            'es_visible_padre' => !$incidencia->es_visible_padre,
        ]);

        $msg = $incidencia->es_visible_padre
            ? 'Incidencia ahora visible para el padre.'
            : 'Incidencia ocultada al padre.';

        return redirect()->back()->with('success', $msg);
    }

    // ─────────────────────────────────────────────────────────────────
    // ESCANEAR QR PARA SELECCIONAR ALUMNO (AJAX)
    // ─────────────────────────────────────────────────────────────────

    public function buscarPorQr(Request $request)
    {
        $token = $request->token;

        // Buscar por token de asistencia
        $qr = QrAlumno::where('qr_codigo', $token)
            ->orWhere('qr_incidencias_codigo', $token)
            ->with('alumno')
            ->first();

        if (!$qr || !$qr->alumno) {
            return response()->json(['status' => 'error', 'mensaje' => 'QR no encontrado.'], 404);
        }

        $alumno = $qr->alumno;

        return response()->json([
            'status'     => 'ok',
            'alumno_id'  => $alumno->id,
            'nombre'     => $alumno->apellidos . ', ' . $alumno->nombres,
            'codigo'     => $alumno->codigo_alumno,
            'foto_url'   => $alumno->foto ? asset('storage/' . $alumno->foto) : null,
        ]);
    }

    // ─────────────────────────────────────────────────────────────────
    // VISTA PÚBLICA PARA PADRES (sin login)
    // Accesible desde el QR de incidencias del alumno
    // ─────────────────────────────────────────────────────────────────

    public function vistaPublicaPadre(string $token)
    {
        // Buscar QR por token de incidencias
        $qr = QrAlumno::where('qr_incidencias_codigo', $token)
            ->with('alumno')
            ->first();

        // Si no existe el token → página de error amigable
        if (!$qr || !$qr->alumno) {
            return view('incidencias.padre_error');
        }

        $alumno     = $qr->alumno;
        $anioActivo = AnioLectivo::where('estado', 'activo')->first();
        $config     = \App\Models\Configuracion::obtener();

        // Matrícula actual del alumno
        $matriculaActual = Matricula::with('seccion.grado', 'anioLectivo')
            ->where('alumno_id', $alumno->id)
            ->where('anio_lectivo_id', $anioActivo?->id)
            ->where('estado', 'activo')
            ->first();

        // Incidencias VISIBLES para el padre, paginadas
        $incidencias = Incidencia::with('docente')
            ->where('alumno_id', $alumno->id)
            ->where('es_visible_padre', true)
            ->when($anioActivo, fn($q) => $q->where('anio_lectivo_id', $anioActivo->id))
            ->orderByDesc('fecha_incidencia')
            ->paginate(10);

        // Resumen del año
        $resumen = [
            'total'    => Incidencia::where('alumno_id', $alumno->id)
                ->where('es_visible_padre', true)
                ->when($anioActivo, fn($q) => $q->where('anio_lectivo_id', $anioActivo->id))
                ->count(),
            'logros'   => Incidencia::where('alumno_id', $alumno->id)
                ->where('nivel_gravedad', 'logro')
                ->where('es_visible_padre', true)
                ->when($anioActivo, fn($q) => $q->where('anio_lectivo_id', $anioActivo->id))
                ->count(),
            'graves'   => Incidencia::where('alumno_id', $alumno->id)
                ->where('nivel_gravedad', 'grave')
                ->where('es_visible_padre', true)
                ->when($anioActivo, fn($q) => $q->where('anio_lectivo_id', $anioActivo->id))
                ->count(),
        ];

        // Comunicados aplicables al alumno
        $comunicados = Comunicado::where('activo', true)
            ->where(fn($q) => $q
                ->where('dirigido_a', 'todos')
                ->orWhere(fn($q2) => $q2
                    ->where('dirigido_a', 'seccion')
                    ->where('seccion_id', $matriculaActual?->seccion_id)
                )
                ->orWhere(fn($q2) => $q2
                    ->where('dirigido_a', 'grado')
                    ->where('grado_id', $matriculaActual?->seccion?->grado_id)
                )
                ->orWhere(fn($q2) => $q2
                    ->where('dirigido_a', 'alumno_especifico')
                    ->where('alumno_id', $alumno->id)
                )
            )
            ->when($anioActivo, fn($q) => $q->where('anio_lectivo_id', $anioActivo->id))
            ->orderByDesc('fecha_publicacion')
            ->take(5)
            ->get();

        return view('incidencias.padre', compact(
            'alumno', 'matriculaActual', 'incidencias',
            'resumen', 'config', 'anioActivo', 'comunicados'
        ));
    }
}