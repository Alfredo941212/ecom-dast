<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Verificar correo</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f6fb;
            padding:40px;
        }
        .box{
            max-width:600px;
            margin:auto;
            background:#fff;
            padding:30px;
            border-radius:14px;
            box-shadow:0 10px 25px rgba(0,0,0,.08);
        }
        h2{
            margin-bottom:10px;
        }
        p{
            margin-bottom:15px;
        }
        .success{
            color:green;
            font-weight:bold;
        }
        .info{
            color:#333;
        }
        button, a.btn{
            display:inline-block;
            padding:12px 18px;
            border:none;
            border-radius:8px;
            background:#1f2937;
            color:white;
            text-decoration:none;
            cursor:pointer;
            margin-right:10px;
            margin-top:10px;
        }
        button:hover, a.btn:hover{
            opacity:.95;
        }
        .email-box{
            background:#f9fafb;
            border:1px solid #ddd;
            padding:12px;
            border-radius:8px;
            margin:15px 0;
        }
    </style>
</head>
<body>
    <div class="box">
        <h2>Verificación de correo</h2>

        @if(session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        <p class="info">
            Tu cuenta fue creada correctamente, pero debes verificar tu correo antes de usar funciones protegidas como generar el token JWT.
        </p>

        <div class="email-box">
            <strong>Correo registrado:</strong> {{ auth()->user()->email }}
        </div>

        <form method="POST" action="{{ route('verification.local') }}">
            @csrf
            <button type="submit">Verificar mi correo ahora</button>
            <a href="/perfil" class="btn">Ir a mi perfil</a>
            <a href="/jwt-demo" class="btn">Ir a JWT Demo</a>
        </form>
    </div>
</body>
</html>