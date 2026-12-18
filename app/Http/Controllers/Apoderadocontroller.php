<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Apoderado;
use Illuminate\Http\Request;

class ApoderadoController extends Controller
{
    public function index(Request $request)
    {
        $query = Apoderado::with('alumno')->orderBy('apellidos');

        if ($request->filled('buscar')) {
            $b = $request->buscar;
            $query->where(fn($q) => $q
                ->where('nombres',  'like', "%$b%")
                ->orWhere('apellidos', 'like', "%$b%")
                ->orWhere('dni',       'like', "%$b%")
                ->orWhere('telefono',  'like', "%$b%")
            );
        }

        $apoderados = $query->get();
        return view('apoderados.index', compact('apoderados'));
    }

    public function create(Request $request)
    {
        // Puede venir con alumno_id precargado desde el perfil del alumno
        $alumno  = $request->alumno_id ? Alumno::find($request->alumno_id) : null;
        $alumnos = Alumno::where('status','active')->orderBy('apellidos')->get();
        return view('apoderados.create', compact('alumno', 'alumnos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'alumno_id'  => 'required|exists:alumnos,id',
            'dni'        => 'nullable|string|size:8|regex:/^[0-9]+$/',
            'nombres'    => 'required|string|max:100',
            'apellidos'  => 'required|string|max:100',
            'parentesco' => 'required|in:padre,madre,tutor,otro',
            'telefono'   => 'required|string|max:15',
            'email'      => 'nullable|email|max:100',
            'es_principal' => 'boolean',
        ], [
            'alumno_id.required'  => 'Debes seleccionar un alumno.',
            'nombres.required'    => 'Los nombres son obligatorios.',
            'apellidos.required'  => 'Los apellidos son obligatorios.',
            'parentesco.required' => 'El parentesco es obligatorio.',
            'telefono.required'   => 'El teléfono es obligatorio.',
            'dni.size'            => 'El DNI debe tener 8 dígitos.',
        ]);

        // Si se marca como principal, desmarcar los anteriores del mismo alumno
        if ($request->boolean('es_principal')) {
            Apoderado::where('alumno_id', $request->alumno_id)
                ->update(['es_principal' => false]);
        }

        Apoderado::create([
            'alumno_id'   => $request->alumno_id,
            'dni'         => $request->dni,
            'nombres'     => $request->nombres,
            'apellidos'   => $request->apellidos,
            'parentesco'  => $request->parentesco,
            'telefono'    => $request->telefono,
            'email'       => $request->email,
            'es_principal'=> $request->boolean('es_principal'),
        ]);

        // Redirigir al perfil del alumno si viene desde ahí
        if ($request->filled('redirect_alumno')) {
            return redirect()->route('alumnos.show', $request->alumno_id)
                ->with('success', 'Apoderado registrado correctamente.');
        }

        return redirect()->route('apoderados.index')
            ->with('success', 'Apoderado registrado correctamente.');
    }

    public function edit(Apoderado $apoderado)
    {
        $alumnos = Alumno::where('status','active')->orderBy('apellidos')->get();
        return view('apoderados.edit', compact('apoderado', 'alumnos'));
    }

    public function update(Request $request, Apoderado $apoderado)
    {
        $request->validate([
            'alumno_id'  => 'required|exists:alumnos,id',
            'dni'        => 'nullable|string|size:8|regex:/^[0-9]+$/',
            'nombres'    => 'required|string|max:100',
            'apellidos'  => 'required|string|max:100',
            'parentesco' => 'required|in:padre,madre,tutor,otro',
            'telefono'   => 'required|string|max:15',
            'email'      => 'nullable|email|max:100',
            'es_principal' => 'boolean',
        ]);

        if ($request->boolean('es_principal')) {
            Apoderado::where('alumno_id', $request->alumno_id)
                ->where('id', '!=', $apoderado->id)
                ->update(['es_principal' => false]);
        }

        $apoderado->update([
            'alumno_id'   => $request->alumno_id,
            'dni'         => $request->dni,
            'nombres'     => $request->nombres,
            'apellidos'   => $request->apellidos,
            'parentesco'  => $request->parentesco,
            'telefono'    => $request->telefono,
            'email'       => $request->email,
            'es_principal'=> $request->boolean('es_principal'),
        ]);

        return redirect()->route('alumnos.show', $apoderado->alumno_id)
            ->with('success', 'Apoderado actualizado correctamente.');
    }

    public function destroy(Apoderado $apoderado)
    {
        $alumnoId = $apoderado->alumno_id;
        $apoderado->delete();

        return redirect()->route('alumnos.show', $alumnoId)
            ->with('success', 'Apoderado eliminado correctamente.');
    }
}