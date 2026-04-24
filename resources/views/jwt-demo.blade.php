<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Demo JWT</title>
    <style>
        body{
            font-family: Arial, sans-serif;
            background:#f4f6fb;
            padding:40px;
        }
        .container{
            max-width:900px;
            margin:auto;
            background:#fff;
            padding:30px;
            border-radius:14px;
            box-shadow:0 10px 25px rgba(0,0,0,.08);
        }
        h1{
            margin-bottom:10px;
        }
        .row{
            display:grid;
            grid-template-columns:1fr 1fr;
            gap:12px;
            margin-bottom:15px;
        }
        input, button, textarea{
            width:100%;
            padding:12px;
            border:1px solid #ccc;
            border-radius:8px;
            box-sizing:border-box;
        }
        button{
            background:#1f2937;
            color:white;
            cursor:pointer;
            border:none;
        }
        button:hover{
            opacity:.95;
        }
        textarea{
            min-height:140px;
            resize:vertical;
            font-family: Consolas, monospace;
        }
        .box{
            margin-top:20px;
            padding:15px;
            border:1px solid #e5e7eb;
            border-radius:10px;
            background:#fafafa;
        }
        .success{
            color:green;
            font-weight:bold;
        }
        .error{
            color:#b00020;
            font-weight:bold;
        }
        pre{
            background:#111827;
            color:#f9fafb;
            padding:15px;
            border-radius:10px;
            overflow:auto;
        }
        .small{
            font-size:14px;
            color:#555;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Mostrar token JWT en la web</h1>
        <p class="small">
            Esta página hace login contra <code>/api/login</code> y muestra el token generado.
        </p>

        <div class="row">
            <div>
                <label>Correo</label>
                <input type="email" id="email" value="admin@demo.com">
            </div>
            <div>
                <label>Contraseña</label>
                <input type="password" id="password" value="AdminSeguro12345">
            </div>
        </div>

        <div class="row">
            <div>
                <button id="btnLogin">Generar token JWT</button>
            </div>
            <div>
                <button id="btnMe">Consultar /api/me con el token</button>
            </div>
        </div>

        <div class="box">
            <h3>Estado</h3>
            <p id="status">Esperando acción...</p>
        </div>

        <div class="box">
            <h3>Token JWT</h3>
            <textarea id="token" readonly placeholder="Aquí aparecerá el token..."></textarea>
        </div>

        <div class="box">
            <h3>Respuesta completa del login</h3>
            <pre id="loginResponse">Sin respuesta aún...</pre>
        </div>

        <div class="box">
            <h3>Respuesta de /api/me</h3>
            <pre id="meResponse">Sin consulta aún...</pre>
        </div>
    </div>

    <script>
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const tokenArea = document.getElementById('token');
        const statusText = document.getElementById('status');
        const loginResponse = document.getElementById('loginResponse');
        const meResponse = document.getElementById('meResponse');
        const btnLogin = document.getElementById('btnLogin');
        const btnMe = document.getElementById('btnMe');

        function setStatus(message, isError = false) {
            statusText.textContent = message;
            statusText.className = isError ? 'error' : 'success';
        }

        btnLogin.addEventListener('click', async () => {
            setStatus('Generando token...');
            tokenArea.value = '';
            loginResponse.textContent = 'Procesando...';

            try {
                const response = await fetch('/api/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        email: emailInput.value,
                        password: passwordInput.value
                    })
                });

                const data = await response.json();

                loginResponse.textContent = JSON.stringify(data, null, 2);

                if (!response.ok) {
                    setStatus(data.message || 'No se pudo generar el token.', true);
                    return;
                }

                tokenArea.value = data.token || '';
                localStorage.setItem('jwt_token_demo', data.token || '');

                setStatus('Token JWT generado correctamente.');
            } catch (error) {
                loginResponse.textContent = error.message;
                setStatus('Error de conexión o del servidor.', true);
            }
        });

        btnMe.addEventListener('click', async () => {
            const token = tokenArea.value || localStorage.getItem('jwt_token_demo');

            if (!token) {
                setStatus('Primero genera el token JWT.', true);
                return;
            }

            setStatus('Consultando /api/me...');
            meResponse.textContent = 'Procesando...';

            try {
                const response = await fetch('/api/me', {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'Authorization': 'Bearer ' + token
                    }
                });

                const data = await response.json();
                meResponse.textContent = JSON.stringify(data, null, 2);

                if (!response.ok) {
                    setStatus(data.message || 'No se pudo consultar /api/me.', true);
                    return;
                }

                setStatus('Consulta a /api/me exitosa.');
            } catch (error) {
                meResponse.textContent = error.message;
                setStatus('Error al consultar /api/me.', true);
            }
        });
    </script>
</body>
</html>