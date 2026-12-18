<?php

namespace App\Http\Controllers;

use App\Models\Docente;
use App\Models\Seccion;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DocenteController extends Controller
{
    // ─────────────────────────────────────────────────────────────────
    // LISTADO
    // ─────────────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = Docente::with('user')->orderBy('apellidos');

        if ($request->filled('buscar')) {
            $b = $request->buscar;
            $query->where(fn($q) => $q
                ->where('nombres',    'like', "%$b%")
                ->orWhere('apellidos','like', "%$b%")
                ->orWhere('dni',      'like', "%$b%")
            );
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $docentes = $query->get();
        return view('docentes.index', compact('docentes'));
    }

    // ─────────────────────────────────────────────────────────────────
    // CREAR
    // ─────────────────────────────────────────────────────────────────
    public function create()
    {
        $usuariosSinDocente = User::whereDoesntHave('docente')
            ->where('role', 'docente')
            ->orderBy('name')->get();

        return view('docentes.create', compact('usuariosSinDocente'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'dni'           => 'required|string|size:8|unique:docentes,dni|regex:/^[0-9]+$/',
            'nombres'       => 'required|string|max:100',
            'apellidos'     => 'required|string|max:100',
            'telefono'      => 'nullable|string|max:15',
            'email_personal'=> 'nullable|email|max:100',
            'especialidad'  => 'nullable|string|max:100',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'        => 'required|in:active,inactive',
            'crear_usuario' => 'boolean',
            'user_email'    => 'required_if:crear_usuario,1|nullable|email|unique:users,email',
            'user_password' => 'required_if:crear_usuario,1|nullable|min:8',
            'user_id'       => 'nullable|exists:users,id',
        ], [
            'dni.required'             => 'El DNI es obligatorio.',
            'dni.size'                 => 'El DNI debe tener exactamente 8 dígitos.',
            'dni.unique'               => 'Ya existe un docente con ese DNI.',
            'dni.regex'                => 'El DNI solo debe contener números.',
            'nombres.required'         => 'Los nombres son obligatorios.',
            'apellidos.required'       => 'Los apellidos son obligatorios.',
            'user_email.required_if'   => 'El correo del usuario es obligatorio.',
            'user_email.unique'        => 'Ese correo ya está en uso.',
            'user_password.required_if'=> 'La contraseña es obligatoria.',
            'user_password.min'        => 'La contraseña debe tener al menos 8 caracteres.',
        ]);

        $userId = $request->user_id;

        // Crear usuario automáticamente
        if ($request->boolean('crear_usuario')) {
            $user   = User::create([
                'name'     => $request->apellidos . ', ' . $request->nombres,
                'email'    => $request->user_email,
                'password' => Hash::make($request->user_password),
                'role'     => 'docente',
                'status'   => 'active',
            ]);
            $userId = $user->id;
        }

        // Si no viene user_id y no se creó uno, generar usuario básico
        if (!$userId) {
            $baseEmail = strtolower(
                str_replace(' ', '.', $request->nombres) . '.' .
                str_replace(' ', '.', $request->apellidos) . '@colegio.com'
            );
            $email = User::where('email', $baseEmail)->exists()
                ? $request->dni . '@colegio.com'
                : $baseEmail;

            $user   = User::create([
                'name'     => $request->apellidos . ', ' . $request->nombres,
                'email'    => $email,
                'password' => Hash::make($request->dni),
                'role'     => 'docente',
                'status'   => 'active',
            ]);
            $userId = $user->id;
        }

        $data = $request->only([
            'dni','nombres','apellidos','telefono',
            'email_personal','especialidad','status',
        ]);
        $data['user_id'] = $userId;

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('docentes/fotos', 'public');
        }

        Docente::create($data);

        return redirect()->route('docentes.index')
            ->with('success', 'Docente registrado correctamente.');
    }

    // ─────────────────────────────────────────────────────────────────
    // VER DETALLE
    // ─────────────────────────────────────────────────────────────────
    public function show(Docente $docente)
    {
        $docente->load('user');

        $seccionesComoTutor = Seccion::with('grado', 'anioLectivo')
            ->where('docente_id', $docente->id)
            ->orderByDesc('anio_lectivo_id')
            ->get();

        return view('docentes.show', compact('docente', 'seccionesComoTutor'));
    }

    // ─────────────────────────────────────────────────────────────────
    // EDITAR
    // ─────────────────────────────────────────────────────────────────
    public function edit(Docente $docente)
    {
        $usuariosSinDocente = User::where(fn($q) => $q
            ->whereDoesntHave('docente')
            ->orWhere('id', $docente->user_id)
        )->where('role', 'docente')->orderBy('name')->get();

        return view('docentes.edit', compact('docente', 'usuariosSinDocente'));
    }

    public function update(Request $request, Docente $docente)
    {
        $request->validate([
            'dni'           => ['required','string','size:8','regex:/^[0-9]+$/',
                                 Rule::unique('docentes','dni')->ignore($docente->id)],
            'nombres'       => 'required|string|max:100',
            'apellidos'     => 'required|string|max:100',
            'telefono'      => 'nullable|string|max:15',
            'email_personal'=> 'nullable|email|max:100',
            'especialidad'  => 'nullable|string|max:100',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status'        => 'required|in:active,inactive',
        ]);

        $data = $request->only([
            'dni','nombres','apellidos','telefono',
            'email_personal','especialidad','status',
        ]);

        if ($request->hasFile('foto')) {
            if ($docente->foto && Storage::disk('public')->exists($docente->foto)) {
                Storage::disk('public')->delete($docente->foto);
            }
            $data['foto'] = $request->file('foto')->store('docentes/fotos', 'public');
        }

        if ($request->boolean('eliminar_foto') && $docente->foto) {
            Storage::disk('public')->delete($docente->foto);
            $data['foto'] = null;
        }

        $docente->update($data);

        // Sincronizar nombre en el usuario
        if ($docente->user) {
            $docente->user->update([
                'name' => $request->apellidos . ', ' . $request->nombres,
            ]);
        }

        return redirect()->route('docentes.index')
            ->with('success', 'Docente actualizado correctamente.');
    }

    // ─────────────────────────────────────────────────────────────────
    // ELIMINAR
    // ─────────────────────────────────────────────────────────────────
    public function destroy(Docente $docente)
    {
        if ($docente->asistencias()->exists()) {
            return redirect()->route('docentes.index')
                ->with('error', 'No se puede eliminar: el docente tiene registros de asistencia asociados.');
        }

        if ($docente->foto && Storage::disk('public')->exists($docente->foto)) {
            Storage::disk('public')->delete($docente->foto);
        }

        $docente->delete();

        return redirect()->route('docentes.index')
            ->with('success', 'Docente eliminado correctamente.');
    }
}