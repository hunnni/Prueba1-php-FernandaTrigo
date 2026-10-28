<?php
session_start();


if (!isset($_SESSION["autenticado"]) || $_SESSION["autenticado"] !== true) {
    header("Location: index.php");
    exit;
}

if (!isset($_SESSION["cantidad_rifa"])) {
    $_SESSION["cantidad_rifa"] = 0;
}

$mensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $accion = $_POST["accion"] ?? "";

    if ($accion === "agregar") {
        $_SESSION["cantidad_rifa"]++;
        $_SESSION["mensaje_rifa"] = "Agregaste un número a la rifa";
    } elseif ($accion === "quitar") {
        if ($_SESSION["cantidad_rifa"] > 0) {
            $_SESSION["cantidad_rifa"]--;
            $_SESSION["mensaje_rifa"] = "Quitaste un número de la rifa.";
        } else {
            $_SESSION["mensaje_rifa"] = "No puedes tener una cantidad negativa de números.";
        }
    }

    header("Location: rifa.php");
    exit;
}

$mensaje = $_SESSION["mensaje_rifa"] ?? "";
unset($_SESSION["mensaje_rifa"]);


$cantidad = $_SESSION["cantidad_rifa"];
$precio = 2000;
$total = $cantidad * $precio;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Administrar rifa | Rifa Premios</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            min-height: 100vh;
            padding: 25px;
            background: linear-gradient(
                135deg,
                #ffc4dc 0%,
                #f5c2e7 35%,
                #d9c7ff 70%,
                #c5dcff 100%
            );
            background-attachment: fixed;
            color: #51404a;
        }

        .contenedor {
            max-width: 800px;
            margin: 0 auto;
        }

        .volver {
            display: inline-block;
            text-decoration: none;
            color: #a94f78;
            background: #ffffff;
            padding: 11px 17px;
            border-radius: 11px;
            font-weight: 600;
            margin-bottom: 25px;
        }

        .tarjeta {
            background: rgba(255, 255, 255, 0.96);
            padding: 32px;
            border-radius: 22px;
            border: 1px solid #ffffff;
            box-shadow: 0 15px 40px #b9789630;
        }

        h1 {
            color: #a94f78;
            font-size: 28px;
            margin-bottom: 10px;
        }

        .descripcion {
            color: #8d7581;
            margin-bottom: 27px;
            line-height: 1.6;
        }

        .resumen {
            background: #fff1f6;
            border: 1px solid #f3d8e4;
            padding: 24px;
            border-radius: 17px;
            margin-bottom: 23px;
        }

        .resumen p {
            color: #896d7d;
            margin-bottom: 8px;
        }

        .cantidad {
            font-size: 48px;
            font-weight: 700;
            color: #b85f88;
        }

        .total {
            color: #80516a;
            font-size: 23px;
            font-weight: 700;
            margin-top: 16px;
        }

        .acciones {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .boton {
            flex: 1;
            min-width: 150px;
            border: none;
            border-radius: 12px;
            padding: 14px 18px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.2s;
        }

        .agregar {
            background: #e8a4bf;
            color: #633b4e;
        }

        .quitar {
            background: #e8e0ff;
            color: #66518c;
        }

        .boton:hover {
            transform: translateY(-2px);
            filter: brightness(0.97);
        }

        .mensaje {
            background: #f0eaff;
            color: #66518c;
            padding: 13px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        .nota {
            color: #96828c;
            font-size: 13px;
            line-height: 1.5;
        }

        @media (max-width: 500px) {
            body {
                padding: 16px;
            }

            .tarjeta {
                padding: 23px;
            }

            h1 {
                font-size: 24px;
            }

            .cantidad {
                font-size: 40px;
            }
        }
    </style>
</head>

<body>
    <main class="contenedor">

        <a href="panel.php" class="volver">
            &#8592; Volver al panel
        </a>

        <section class="tarjeta">
            <h1>Administrar rifa </h1>

            <p class="descripcion">
                Gestiona tus números y consulta el monto acumulado.
            </p>

            <?php if ($mensaje !== ""): ?>
                <div class="mensaje">
                    <?php echo htmlspecialchars($mensaje); ?>
                </div>
            <?php endif; ?>

            <div class="resumen">
                <p>Números actuales</p>

                <div class="cantidad">
                    <?php echo $cantidad; ?>
                </div>

                <p class="total">
                    Total: $<?php echo number_format($total, 0, ",", "."); ?>
                </p>
            </div>

            <div class="acciones">
                <form method="POST">
                    <input type="hidden" name="accion" value="agregar">
                    <button class="boton agregar" type="submit">
                        + Agregar número
                    </button>
                </form>

                <form method="POST">
                    <input type="hidden" name="accion" value="quitar">
                    <button class="boton quitar" type="submit">
                        − Quitar número
                    </button>
                </form>
            </div>

            <p class="nota">
                Cada número cuesta $2.000. La cantidad se guarda
                en la sesión para conservarla al recargar esta página.
            </p>
        </section>

    </main>
</body>
</html>
