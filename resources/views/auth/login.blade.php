<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión — Sistema Escolar</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        :root { --azul: #1a3a6b; --azul-claro: #2b5fad; }
        * { box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1a3a6b 0%, #2b5fad 50%, #1a3a6b 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        .login-card {
            background: #fff;
            border-radius: 18px;
            box-shadow: 0 20px 60px rgba(0,0,0,.3);
            overflow: hidden;
            width: 100%;
            max-width: 420px;
        }
        .login-header {
            background: var(--azul);
            padding: 32px 36px 24px;
            text-align: center;
        }
        .login-header .school-icon {
            width: 64px; height: 64px;
            background: rgba(255,255,255,.15);
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            color: #fff;
            margin-bottom: 12px;
        }
        .login-header h1 {
            color: #fff;
            font-size: 1.05rem;
            font-weight: 700;
            margin: 0;
            line-height: 1.3;
        }
        .login-header p {
            color: rgba(255,255,255,.65);
            font-size: .75rem;
            margin: 4px 0 0;
        }
        .login-body { padding: 32px 36px; }
        .login-body h2 {
            font-size: 1.1rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 6px;
        }
        .login-body p.sub {
            font-size: .78rem;
            color: #64748b;
            margin-bottom: 24px;
        }
        .form-label {
            font-size: .78rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 4px;
        }
        .form-control {
            font-family: 'Poppins', sans-serif;
            font-size: .84rem;
            border-radius: 8px;
            border: 1.5px solid #e2e8f0;
            padding: 10px 14px;
            transition: border .2s;
        }
        .form-control:focus {
            border-color: var(--azul-claro);
            box-shadow: 0 0 0 3px rgba(43,95,173,.12);
        }
        .input-group .form-control { border-right: none; }
        .input-group .btn-pass {
            border: 1.5px solid #e2e8f0;
            border-left: none;
            background: #f8fafc;
            border-radius: 0 8px 8px 0;
            color: #9ca3af;
            padding: 0 14px;
            cursor: pointer;
        }
        .input-group .btn-pass:hover { color: var(--azul); }
        .btn-login {
            background: linear-gradient(135deg, var(--azul), var(--azul-claro));
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 11px;
            font-weight: 600;
            font-size: .88rem;
            width: 100%;
            transition: opacity .2s;
        }
        .btn-login:hover { opacity: .92; color: #fff; }
        .alert-danger {
            border-radius: 8px;
            font-size: .78rem;
            padding: 10px 14px;
        }
        .login-footer {
            text-align: center;
            padding: 0 36px 24px;
            font-size: .72rem;
            color: #94a3b8;
        }
    </style>
</head>
<body>

<div class="login-card">
    {{-- Header --}}
    <div class="login-header">
        @php $config = \App\Models\Configuracion::first(); @endphp
        @if($config && $config->logo_path)
            <img src="{{ asset('storage/' . $config->logo_path) }}" alt="Logo" style="width:64px;height:64px;object-fit:contain;border-radius:12px;margin-bottom:12px;">
        @else
            <div class="school-icon"><i class="fas fa-school"></i></div>
        @endif
        <h1 class="text-center" style="font-size: 1.3rem;">{{ $config->nombre_colegio ?? 'Sistema de Asistencias' }}</h1>
    </div>

    {{-- Body --}}
    <div class="login-body">
        <h2 style= "text-align: center;">Iniciar Sesión</h2><br>

        {{-- Errores de validación --}}
        @if($errors->any())
            <div class="alert alert-danger mb-3">
                <i class="fas fa-circle-xmark me-1"></i>
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            {{-- Email --}}
            <div class="mb-3">
                <label class="form-label" for="email">Correo electrónico</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email') }}"
       
                    required autofocus autocomplete="username">
            </div>

            {{-- Contraseña --}}
            <div class="mb-4">
                <label class="form-label" for="password">Contraseña</label>
                <div class="input-group">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                     
                        required autocomplete="current-password">
                    <button type="button" class="btn-pass" onclick="togglePass()">
                        <i class="fas fa-eye" id="passIcon"></i>
                    </button>
                </div>
            </div>

            {{-- Recordarme --}}
            <div class="form-check mb-4">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember" style="font-size:.78rem;color:#64748b;">
                    Recordarme
                </label>
            </div>

            <button type="submit" class="btn-login">
                <i class="fas fa-right-to-bracket me-2"></i>
                Ingresar
            </button>
        </form>
    </div>

    <div class="login-footer">
        Sistema de Asistencias Escolar — Año {{ date('Y') }}
    </div>
</div>

<script>
    function togglePass() {
        const input = document.getElementById('password');
        const icon  = document.getElementById('passIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.className = 'fas fa-eye-slash';
        } else {
            input.type = 'password';
            icon.className = 'fas fa-eye';
        }
    }
</script>

</body>
</html>