<?php

namespace App\Http\Controllers;

use App\Models\Grado;
use Illuminate\Http\Request;

class GradoController extends Controller
{
    public function index()
    {
        $grados = Grado::withCount('secciones')
            ->orderBy('nivel')
            ->orderBy('orden')
            ->get();

        return view('grados.index', compact('grados'));
    }

    public function create()
    {
        return view('grados.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:50',
            'nivel'  => 'required|in:primaria,secundaria',
            'orden'  => 'required|integer|min:1|max:20',
        ], [
            'nombre.required' => 'El nombre del grado es obligatorio.',
            'nivel.required'  => 'El nivel es obligatorio.',
            'orden.required'  => 'El orden es obligatorio.',
        ]);

        Grado::create($request->only('nombre', 'nivel', 'orden'));

        return redirect()->route('grados.index')
            ->with('success', 'Grado creado correctamente.');
    }

    public function edit(Grado $grado)
    {
        return view('grados.edit', compact('grado'));
    }

    public function update(Request $request, Grado $grado)
    {
        $request->validate([
            'nombre' => 'required|string|max:50',
            'nivel'  => 'required|in:primaria,secundaria',
            'orden'  => 'required|integer|min:1|max:20',
        ]);

        $grado->update($request->only('nombre', 'nivel', 'orden'));

        return redirect()->route('grados.index')
            ->with('success', 'Grado actualizado correctamente.');
    }

    public function destroy(Grado $grado)
    {
        // No eliminar si tiene secciones asociadas
        if ($grado->secciones()->exists()) {
            return redirect()->route('grados.index')
                ->with('error', 'No se puede eliminar el grado porque tiene secciones asociadas.');
        }

        $grado->delete();

        return redirect()->route('grados.index')
            ->with('success', 'Grado eliminado correctamente.');
    }
}