<?php

namespace App\Http\Controllers;

use App\Models\AnioLectivo;
use App\Models\Docente;
use App\Models\Grado;
use App\Models\Matricula;
use App\Models\Seccion;
use Illuminate\Http\Request;

class SeccionController extends Controller
{


    public function index(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado', 'activo')->first();
        $anios      = AnioLectivo::orderByDesc('id')->get();
        $grados     = Grado::orderBy('nivel')->orderBy('orden')->get();

        // Filtros
        $anioId  = $request->anio_id  ?? $anioActivo?->id;
        $gradoId = $request->grado_id ?? null;
        $turno   = $request->turno    ?? null;

        $query = Seccion::with(['grado', 'docente', 'anioLectivo'])
            ->withCount(['matriculas' => fn($q) => $q->where('estado', 'activo')]);

        if ($anioId)  $query->where('anio_lectivo_id', $anioId);
        if ($gradoId) $query->where('grado_id', $gradoId);
        if ($turno)   $query->where('turno', $turno);

        $secciones = $query->get();

        return view('secciones.index', compact(
            'secciones', 'anios', 'grados', 'anioId', 'gradoId', 'turno'
        ));
    }

    public function create()
    {
        $anioActivo = AnioLectivo::where('estado', 'activo')->first();
        $anios      = AnioLectivo::orderByDesc('id')->get();
        $grados     = Grado::orderBy('nivel')->orderBy('orden')->get();
        $docentes   = Docente::where('status', 'active')
            ->orderBy('apellidos')->get();

        return view('secciones.create', compact('anios', 'grados', 'docentes', 'anioActivo'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'anio_lectivo_id' => 'required|exists:anios_lectivos,id',
            'grado_id'        => 'required|exists:grados,id',
            'nombre'          => 'required|string|max:10',
            'turno'           => 'required|in:mañana,tarde,noche',
            'docente_id'      => 'nullable|exists:docentes,id',
        ], [
            'anio_lectivo_id.required' => 'El año lectivo es obligatorio.',
            'grado_id.required'        => 'El grado es obligatorio.',
            'nombre.required'          => 'El nombre de la sección es obligatorio.',
            'turno.required'           => 'El turno es obligatorio.',
        ]);

        // Verificar unicidad: anio + grado + nombre
        $existe = Seccion::where('anio_lectivo_id', $request->anio_lectivo_id)
            ->where('grado_id', $request->grado_id)
            ->where('nombre', strtoupper($request->nombre))
            ->exists();

        if ($existe) {
            return back()->withInput()
                ->withErrors(['nombre' => 'Ya existe esa sección para ese grado y año lectivo.']);
        }

        Seccion::create([
            'anio_lectivo_id' => $request->anio_lectivo_id,
            'grado_id'        => $request->grado_id,
            'nombre'          => strtoupper($request->nombre),
            'turno'           => $request->turno,
            'docente_id'      => $request->docente_id,
        ]);

        return redirect()->route('secciones.index')
            ->with('success', 'Sección creada correctamente.');
    }

    public function edit(Seccion $seccion)
    {
        $anios    = AnioLectivo::orderByDesc('id')->get();
        $grados   = Grado::orderBy('nivel')->orderBy('orden')->get();
        $docentes = Docente::where('status', 'active')->orderBy('apellidos')->get();

        return view('secciones.edit', compact('seccion', 'anios', 'grados', 'docentes'));
    }

    public function update(Request $request, Seccion $seccion)
    {
        $request->validate([
            'anio_lectivo_id' => 'required|exists:anios_lectivos,id',
            'grado_id'        => 'required|exists:grados,id',
            'nombre'          => 'required|string|max:10',
            'turno'           => 'required|in:mañana,tarde,noche',
            'docente_id'      => 'nullable|exists:docentes,id',
        ]);

        // Verificar unicidad excluyendo la sección actual
        $existe = Seccion::where('anio_lectivo_id', $request->anio_lectivo_id)
            ->where('grado_id', $request->grado_id)
            ->where('nombre', strtoupper($request->nombre))
            ->where('id', '!=', $seccion->id)
            ->exists();

        if ($existe) {
            return back()->withInput()
                ->withErrors(['nombre' => 'Ya existe esa sección para ese grado y año lectivo.']);
        }

        $seccion->update([
            'anio_lectivo_id' => $request->anio_lectivo_id,
            'grado_id'        => $request->grado_id,
            'nombre'          => strtoupper($request->nombre),
            'turno'           => $request->turno,
            'docente_id'      => $request->docente_id,
        ]);

        return redirect()->route('secciones.index')
            ->with('success', 'Sección actualizada correctamente.');
    }

        public function destroy(Seccion $seccion)
{
    // Validación: no se puede eliminar si tiene matrículas activas
    if ($seccion->matriculas()->exists()) {
        return redirect()->route('secciones.index')
            ->with('error', 'No se puede eliminar: la sección tiene alumnos matriculados.');
    }

    try {
        // Eliminar relaciones dependientes manualmente
        $seccion->asistencias()->delete();
        $seccion->horarios()->delete();
        $seccion->incidencias()->delete();

        // Finalmente eliminar la sección
        $seccion->delete();

        return redirect()->route('secciones.index')
            ->with('success', 'Sección eliminada correctamente.');
    } catch (\Exception $e) {
        return redirect()->route('secciones.index')
            ->with('error', 'Error al eliminar la sección: ' . $e->getMessage());
    }
}

    /**
     * Lista de alumnos matriculados en la sección.
     */
    public function alumnos(Seccion $seccion)
    {
        $matriculas = Matricula::with('alumno')
            ->where('seccion_id', $seccion->id)
            ->where('estado', 'activo')
            ->orderBy('created_at')
            ->get();

        return view('secciones.alumnos', compact('seccion', 'matriculas'));
    }
}