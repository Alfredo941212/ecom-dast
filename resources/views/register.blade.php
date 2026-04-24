<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear cuenta</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(135deg, #0f172a, #1e3a8a, #2563eb);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .wrapper {
            width: 100%;
            max-width: 1040px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: rgba(255, 255, 255, 0.12);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0, 0, 0, 0.25);
        }

        .left-panel {
            background: linear-gradient(160deg, rgba(255,255,255,0.08), rgba(255,255,255,0.02));
            color: white;
            padding: 50px 42px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .brand {
            display: inline-block;
            width: fit-content;
            padding: 8px 14px;
            border-radius: 999px;
            background: rgba(255,255,255,0.14);
            font-size: 13px;
            margin-bottom: 18px;
            letter-spacing: .5px;
        }

        .left-panel h1 {
            margin: 0 0 14px;
            font-size: 38px;
            line-height: 1.1;
        }

        .left-panel p {
            margin: 0;
            font-size: 16px;
            line-height: 1.7;
            color: rgba(255,255,255,0.9);
        }

        .features {
            margin-top: 26px;
            padding-left: 18px;
            color: rgba(255,255,255,0.92);
        }

        .features li {
            margin-bottom: 10px;
            line-height: 1.5;
        }

        .right-panel {
            background: #ffffff;
            padding: 42px 38px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-title {
            margin: 0 0 6px;
            font-size: 30px;
            color: #0f172a;
        }

        .form-subtitle {
            margin: 0 0 26px;
            color: #64748b;
            font-size: 15px;
        }

        .alert-error,
        .alert-success {
            border-radius: 14px;
            padding: 14px 16px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .alert-error {
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .alert-success {
            background: #ecfdf5;
            color: #166534;
            border: 1px solid #bbf7d0;
        }

        .alert-error p,
        .alert-success p {
            margin: 6px 0;
        }

        .field {
            margin-bottom: 14px;
        }

        .field label {
            display: block;
            margin-bottom: 8px;
            color: #0f172a;
            font-weight: bold;
            font-size: 14px;
        }

        .field input {
            width: 100%;
            padding: 14px 15px;
            border: 1px solid #cbd5e1;
            border-radius: 14px;
            font-size: 15px;
            outline: none;
            transition: all .2s ease;
            background: #f8fafc;
        }

        .field input:focus {
            border-color: #2563eb;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
        }

        .btn-register {
            width: 100%;
            border: none;
            padding: 14px;
            border-radius: 14px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: transform .15s ease, box-shadow .15s ease, opacity .15s ease;
            margin-top: 8px;
            box-shadow: 0 12px 25px rgba(37, 99, 235, 0.25);
        }

        .btn-register:hover {
            transform: translateY(-1px);
            opacity: .98;
        }

        .bottom-text {
            margin-top: 22px;
            text-align: center;
            color: #64748b;
            font-size: 14px;
        }

        .bottom-text a {
            color: #2563eb;
            text-decoration: none;
            font-weight: bold;
        }

        .bottom-text a:hover {
            text-decoration: underline;
        }

        .hint {
            margin-top: 10px;
            font-size: 13px;
            color: #64748b;
            line-height: 1.5;
        }

        @media (max-width: 860px) {
            .wrapper {
                grid-template-columns: 1fr;
            }

            .left-panel {
                padding: 36px 28px;
            }

            .left-panel h1 {
                font-size: 30px;
            }

            .right-panel {
                padding: 34px 24px;
            }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="left-panel">
            <span class="brand">TIENDA ONLINE</span>
            <h1>Crea tu cuenta</h1>
            <p>
                Regístrate para acceder al sistema, proteger tu cuenta y continuar
                con las funciones de autenticación y seguridad implementadas.
            </p>

            <ul class="features">
                <li>Contraseñas con política de seguridad</li>
                <li>Verificación de correo para funciones protegidas</li>
                <li>Flujo preparado para MFA y JWT</li>
            </ul>
        </div>

        <div class="right-panel">
            <h2 class="form-title">Crear cuenta</h2>
            <p class="form-subtitle">Completa tus datos para registrarte</p>

            @if(session('success'))
                <div class="alert-success">
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if($errors->any())
                <div class="alert-error">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="/register">
                @csrf

                <div class="field">
                    <label for="name">Nombre</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Escribe tu nombre"
                        value="{{ old('name') }}"
                        required
                        autocomplete="name"
                    >
                </div>

                <div class="field">
                    <label for="email">Correo electrónico</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="ejemplo@correo.com"
                        value="{{ old('email') }}"
                        required
                        autocomplete="username"
                    >
                </div>

                <div class="field">
                    <label for="password">Contraseña</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Crea una contraseña segura"
                        required
                        autocomplete="new-password"
                    >
                </div>

                <div class="field">
                    <label for="password_confirmation">Confirmar contraseña</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        placeholder="Repite tu contraseña"
                        required
                        autocomplete="new-password"
                    >
                </div>

                <button type="submit" class="btn-register">Registrarme</button>

                <p class="hint">
                    Usa una frase larga y evita contraseñas comunes o comprometidas.
                </p>
            </form>

            <p class="bottom-text">
                ¿Ya tienes cuenta? <a href="/login">Iniciar sesión</a>
            </p>
        </div>
    </div>
</body>
</html>