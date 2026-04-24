<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <style>
        body{font-family:Arial;background:#f4f7fb;padding:40px}
        .box{max-width:700px;margin:auto;background:#fff;padding:25px;border-radius:12px;box-shadow:0 8px 24px rgba(0,0,0,.08)}
        input,button{width:100%;padding:12px;margin-top:10px}
        .success{color:green}
        .error{color:#b00020}
    </style>
</head>
<body>
    <div class="box">
        <h2>Bienvenido, {{ auth()->user()->name }}</h2>
        <p>Rol: {{ auth()->user()->role }}</p>
        <p>Correo: {{ auth()->user()->email }}</p>

        @if(session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <h3>Cambiar contraseña</h3>
        <form method="POST" action="/change-password">
            @csrf
            <input type="password" name="current_password" placeholder="Contraseña actual" required>
            <input type="password" name="new_password" placeholder="Nueva contraseña" required>
            <input type="password" name="new_password_confirmation" placeholder="Confirmar nueva contraseña" required>
            <button type="submit">Actualizar contraseña</button>
        </form>

        <form method="POST" action="/logout" style="margin-top:20px;">
            @csrf
            <button type="submit">Cerrar sesión</button>
        </form>
    </div>
</body>
</html>