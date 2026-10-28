<?php
session_start();

function generarCaptcha()
{
    $numero1 = rand(1, 10);
    $numero2 = rand(1, 10);

    $_SESSION["captcha"] = $numero1 + $numero2;
    $_SESSION["pregunta_captcha"] = $numero1 . " + " . $numero2;
}

if (!isset($_SESSION["captcha"])) {
    generarCaptcha();
}

$error = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $usuario = $_POST["usuario"] ?? "";
    $pass = $_POST["pass"] ?? "";
    $respuesta = $_POST["captcha"] ?? "";

    if (
        $usuario === "userupla" &&
        $pass === "upla123" &&
        $respuesta !== "" &&
        (string)$respuesta === (string)$_SESSION["captcha"]
    ) {
        
        session_regenerate_id(true);
        $_SESSION["autenticado"] = true;

        
        generarCaptcha();

        header("Location: panel.php");
        exit;
    } else {
        $error = "Datos incorrectos. Intentalo nuevamente.";

        
        generarCaptcha();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Iniciar sesión | Rifa Premios</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;

           background: linear-gradient(
                135deg,
                    #ffc4dc 0%,
                    #f5c2e7 35%,
                    #d9c7ff 70%,
                    #c5dcff 100%
        );

            color: #51404a;
        }

        .contenedor {
            width: 100%;
            max-width: 430px;
        }

        
        .encabezado {
            text-align: center;
            margin-bottom: 25px;
        }

        .encabezado h1 {
            font-size: 28px;
            letter-spacing: 2px;
            color: #a94f78;
            margin-bottom: 8px;
        }

        .encabezado p {
            color: #8d7581;
            font-size: 14px;
        }

       
        .tarjeta {
            background: rgba(255, 255, 255, 0.94);
            padding: 34px;
            border-radius: 24px;

            border: 1px solid #ffffff;
            box-shadow: 0 18px 50px #b9789630;
        }

        .tarjeta h2 {
            font-size: 25px;
            color: #5e4653;
            margin-bottom: 8px;
        }

        .descripcion {
            color: #96828c;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 27px;
        }

        
        .campo {
            margin-bottom: 20px;
        }

        .campo label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 9px;
            color: #6c5360;
        }

        .campo input {
            width: 100%;
            padding: 14px;
            border: 1px solid #ead8e1;
            border-radius: 12px;
            background: #fffafd;
            color: #51404a;
            font-size: 15px;
            outline: none;
            transition: 0.2s;
        }

        .campo input::placeholder {
            color: #c0adb7;
        }

        .campo input:focus {
            border-color: #d887a9;
            box-shadow: 0 0 0 4px #f8dce8;
            background: #ffffff;
        }

        .captcha {
            background: #fff3f7;
            border: 1px solid #f3d8e4;
            border-radius: 15px;
            padding: 17px;
            margin-bottom: 23px;
        }

        .captcha label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 13px;
            color: #79566a;
        }

        .operacion {
            color: #a94f78;
            font-size: 27px;
            font-weight: 700;
            text-align: center;
            padding: 13px;
            margin-bottom: 13px;

            background: #ffffff;
            border-radius: 11px;
            border: 1px dashed #e3a4bf;
        }

        .captcha input {
            width: 100%;
            padding: 13px;
            border: 1px solid #ead8e1;
            border-radius: 10px;
            font-size: 16px;
            background: #ffffff;
            color: #51404a;
            outline: none;
        }

        .captcha input:focus {
            border-color: #d887a9;
            box-shadow: 0 0 0 3px #f8dce8;
        }

        
        .boton {
            width: 100%;
            border: none;
            border-radius: 12px;
            padding: 15px;

            background: #e8a4bf;
            color: #633b4e;

            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }

        .boton:hover {
            background: #dc8fb0;
            color: #ffffff;
            transform: translateY(-2px);
            box-shadow: 0 8px 18px #d887a944;
        }

        .boton:active {
            transform: translateY(0);
        }

        
        .error {
            padding: 13px;
            margin-bottom: 20px;
            border-radius: 11px;

            background: #fff0f0;
            border: 1px solid #f5caca;
            color: #b42345;
            font-size: 14px;
        }

       
        .pie {
            text-align: center;
            margin-top: 23px;
            color: #987e8b;
            font-size: 12px;
        }

    </style>
</head>

<body>
    <main class="contenedor">

        <header class="encabezado">

            <h1>RIFA PREMIOS</h1>
            <p>Sistema de administración</p>
        </header>

        <section class="tarjeta">
            <h2>BIENVENIDA/O</h2>

            <p class="descripcion">
                Ingresa tus credenciales para acceder al sistema.
            </p>

            <?php if ($error !== ""): ?>
                <div class="error" role="alert">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="index.php">

                <div class="campo">
                    <label for="usuario">Usuario</label>

                    <input
                        type="text"
                        id="usuario"
                        name="usuario"
                        placeholder="Ingresa tu usuario"
                        autocomplete="username"
                        required
                    >
                </div>

                <div class="campo">
                    <label for="pass">Contraseña</label>

                    <input
                        type="password"
                        id="pass"
                        name="pass"
                        placeholder="Ingresa tu contraseña"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <div class="captcha">
                    <label for="captcha">
                        Verificación de seguridad
                    </label>

                    <div class="operacion">
                        <?php
                        echo htmlspecialchars(
                            $_SESSION["pregunta_captcha"]
                        );
                        ?> = ?
                    </div>

                    <input
                        type="number"
                        id="captcha"
                        name="captcha"
                        placeholder="Escribe el resultado"
                        required
                    >
                </div>

                <button class="boton" type="submit">
                    Ingresar al sistema &#8594;
                </button>

            </form>
        </section>

        <footer class="pie">
             Acceso exclusivo para usuarios autorizados 
        </footer>

    </main>
</body>
</html>
