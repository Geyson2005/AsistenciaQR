<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UsuarioController extends Controller
{
    // ─────────────────────────────────────────────────────────────────
    // LISTADO
    // ─────────────────────────────────────────────────────────────────
    public function index(Request $request)
    {
        $query = User::with('docente')->orderBy('name');

        if ($request->filled('buscar')) {
            $b = $request->buscar;
            $query->where(fn($q) => $q
                ->where('name',  'like', "%$b%")
                ->orWhere('email','like', "%$b%")
            );
        }

        if ($request->filled('role'))   $query->where('role',   $request->role);
        if ($request->filled('status')) $query->where('status', $request->status);

        $usuarios = $query->get();

        return view('usuarios.index', compact('usuarios'));
    }

    // ─────────────────────────────────────────────────────────────────
    // CREAR
    // ─────────────────────────────────────────────────────────────────
    public function create()
    {
        return view('usuarios.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
            'role'     => 'required|in:admin,docente',
            'status'   => 'required|in:active,inactive',
        ], [
            'name.required'      => 'El nombre es obligatorio.',
            'email.required'     => 'El correo es obligatorio.',
            'email.unique'       => 'Ese correo ya está en uso.',
            'password.required'  => 'La contraseña es obligatoria.',
            'password.min'       => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
            'role.required'      => 'El rol es obligatorio.',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
            'status'   => $request->status,
        ]);

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario creado correctamente.');
    }

    // ─────────────────────────────────────────────────────────────────
    // EDITAR
    // ─────────────────────────────────────────────────────────────────
    public function edit(User $usuario)
    {
        return view('usuarios.edit', compact('usuario'));
    }

    public function update(Request $request, User $usuario)
    {
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => ['required','email', Rule::unique('users','email')->ignore($usuario->id)],
            'role'  => 'required|in:admin,docente',
            'status'=> 'required|in:active,inactive',
        ]);

        // No puede desactivarse a sí mismo
        if ($usuario->id === Auth::id() && $request->status === 'inactive') {
            return back()->withInput()
                ->withErrors(['status' => 'No puedes desactivar tu propia cuenta.']);
        }

        $usuario->update([
            'name'   => $request->name,
            'email'  => $request->email,
            'role'   => $request->role,
            'status' => $request->status,
        ]);

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario actualizado correctamente.');
    }

    // ─────────────────────────────────────────────────────────────────
    // RESET CONTRASEÑA
    // ─────────────────────────────────────────────────────────────────
    public function resetPassword(Request $request, User $usuario)
    {
        $request->validate([
            'nueva_password' => 'required|min:8|confirmed',
        ], [
            'nueva_password.required'  => 'La nueva contraseña es obligatoria.',
            'nueva_password.min'       => 'La contraseña debe tener al menos 8 caracteres.',
            'nueva_password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $usuario->update([
            'password' => Hash::make($request->nueva_password),
        ]);

        return redirect()->route('usuarios.index')
            ->with('success', "Contraseña de {$usuario->name} restablecida correctamente.");
    }

    // ─────────────────────────────────────────────────────────────────
    // TOGGLE ESTADO
    // ─────────────────────────────────────────────────────────────────
    public function toggleEstado(User $usuario)
    {
        // No puede desactivarse a sí mismo
        if ($usuario->id === Auth::id()) {
            return redirect()->route('usuarios.index')
                ->with('error', 'No puedes cambiar el estado de tu propia cuenta.');
        }

        $usuario->update([
            'status' => $usuario->status === 'active' ? 'inactive' : 'active',
        ]);

        $estado = $usuario->status === 'active' ? 'activado' : 'desactivado';

        return redirect()->route('usuarios.index')
            ->with('success', "Usuario {$estado} correctamente.");
    }

    // ─────────────────────────────────────────────────────────────────
    // ELIMINAR
    // ─────────────────────────────────────────────────────────────────
    public function destroy(User $usuario)
    {
        // No puede eliminarse a sí mismo
        if ($usuario->id === Auth::id()) {
            return redirect()->route('usuarios.index')
                ->with('error', 'No puedes eliminar tu propia cuenta.');
        }

        // No eliminar si tiene docente asociado
        if ($usuario->docente) {
            return redirect()->route('usuarios.index')
                ->with('error', 'No se puede eliminar: el usuario tiene un perfil de docente asociado. Primero elimina el docente.');
        }

        $usuario->delete();

        return redirect()->route('usuarios.index')
            ->with('success', 'Usuario eliminado correctamente.');
    }
}