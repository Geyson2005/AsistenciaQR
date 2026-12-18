<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\AnioLectivo;
use App\Models\Matricula;
use App\Models\Seccion;
use Illuminate\Http\Request;

class MatriculaController extends Controller
{
    public function index(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado', 'activo')->first();
        $anios      = AnioLectivo::orderByDesc('id')->get();

        $anioId = $request->anio_id ?? $anioActivo?->id;

        $matriculas = Matricula::with(['alumno', 'seccion.grado', 'anioLectivo'])
            ->when($anioId, fn($q) => $q->where('anio_lectivo_id', $anioId))
            ->when($request->estado,     fn($q) => $q->where('estado', $request->estado))
            ->when($request->seccion_id, fn($q) => $q->where('seccion_id', $request->seccion_id))
            ->orderBy('created_at', 'desc')
            ->get();

        $secciones = Seccion::with('grado')
            ->when($anioId, fn($q) => $q->where('anio_lectivo_id', $anioId))
            ->get();

        return view('matriculas.index', compact(
            'matriculas','anios','secciones','anioId'
        ));
    }

    public function create(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado', 'activo')->first();
        $anios      = AnioLectivo::orderByDesc('id')->get();
        $alumnos    = Alumno::where('status','active')->orderBy('apellidos')->get();
        $secciones  = Seccion::with('grado')
            ->where('anio_lectivo_id', $anioActivo?->id)
            ->get();

        $alumnoPreseleccionado = $request->alumno_id
            ? Alumno::find($request->alumno_id)
            : null;
        $seccionPreseleccionada = $request->seccion_id;

        return view('matriculas.create', compact(
            'anios','alumnos','secciones','anioActivo',
            'alumnoPreseleccionado','seccionPreseleccionada'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'alumno_id'      => 'required|exists:alumnos,id',
            'seccion_id'     => 'required|exists:secciones,id',
            'anio_lectivo_id'=> 'required|exists:anios_lectivos,id',
            'fecha_matricula'=> 'required|date',
            'estado'         => 'required|in:activo,retirado,trasladado',
        ], [
            'alumno_id.required'       => 'Debes seleccionar un alumno.',
            'seccion_id.required'      => 'Debes seleccionar una sección.',
            'anio_lectivo_id.required' => 'Debes seleccionar un año lectivo.',
            'fecha_matricula.required' => 'La fecha de matrícula es obligatoria.',
        ]);

        // Verificar que no esté ya matriculado en ese año
        $yaMatriculado = Matricula::where('alumno_id', $request->alumno_id)
            ->where('anio_lectivo_id', $request->anio_lectivo_id)
            ->exists();

        if ($yaMatriculado) {
            return back()->withInput()
                ->withErrors(['alumno_id' => 'Este alumno ya está matriculado en el año lectivo seleccionado.']);
        }

        Matricula::create($request->only(
            'alumno_id','seccion_id','anio_lectivo_id','fecha_matricula','estado'
        ));

        return redirect()->route('alumnos.show', $request->alumno_id)
            ->with('success', 'Matrícula registrada correctamente.');
    }

    public function edit(Matricula $matricula)
    {
        $anios     = AnioLectivo::orderByDesc('id')->get();
        $alumnos   = Alumno::where('status','active')->orderBy('apellidos')->get();
        $secciones = Seccion::with('grado')
            ->where('anio_lectivo_id', $matricula->anio_lectivo_id)
            ->get();

        return view('matriculas.edit', compact('matricula','anios','alumnos','secciones'));
    }

    public function update(Request $request, Matricula $matricula)
    {
        $request->validate([
            'seccion_id'     => 'required|exists:secciones,id',
            'fecha_matricula'=> 'required|date',
            'estado'         => 'required|in:activo,retirado,trasladado',
        ]);

        $matricula->update($request->only('seccion_id','fecha_matricula','estado'));

        return redirect()->route('alumnos.show', $matricula->alumno_id)
            ->with('success', 'Matrícula actualizada correctamente.');
    }

    public function destroy(Matricula $matricula)
    {
        $alumnoId = $matricula->alumno_id;
        $matricula->delete();

        return redirect()->route('alumnos.show', $alumnoId)
            ->with('success', 'Matrícula eliminada correctamente.');
    }
}