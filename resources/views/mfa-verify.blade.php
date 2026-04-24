<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verificación MFA</title>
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
            max-width: 950px;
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

        .steps {
            margin-top: 24px;
            padding-left: 18px;
            color: rgba(255,255,255,0.92);
        }

        .steps li {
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
            margin: 0 0 24px;
            color: #64748b;
            font-size: 15px;
            line-height: 1.6;
        }

        .alert-error {
            border-radius: 14px;
            padding: 14px 16px;
            margin-bottom: 18px;
            font-size: 14px;
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .alert-error p {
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
            font-size: 18px;
            letter-spacing: 4px;
            text-align: center;
            outline: none;
            transition: all .2s ease;
            background: #f8fafc;
        }

        .field input:focus {
            border-color: #2563eb;
            background: #fff;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
        }

        .btn-verify {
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
            margin-top: 10px;
            box-shadow: 0 12px 25px rgba(37, 99, 235, 0.25);
        }

        .btn-verify:hover {
            transform: translateY(-1px);
            opacity: .98;
        }

        .hint {
            margin-top: 14px;
            font-size: 13px;
            color: #64748b;
            line-height: 1.5;
            text-align: center;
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
            <span class="brand">SEGURIDAD MFA</span>
            <h1>Verificación en dos pasos</h1>
            <p>
                Para completar el inicio de sesión, ingresa el código temporal
                de 6 dígitos generado por el sistema.
            </p>

            <ul class="steps">
                <li>Inicias sesión con correo y contraseña</li>
                <li>El sistema solicita un segundo factor</li>
                <li>El acceso se completa solo con el código correcto</li>
            </ul>
        </div>

        <div class="right-panel">
            <h2 class="form-title">Verificación MFA</h2>
            <p class="form-subtitle">
                Escribe el código de seguridad para continuar con el acceso.
            </p>

            @if($errors->any())
                <div class="alert-error">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="/mfa/verify">
                @csrf

                <div class="field">
                    <label for="code">Código de 6 dígitos</label>
                    <input
                        type="text"
                        id="code"
                        name="code"
                        placeholder="000000"
                        maxlength="6"
                        required
                        autocomplete="one-time-code"
                    >
                </div>

                <button type="submit" class="btn-verify">Verificar código</button>
            </form>

            <p class="hint">
                El código tiene una vigencia limitada y solo puede usarse una vez.
            </p>
        </div>
    </div>
</body>
</html>