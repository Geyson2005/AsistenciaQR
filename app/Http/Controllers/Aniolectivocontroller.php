<?php

namespace App\Http\Controllers;

use App\Models\AnioLectivo;
use App\Models\Seccion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnioLectivoController extends Controller
{
    /**
     * Lista todos los años lectivos.
     */
    public function index()
    {
        $anios = AnioLectivo::orderByDesc('id')->get();
        return view('anios_lectivos.index', compact('anios'));
    }

    /**
     * Muestra el formulario de creación.
     */
    public function create()
    {
        // Obtener el último año para sugerir copiar secciones
        $anioAnterior = AnioLectivo::orderByDesc('id')->first();
        return view('anios_lectivos.create', compact('anioAnterior'));
    }

    /**
     * Almacena un nuevo año lectivo.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre'       => 'required|string|max:20|unique:anios_lectivos,nombre',
            'fecha_inicio' => 'required|date',
            'fecha_fin'    => 'required|date|after:fecha_inicio',
            'estado'       => 'required|in:activo,cerrado',
        ], [
            'nombre.required'      => 'El nombre del año lectivo es obligatorio.',
            'nombre.unique'        => 'Ya existe un año lectivo con ese nombre.',
            'fecha_inicio.required'=> 'La fecha de inicio es obligatoria.',
            'fecha_fin.required'   => 'La fecha de fin es obligatoria.',
            'fecha_fin.after'      => 'La fecha de fin debe ser posterior a la de inicio.',
        ]);

        DB::transaction(function () use ($request) {
            // Si se activa este año, desactivar el actual
            if ($request->estado === 'activo') {
                AnioLectivo::where('estado', 'activo')
                    ->update(['estado' => 'cerrado']);
            }

            $anioNuevo = AnioLectivo::create([
                'nombre'       => $request->nombre,
                'fecha_inicio' => $request->fecha_inicio,
                'fecha_fin'    => $request->fecha_fin,
                'estado'       => $request->estado,
            ]);

            // Opción: copiar secciones del año anterior
            if ($request->boolean('copiar_secciones') && $request->anio_anterior_id) {
                $seccionesAnteriores = Seccion::where('anio_lectivo_id', $request->anio_anterior_id)
                    ->get();

                foreach ($seccionesAnteriores as $seccion) {
                    Seccion::create([
                        'anio_lectivo_id' => $anioNuevo->id,
                        'grado_id'        => $seccion->grado_id,
                        'nombre'          => $seccion->nombre,
                        'turno'           => $seccion->turno,
                        'docente_id'      => $seccion->docente_id,
                    ]);
                }
            }
        });

        return redirect()->route('anios-lectivos.index')
            ->with('success', 'Año lectivo creado correctamente.');
    }

    /**
     * Muestra el formulario de edición.
     */
    public function edit(AnioLectivo $aniosLectivo)
    {
        return view('anios_lectivos.edit', ['anio' => $aniosLectivo]);
    }

    /**
     * Actualiza un año lectivo existente.
     */
    public function update(Request $request, AnioLectivo $aniosLectivo)
    {
        $request->validate([
            'nombre'       => 'required|string|max:20|unique:anios_lectivos,nombre,' . $aniosLectivo->id,
            'fecha_inicio' => 'required|date',
            'fecha_fin'    => 'required|date|after:fecha_inicio',
            'estado'       => 'required|in:activo,cerrado',
        ]);

        DB::transaction(function () use ($request, $aniosLectivo) {
            // Si se activa este año, desactivar los demás
            if ($request->estado === 'activo') {
                AnioLectivo::where('estado', 'activo')
                    ->where('id', '!=', $aniosLectivo->id)
                    ->update(['estado' => 'cerrado']);
            }

            $aniosLectivo->update([
                'nombre'       => $request->nombre,
                'fecha_inicio' => $request->fecha_inicio,
                'fecha_fin'    => $request->fecha_fin,
                'estado'       => $request->estado,
            ]);
        });

        return redirect()->route('anios-lectivos.index')
            ->with('success', 'Año lectivo actualizado correctamente.');
    }

    /**
     * Activa un año lectivo (desactiva el anterior).
     * Llamado via AJAX o redirección.
     */
    public function activar(AnioLectivo $aniosLectivo)
    {
        DB::transaction(function () use ($aniosLectivo) {
            AnioLectivo::where('estado', 'activo')->update(['estado' => 'cerrado']);
            $aniosLectivo->update(['estado' => 'activo']);
        });

        return redirect()->route('anios-lectivos.index')
            ->with('success', "Año lectivo \"{$aniosLectivo->nombre}\" activado correctamente.");
    }

    /**
     * Cierra (no elimina) un año lectivo.
     */
    public function cerrar(AnioLectivo $aniosLectivo)
    {
        if ($aniosLectivo->estado === 'cerrado') {
            return redirect()->route('anios-lectivos.index')
                ->with('warning', 'Este año lectivo ya está cerrado.');
        }

        $aniosLectivo->update(['estado' => 'cerrado']);

        return redirect()->route('anios-lectivos.index')
            ->with('success', "Año lectivo \"{$aniosLectivo->nombre}\" cerrado correctamente.");
    }

    /**
     * Elimina un año lectivo (solo si no tiene datos asociados).
     */
    public function destroy(AnioLectivo $aniosLectivo)
    {
        // Verificar que no tenga secciones, matrículas ni asistencias
        $tieneDatos = $aniosLectivo->secciones()->exists()
            || $aniosLectivo->matriculas()->exists()
            || $aniosLectivo->asistencias()->exists();

        if ($tieneDatos) {
            return redirect()->route('anios-lectivos.index')
                ->with('error', 'No se puede eliminar: el año lectivo tiene datos asociados (secciones, matrículas o asistencias).');
        }

        $aniosLectivo->delete();

        return redirect()->route('anios-lectivos.index')
            ->with('success', 'Año lectivo eliminado correctamente.');
    }
}