<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Código no válido</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f2f5;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 20px;
        }
        .error-card {
            background: #fff;
            border-radius: 16px;
            padding: 40px 28px;
            text-align: center;
            max-width: 380px;
            width: 100%;
            box-shadow: 0 8px 32px rgba(0,0,0,.1);
        }
        .error-icon {
            width: 72px; height: 72px;
            border-radius: 50%;
            background: #fee2e2;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 1.8rem;
            color: #dc3545;
        }
        h1 { font-size: 1.1rem; font-weight: 700; color: #1e293b; margin-bottom: 8px; }
        p  { font-size: .82rem; color: #6b7280; margin-bottom: 24px; line-height: 1.6; }
        .inst { font-size: .72rem; color: #9ca3af; margin-top: 16px; }
    </style>
</head>
<body>
    <div class="error-card">
        <div class="error-icon">
            <i class="fas fa-qrcode"></i>
        </div>
        <h1>Código QR no válido</h1>
        <p>
            El código QR que escaneaste no corresponde a ningún alumno registrado
            en el sistema, o ha expirado.
        </p>
        <p>
            Si crees que es un error, comunícate con la institución educativa
            para obtener un nuevo código QR.
        </p>
        @php $config = \App\Models\Configuracion::obtener(); @endphp
        <div class="inst">
            {{ $config->nombre_colegio }}
            @if($config->telefono) <br>{{ $config->telefono }} @endif
        </div>
    </div>
</body>
</html>