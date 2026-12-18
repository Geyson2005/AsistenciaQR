<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\AnioLectivo;
use App\Models\Comunicado;
use App\Models\Grado;
use App\Models\Seccion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComunicadoController extends Controller
{
    public function index(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado', 'activo')->first();

        $query = Comunicado::with(['seccion.grado', 'grado', 'alumno', 'autor'])
            ->when($anioActivo, fn($q) => $q->where('anio_lectivo_id', $anioActivo->id));

        if ($request->filled('dirigido_a')) $query->where('dirigido_a', $request->dirigido_a);
        if ($request->filled('activo'))     $query->where('activo', $request->activo);
        if ($request->filled('fecha_desde'))$query->whereDate('fecha_publicacion', '>=', $request->fecha_desde);
        if ($request->filled('fecha_hasta'))$query->whereDate('fecha_publicacion', '<=', $request->fecha_hasta);

        $comunicados = $query->orderByDesc('fecha_publicacion')->orderByDesc('id')->get();

        return view('comunicados.index', compact('comunicados', 'anioActivo'));
    }

    public function create()
    {
        $anioActivo = AnioLectivo::where('estado', 'activo')->first();
        $secciones  = Seccion::with('grado')
            ->where('anio_lectivo_id', $anioActivo?->id)
            ->get();
        $grados  = Grado::orderBy('nivel')->orderBy('orden')->get();
        $alumnos = Alumno::whereHas('matriculas', fn($q) => $q
            ->where('anio_lectivo_id', $anioActivo?->id)
            ->where('estado', 'activo')
        )->orderBy('apellidos')->get();

        return view('comunicados.create', compact(
            'anioActivo', 'secciones', 'grados', 'alumnos'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'titulo'            => 'required|string|max:200',
            'contenido'         => 'required|string',
            'dirigido_a'        => 'required|in:todos,seccion,grado,alumno_especifico',
            'seccion_id'        => 'required_if:dirigido_a,seccion|nullable|exists:secciones,id',
            'grado_id'          => 'required_if:dirigido_a,grado|nullable|exists:grados,id',
            'alumno_id'         => 'required_if:dirigido_a,alumno_especifico|nullable|exists:alumnos,id',
            'fecha_publicacion' => 'required|date',
            'activo'            => 'boolean',
        ], [
            'titulo.required'            => 'El título es obligatorio.',
            'contenido.required'         => 'El contenido es obligatorio.',
            'dirigido_a.required'        => 'Debes indicar a quién va dirigido.',
            'seccion_id.required_if'     => 'Debes seleccionar una sección.',
            'grado_id.required_if'       => 'Debes seleccionar un grado.',
            'alumno_id.required_if'      => 'Debes seleccionar un alumno.',
            'fecha_publicacion.required' => 'La fecha de publicación es obligatoria.',
        ]);

        $anioActivo = AnioLectivo::where('estado', 'activo')->first();

        Comunicado::create([
            'titulo'            => $request->titulo,
            'contenido'         => $request->contenido,
            'dirigido_a'        => $request->dirigido_a,
            'seccion_id'        => $request->dirigido_a === 'seccion' ? $request->seccion_id : null,
            'grado_id'          => $request->dirigido_a === 'grado'   ? $request->grado_id   : null,
            'alumno_id'         => $request->dirigido_a === 'alumno_especifico' ? $request->alumno_id : null,
            'anio_lectivo_id'   => $anioActivo->id,
            'user_id'           => Auth::id(),
            'fecha_publicacion' => $request->fecha_publicacion,
            'activo'            => $request->boolean('activo', true),
        ]);

        return redirect()->route('comunicados.index')
            ->with('success', 'Comunicado publicado correctamente.');
    }

    public function show(Comunicado $comunicado)
    {
        $comunicado->load(['seccion.grado', 'grado', 'alumno', 'autor']);
        return view('comunicados.show', compact('comunicado'));
    }

    public function edit(Comunicado $comunicado)
    {
        $anioActivo = AnioLectivo::where('estado', 'activo')->first();
        $secciones  = Seccion::with('grado')
            ->where('anio_lectivo_id', $anioActivo?->id)->get();
        $grados  = Grado::orderBy('nivel')->orderBy('orden')->get();
        $alumnos = Alumno::whereHas('matriculas', fn($q) => $q
            ->where('anio_lectivo_id', $anioActivo?->id)
            ->where('estado', 'activo')
        )->orderBy('apellidos')->get();

        return view('comunicados.edit', compact(
            'comunicado', 'anioActivo', 'secciones', 'grados', 'alumnos'
        ));
    }

    public function update(Request $request, Comunicado $comunicado)
    {
        $request->validate([
            'titulo'            => 'required|string|max:200',
            'contenido'         => 'required|string',
            'dirigido_a'        => 'required|in:todos,seccion,grado,alumno_especifico',
            'seccion_id'        => 'required_if:dirigido_a,seccion|nullable|exists:secciones,id',
            'grado_id'          => 'required_if:dirigido_a,grado|nullable|exists:grados,id',
            'alumno_id'         => 'required_if:dirigido_a,alumno_especifico|nullable|exists:alumnos,id',
            'fecha_publicacion' => 'required|date',
            'activo'            => 'boolean',
        ]);

        $comunicado->update([
            'titulo'            => $request->titulo,
            'contenido'         => $request->contenido,
            'dirigido_a'        => $request->dirigido_a,
            'seccion_id'        => $request->dirigido_a === 'seccion' ? $request->seccion_id : null,
            'grado_id'          => $request->dirigido_a === 'grado'   ? $request->grado_id   : null,
            'alumno_id'         => $request->dirigido_a === 'alumno_especifico' ? $request->alumno_id : null,
            'fecha_publicacion' => $request->fecha_publicacion,
            'activo'            => $request->boolean('activo', true),
        ]);

        return redirect()->route('comunicados.index')
            ->with('success', 'Comunicado actualizado correctamente.');
    }

    public function destroy(Comunicado $comunicado)
    {
        $comunicado->delete();
        return redirect()->route('comunicados.index')
            ->with('success', 'Comunicado eliminado correctamente.');
    }

    /**
     * Toggle activo/inactivo del comunicado.
     */
    public function toggleActivo(Comunicado $comunicado)
    {
        $comunicado->update(['activo' => !$comunicado->activo]);
        $estado = $comunicado->activo ? 'activado' : 'desactivado';
        return redirect()->back()->with('success', "Comunicado $estado correctamente.");
    }
}