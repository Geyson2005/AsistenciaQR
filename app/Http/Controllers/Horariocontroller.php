<?php

namespace App\Http\Controllers;

use App\Models\AnioLectivo;
use App\Models\Docente;
use App\Models\Horario;
use App\Models\Seccion;
use Illuminate\Http\Request;

class HorarioController extends Controller
{
    public function index(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado', 'activo')->first();
        $secciones  = Seccion::with('grado')
            ->where('anio_lectivo_id', $anioActivo?->id)
            ->get();

        $seccionId = $request->seccion_id ?? $secciones->first()?->id;
        $horarios  = [];
        $seccion   = null;

        if ($seccionId) {
            $seccion  = Seccion::with('grado', 'anioLectivo')->find($seccionId);
            $horarios = Horario::with('docente')
                ->where('seccion_id', $seccionId)
                ->orderBy('dia_semana')
                ->orderBy('hora_inicio')
                ->get()
                ->groupBy('dia_semana');
        }

        $dias = ['lunes','martes','miercoles','jueves','viernes','sabado'];

        return view('horarios.index', compact('secciones', 'seccionId', 'seccion', 'horarios', 'dias'));
    }

    public function create(Request $request)
    {
        $anioActivo = AnioLectivo::where('estado', 'activo')->first();
        $secciones  = Seccion::with('grado')
            ->where('anio_lectivo_id', $anioActivo?->id)
            ->get();
        $docentes   = Docente::where('status', 'active')->orderBy('apellidos')->get();
        $seccionId  = $request->seccion_id;

        return view('horarios.create', compact('secciones', 'docentes', 'seccionId'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'seccion_id'  => 'required|exists:secciones,id',
            'docente_id'  => 'required|exists:docentes,id',
            'dia_semana'  => 'required|in:lunes,martes,miercoles,jueves,viernes,sabado',
            'hora_inicio' => 'required',
            'hora_fin'    => 'required|after:hora_inicio',
            'curso'       => 'required|string|max:100',
        ], [
            'hora_fin.after' => 'La hora de fin debe ser posterior a la hora de inicio.',
        ]);

        // Validar superposición del mismo docente el mismo día
        $superposicion = Horario::where('docente_id', $request->docente_id)
            ->where('dia_semana', $request->dia_semana)
            ->where(function ($q) use ($request) {
                $q->whereBetween('hora_inicio', [$request->hora_inicio, $request->hora_fin])
                  ->orWhereBetween('hora_fin',   [$request->hora_inicio, $request->hora_fin])
                  ->orWhere(function ($q2) use ($request) {
                      $q2->where('hora_inicio', '<=', $request->hora_inicio)
                         ->where('hora_fin',    '>=', $request->hora_fin);
                  });
            })->exists();

        if ($superposicion) {
            return back()->withInput()
                ->withErrors(['hora_inicio' => 'El docente ya tiene una clase asignada en ese horario.']);
        }

        Horario::create($request->only(
            'seccion_id','docente_id','dia_semana','hora_inicio','hora_fin','curso'
        ));

        return redirect()->route('horarios.index', ['seccion_id' => $request->seccion_id])
            ->with('success', 'Clase agregada al horario correctamente.');
    }

    public function edit(Horario $horario)
    {
        $anioActivo = AnioLectivo::where('estado', 'activo')->first();
        $secciones  = Seccion::with('grado')
            ->where('anio_lectivo_id', $anioActivo?->id)->get();
        $docentes   = Docente::where('status', 'active')->orderBy('apellidos')->get();

        return view('horarios.edit', compact('horario', 'secciones', 'docentes'));
    }

    public function update(Request $request, Horario $horario)
    {
        $request->validate([
            'seccion_id'  => 'required|exists:secciones,id',
            'docente_id'  => 'required|exists:docentes,id',
            'dia_semana'  => 'required|in:lunes,martes,miercoles,jueves,viernes,sabado',
            'hora_inicio' => 'required',
            'hora_fin'    => 'required|after:hora_inicio',
            'curso'       => 'required|string|max:100',
        ]);

        // Validar superposición excluyendo el registro actual
        $superposicion = Horario::where('docente_id', $request->docente_id)
            ->where('dia_semana', $request->dia_semana)
            ->where('id', '!=', $horario->id)
            ->where(function ($q) use ($request) {
                $q->whereBetween('hora_inicio', [$request->hora_inicio, $request->hora_fin])
                  ->orWhereBetween('hora_fin',   [$request->hora_inicio, $request->hora_fin])
                  ->orWhere(function ($q2) use ($request) {
                      $q2->where('hora_inicio', '<=', $request->hora_inicio)
                         ->where('hora_fin',    '>=', $request->hora_fin);
                  });
            })->exists();

        if ($superposicion) {
            return back()->withInput()
                ->withErrors(['hora_inicio' => 'El docente ya tiene una clase asignada en ese horario.']);
        }

        $horario->update($request->only(
            'seccion_id','docente_id','dia_semana','hora_inicio','hora_fin','curso'
        ));

        return redirect()->route('horarios.index', ['seccion_id' => $request->seccion_id])
            ->with('success', 'Horario actualizado correctamente.');
    }

    public function destroy(Horario $horario)
    {
        $seccionId = $horario->seccion_id;
        $horario->delete();

        return redirect()->route('horarios.index', ['seccion_id' => $seccionId])
            ->with('success', 'Clase eliminada del horario.');
    }
}