<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Perfil</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f6fb;
            padding: 40px;
        }

        .contenedor {
            max-width: 700px;
            margin: auto;
            background: #fff;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, .08);
        }

        .dato {
            margin: 12px 0;
            font-size: 18px;
        }

        .etiqueta {
            font-weight: bold;
        }

        .success {
            color: green;
            margin-bottom: 10px;
        }

        .error {
            color: #b00020;
            font-size: 14px;
            margin-top: 5px;
            margin-bottom: 10px;
        }

        .errors-box {
            background: #ffeaea;
            border: 1px solid #ffb3b3;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 15px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-top: 10px;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 8px;
        }

        button {
            margin-top: 20px;
            padding: 12px 18px;
            border: none;
            border-radius: 8px;
            background: #222;
            color: #fff;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <div class="contenedor">
        <h1>Bienvenido</h1>

        @if (session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        @if ($errors->any())
            <div class="errors-box">
                @foreach ($errors->all() as $error)
                    <p class="error">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <p class="dato"><span class="etiqueta">Nombre:</span> {{ auth()->user()->name }}</p>
        <p class="dato"><span class="etiqueta">Correo:</span> {{ auth()->user()->email }}</p>
        <p class="dato">
            <span class="etiqueta">Rol:</span>
            {{ auth()->user()->role === 'admin' ? 'Administrador' : 'Cliente' }}
        </p>

        <h3>Cambiar contraseña</h3>
        <form method="POST" action="/change-password">
            @csrf

            <input type="password" name="current_password" placeholder="Contraseña actual" required>
            @error('current_password')
                <p class="error">{{ $message }}</p>
            @enderror

            <input type="password" name="new_password" placeholder="Nueva contraseña" required>
            @error('new_password')
                <p class="error">{{ $message }}</p>
            @enderror

            <input type="password" name="new_password_confirmation" placeholder="Confirmar nueva contraseña" required>

            <button type="submit">Actualizar contraseña</button>
        </form>

        <form method="POST" action="/logout">
            @csrf
            <button type="submit">Cerrar sesión</button>
        </form>
    </div>

    <script>
        let timeout;
        const limit = 40  * 1000;

        function resetTimer() {
            clearTimeout(timeout);
            timeout = setTimeout(() => {
                alert('Tu sesión expirará por inactividad. Vuelve a iniciar sesión.');
                window.location.href = '/login';
            }, limit);
        }

        ['click', 'mousemove', 'keydown', 'scroll'].forEach(evt => {
            window.addEventListener(evt, resetTimer);
        });

        resetTimer();
    </script>
</body>

</html>