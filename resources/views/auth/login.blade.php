<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso — Sistema Policial Institucional</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;600;700&family=Source+Sans+3:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --azul: #003580;
            --azul-medio: #1a56a0;
            --dorado: #c9a84c;
        }
        body {
            font-family: 'Source Sans 3', sans-serif;
            min-height: 100vh;
            display: flex;
            background: #001a4d;
            overflow: hidden;
        }

        /* Panel izquierdo — decorativo */
        .login-panel-left {
            flex: 1;
            background: linear-gradient(145deg, #001a4d 0%, #003580 50%, #0a4fa8 100%);
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 48px;
            position: relative;
            overflow: hidden;
        }

        .login-panel-left::before {
            content: '';
            position: absolute; inset: 0;
            background: repeating-linear-gradient(
                45deg,
                rgba(255,255,255,.02) 0px,
                rgba(255,255,255,.02) 1px,
                transparent 1px,
                transparent 40px
            );
        }

        .escudo-grande {
            width: 110px; height: 110px;
            background: var(--dorado);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 52px; color: #001a4d;
            margin-bottom: 28px;
            position: relative; z-index: 1;
            box-shadow: 0 0 0 12px rgba(201,168,76,.15),
                        0 0 0 24px rgba(201,168,76,.07);
        }

        .login-panel-left h1 {
            font-family: 'Oswald', sans-serif;
            font-size: 32px; font-weight: 700;
            color: #fff; text-align: center;
            letter-spacing: 1px;
            position: relative; z-index: 1;
            margin-bottom: 8px;
        }

        .login-panel-left p {
            color: rgba(255,255,255,.5);
            font-size: 13px; letter-spacing: 2px;
            text-transform: uppercase; text-align: center;
            position: relative; z-index: 1;
        }

        .decorative-line {
            width: 60px; height: 3px;
            background: var(--dorado);
            margin: 20px auto;
            position: relative; z-index: 1;
        }

        /* Panel derecho — formulario */
        .login-panel-right {
            width: 440px;
            background: #fff;
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
            padding: 52px 48px;
            box-shadow: -20px 0 60px rgba(0,0,0,.3);
        }

        .login-panel-right h2 {
            font-family: 'Oswald', sans-serif;
            font-size: 26px; font-weight: 600;
            color: var(--azul);
            margin-bottom: 6px;
        }

        .login-panel-right .subtitle {
            font-size: 13px; color: #6b7c99;
            margin-bottom: 36px;
        }

        .form-label {
            font-size: 12px; font-weight: 700;
            letter-spacing: .8px; text-transform: uppercase;
            color: #3a4a6b;
        }

        .form-control {
            border-radius: 7px; font-size: 14px;
            border: 1.5px solid #d0ddf0; padding: 10px 14px;
            transition: border-color .2s, box-shadow .2s;
        }
        .form-control:focus {
            border-color: var(--azul-medio);
            box-shadow: 0 0 0 3px rgba(26,86,160,.12);
        }

        .input-group-text {
            background: #f0f4fb; border-color: #d0ddf0;
            color: var(--azul-medio); border-radius: 7px 0 0 7px;
        }
        .input-group .form-control { border-radius: 0 7px 7px 0; }

        .btn-login {
            background: var(--azul);
            color: #fff; border: none; width: 100%;
            padding: 12px; border-radius: 8px;
            font-family: 'Oswald', sans-serif;
            font-size: 16px; font-weight: 600;
            letter-spacing: 1px;
            transition: background .2s, transform .1s;
        }
        .btn-login:hover { background: var(--azul-medio); color: #fff; transform: translateY(-1px); }
        .btn-login:active { transform: translateY(0); }

        .footer-text {
            font-size: 11px; color: #aab; text-align: center;
            margin-top: 32px; letter-spacing: .5px;
        }

        @media (max-width: 768px) {
            .login-panel-left { display: none; }
            .login-panel-right { width: 100%; padding: 40px 28px; }
        }
    </style>
</head>
<body>

    {{-- Panel izquierdo --}}
    <div class="login-panel-left">
        <div class="escudo-grande">⚖</div>
        <h1>Sistema Policial<br>Institucional</h1>
        <div class="decorative-line"></div>
        <p>Acceso restringido al personal autorizado</p>
    </div>

    {{-- Panel derecho --}}
    <div class="login-panel-right">
        <h2>Iniciar Sesión</h2>
        <p class="subtitle">Ingresa tus credenciales institucionales</p>

        @if(session('error'))
            <div class="alert alert-danger w-100 py-2 mb-3" style="font-size:13px; border-radius:8px;">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="w-100">
            @csrf

            <div class="mb-3">
                <label class="form-label">Correo Institucional</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope-fill"></i></span>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           placeholder="usuario@policia.cl"
                           value="{{ old('email') }}" required autofocus>
                </div>
                @error('email')
                    <div class="text-danger mt-1" style="font-size:12px">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label">Contraseña</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" name="password" id="passwordInput"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="••••••••" required>
                    <button type="button" class="btn btn-outline-secondary"
                            onclick="togglePass()" style="border-radius:0 7px 7px 0; border-color:#d0ddf0;">
                        <i class="bi bi-eye" id="eyeIcon"></i>
                    </button>
                </div>
                @error('password')
                    <div class="text-danger mt-1" style="font-size:12px">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-login">
                <i class="bi bi-shield-lock me-2"></i>INGRESAR AL SISTEMA
            </button>
        </form>

        <p class="footer-text">
            Sistema de uso exclusivo para personal policial autorizado.<br>
            Todo acceso es registrado y monitoreado.
        </p>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePass() {
            const input = document.getElementById('passwordInput');
            const icon  = document.getElementById('eyeIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'bi bi-eye-slash';
            } else {
                input.type = 'password';
                icon.className = 'bi bi-eye';
            }
        }
    </script>
</body>
</html>
