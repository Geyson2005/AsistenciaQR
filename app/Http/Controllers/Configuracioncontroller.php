<?php

namespace App\Http\Controllers;

use App\Models\Configuracion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ConfiguracionController extends Controller
{
    /**
     * Muestra el formulario de configuración del colegio.
     * Solo accesible para admin (protegido por middleware admin.only en rutas).
     */
    public function edit()
    {
        $config = Configuracion::obtener();
        return view('configuracion.edit', compact('config'));
    }

    /**
     * Guarda los cambios de configuración.
     */
    public function update(Request $request)
    {
        $request->validate([
            'nombre_colegio'     => 'required|string|max:200',
            'ruc'                => 'nullable|string|size:11|regex:/^[0-9]+$/',
            'direccion'          => 'nullable|string|max:500',
            'telefono'           => 'nullable|string|max:15',
            'email'              => 'nullable|email|max:100',
            'hora_entrada'       => 'required',
            'minutos_tolerancia' => 'required|integer|min:0|max:120',
            'logo'               => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'nombre_colegio.required'     => 'El nombre del colegio es obligatorio.',
            'ruc.size'                    => 'El RUC debe tener exactamente 11 dígitos.',
            'ruc.regex'                   => 'El RUC solo debe contener números.',
            'hora_entrada.required'       => 'La hora de entrada es obligatoria.',
            'minutos_tolerancia.required' => 'Los minutos de tolerancia son obligatorios.',
            'minutos_tolerancia.min'      => 'Los minutos de tolerancia no pueden ser negativos.',
            'minutos_tolerancia.max'      => 'Máximo 120 minutos de tolerancia.',
            'logo.image'                  => 'El archivo debe ser una imagen.',
            'logo.mimes'                  => 'El logo debe ser JPG, PNG o WEBP.',
            'logo.max'                    => 'El logo no debe superar 2 MB.',
        ]);

        $config = Configuracion::obtener();

        $data = $request->only([
            'nombre_colegio', 'ruc', 'direccion',
            'telefono', 'email', 'hora_entrada', 'minutos_tolerancia',
        ]);

        // Subir logo si se proporcionó
        if ($request->hasFile('logo')) {
            // Eliminar logo anterior si existe
            if ($config->logo_path && Storage::disk('public')->exists($config->logo_path)) {
                Storage::disk('public')->delete($config->logo_path);
            }
            $data['logo_path'] = $request->file('logo')->store('logos', 'public');
        }

        // Opción de eliminar logo
        if ($request->boolean('eliminar_logo') && $config->logo_path) {
            Storage::disk('public')->delete($config->logo_path);
            $data['logo_path'] = null;
        }

        $config->update($data);

        return redirect()->route('configuracion.edit')
            ->with('success', 'Configuración guardada correctamente.');
    }
}