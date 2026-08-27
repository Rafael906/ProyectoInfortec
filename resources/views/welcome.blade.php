```blade
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Infortec</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            min-height: 100vh;
            background: #0b0f14;
        }

        /* CONTENEDOR PRINCIPAL */

        .welcome-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;

            background:
                radial-gradient(
                    circle at 15% 20%,
                    rgba(52, 211, 255, 0.18),
                    transparent 30%
                ),
                radial-gradient(
                    circle at 85% 80%,
                    rgba(0, 174, 239, 0.12),
                    transparent 30%
                ),
                #0b0f14;
        }

        /* TARJETA PRINCIPAL */

        .welcome-card {
            width: 100%;
            max-width: 1050px;
            min-height: 600px;

            display: grid;
            grid-template-columns: 1.1fr 0.9fr;

            overflow: hidden;

            border-radius: 24px;

            background: #111820;

            border: 1px solid rgba(255, 255, 255, 0.08);

            box-shadow:
                0 25px 70px rgba(0, 0, 0, 0.45);
        }

        /* LADO IZQUIERDO */

        .brand-section {
            position: relative;

            display: flex;
            flex-direction: column;
            justify-content: center;

            padding: 70px;

            overflow: hidden;

            background:
                linear-gradient(
                    135deg,
                    #07141d,
                    #0b2534
                );
        }

        /* CÍRCULO SUPERIOR */

        .brand-section::before {
            content: "";

            position: absolute;

            width: 350px;
            height: 350px;

            border-radius: 50%;

            background: #38cfff;

            opacity: 0.10;

            top: -120px;
            left: -120px;
        }

        /* CÍRCULO INFERIOR */

        .brand-section::after {
            content: "";

            position: absolute;

            width: 300px;
            height: 300px;

            border-radius: 50%;

            background: #38cfff;

            opacity: 0.07;

            bottom: -130px;
            right: -100px;
        }

        .brand-content {
            position: relative;
            z-index: 2;
        }

        /* LOGO */

        .logo {
            display: flex;
            align-items: center;

            gap: 14px;

            margin-bottom: 35px;
        }

        .logo-icon {
            width: 58px;
            height: 58px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 14px;

            background: #38cfff;

            color: #07141d;

            font-size: 27px;
            font-weight: 900;

            box-shadow:
                0 8px 25px rgba(56, 207, 255, 0.18);
        }

        .logo-name {
            color: white;

            font-size: 36px;

            font-weight: 800;

            letter-spacing: -1px;
        }

        .logo-name span {
            color: #38cfff;
        }

        /* TÍTULO */

        .brand-title {
            color: white;

            font-size: 48px;

            line-height: 1.1;

            font-weight: 800;

            margin-bottom: 22px;
        }

        .brand-title span {
            color: #38cfff;
        }

        /* LÍNEA */

        .line {
            width: 70px;
            height: 4px;

            border-radius: 10px;

            background: #38cfff;

            margin: 28px 0;
        }

        /* DESCRIPCIÓN */

        .brand-description {
            max-width: 500px;

            color: #aebbc5;

            font-size: 17px;

            line-height: 1.7;
        }

        /*LADO DERECHO*/

        .login-section {
            display: flex;

            align-items: center;
            justify-content: center;

            padding: 50px;

            background: #111820;
        }

        .login-content {
            width: 100%;
            max-width: 350px;

            text-align: center;
        }

        /* ICONO */

        .login-icon {
            width: 72px;
            height: 72px;

            margin: 0 auto 25px;

            display: flex;
            align-items: center;
            justify-content: center;

            border-radius: 50%;

            background: rgba(56, 207, 255, 0.12);

            color: #38cfff;

            font-size: 30px;
        }

        /* TÍTULO */

        .login-title {
            color: white;

            font-size: 30px;

            font-weight: 700;

            margin-bottom: 10px;
        }

        /* DESCRIPCIÓN */

        .login-description {
            color: #8996a0;

            font-size: 15px;

            line-height: 1.6;

            margin-bottom: 32px;
        }

        /* BOTÓN INICIAR SESIÓN */

        .login-button {
            width: 100%;

            display: block;

            padding: 15px 25px;

            border-radius: 10px;

            background: #38cfff;

            color: #07141d;

            text-decoration: none;

            font-size: 16px;

            font-weight: 700;

            transition: all 0.25s ease;

            box-shadow:
                0 8px 25px rgba(56, 207, 255, 0.18);
        }

        .login-button:hover {
            background: #69dcff;

            transform: translateY(-2px);

            box-shadow:
                0 12px 30px rgba(56, 207, 255, 0.28);
        }

        /* BOTÓN REGISTRARSE */

        .register-button {
            width: 100%;

            display: block;

            padding: 14px 25px;

            margin-top: 12px;

            border-radius: 10px;

            background: transparent;

            color: #38cfff;

            border: 1px solid #38cfff;

            text-decoration: none;

            font-size: 15px;

            font-weight: 700;

            transition: all 0.25s ease;
        }

        .register-button:hover {
            background: rgba(56, 207, 255, 0.10);

            transform: translateY(-2px);

            box-shadow:
                0 8px 20px rgba(56, 207, 255, 0.10);
        }

        /* BOTÓN CATÁLOGO*/

        .catalog-button {
            width: 100%;

            display: block;

            padding: 14px 25px;

            margin-top: 12px;

            border-radius: 10px;

            background: #1c2730;

            color: white;

            border: 1px solid #34434e;

            text-decoration: none;

            font-size: 15px;

            font-weight: 700;

            transition: all 0.25s ease;
        }

        .catalog-button:hover {
            background: #263641;

            border-color: #38cfff;

            transform: translateY(-2px);
        }


        /* RESPONSIVE */

        @media (max-width: 800px) {

            .welcome-container {
                padding: 15px;
            }

            .welcome-card {
                grid-template-columns: 1fr;

                max-width: 500px;
            }

            .brand-section {
                padding: 45px 35px;

                min-height: 350px;
            }

            .brand-title {
                font-size: 36px;
            }

            .brand-description {
                font-size: 15px;
            }

            .login-section {
                padding: 45px 35px;
            }
        }

        @media (max-width: 450px) {

            .brand-section {
                padding: 35px 25px;
            }

            .login-section {
                padding: 35px 25px;
            }

            .logo-name {
                font-size: 30px;
            }

            .brand-title {
                font-size: 30px;
            }
        }

    </style>
    <!---------------------------------------------------------------------->
</head>


<body>

<div class="welcome-container">

    <div class="welcome-card">

        <!-- PRESENTACIÓN -->

        <section class="brand-section">

            <div class="brand-content">

                <div class="logo">

                    <div class="logo-icon">
                        I
                    </div>

                    <div class="logo-name">
                        INFORTEC
                    </div>

                </div>


                <h1 class="brand-title">

                    Bienvenido a<br>

                    <span>Infortec</span>

                </h1>


                <div class="line"></div>


                <p class="brand-description">

                    Sistema de gestión de compra y venta
                    de productos electrónicos.

                </p>

            </div>

        </section>


        <!--  ACCESO AL SISTEMA -->

        <section class="login-section">

            <div class="login-content">


                <!-- ICONO -->

                <div class="login-icon">
                    🔐
                </div>


                <!-- TÍTULO -->

                <h2 class="login-title">

                    Bienvenido

                </h2>


                <!-- DESCRIPCIÓN -->

                <p class="login-description">

                    Accede a tu cuenta o explora
                    nuestro catálogo de productos.

                </p>


                @if (Route::has('login'))

                    @auth

                        <!-- USUARIO AUTENTICADO -->

                        <a
                            href="{{ url('/dashboard') }}"
                            class="login-button"
                        >
                            Ir al sistema
                        </a>


                    @else

                        <!-- INICIAR SESIÓN -->

                        <a
                            href="{{ route('login') }}"
                            class="login-button"
                        >
                            Iniciar sesión
                        </a>


                        <!-- REGISTRARSE -->

                        @if (Route::has('register'))

                            <a
                                href="{{ route('register') }}"
                                class="register-button"
                            >
                                Registrarse
                            </a>

                        @endif


                        <!--CATÁLOGO -->
                        @if (Route::has('register'))

                            <a
                                href="{{ route('register') }}"
                                class="register-button"
                            >
                                Ver catálogo
                            </a>

                        @endif


                    @endauth

                @endif

            </div>

        </section>

    </div>

</div>

</body>

</html>
```
