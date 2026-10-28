<?php
session_start();

if (!isset($_SESSION["autenticado"]) || $_SESSION["autenticado"] !== true) {
    header("Location: index.php");
    exit;
}


$participantes = [
    [
        "nombre" => "Fernanda",
        "apellido" => "Trigo",
        "ciudad" => "Valparaiso",
        "categoria" => "Grupo A"
    ],
    [
        "nombre" => "Max",
        "apellido" => "Verstappen",
        "ciudad" => "Playa ancha",
        "categoria" => "Grupo a"
    ],
    [
        "nombre" => "Sergio",
        "apellido" => "Perez",
        "ciudad" => "Valparaiso",
        "categoria" => "Grupo C"
    ],
    [
        "nombre" => "Universidad",
        "apellido" => "Playa ancha",
        "ciudad" => "Valparaiso",
        "categoria" => "Grupo a"
    ],
    
];

$resultado = null;
$buscado = false;

$nombre = "";
$apellido = "";
$ciudad = "";
$categoria = "";

if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["nombre"])) {
    $buscado = true;

    $nombre = trim($_GET["nombre"] ?? "");
    $apellido = trim($_GET["apellido"] ?? "");
    $ciudad = trim($_GET["ciudad"] ?? "");
    $categoria = trim($_GET["categoria"] ?? "");

    foreach ($participantes as $participante) {
        if (
            strcasecmp($participante["nombre"], $nombre) === 0 &&
            strcasecmp($participante["apellido"], $apellido) === 0 &&
            strcasecmp($participante["ciudad"], $ciudad) === 0 &&
            strcasecmp($participante["categoria"], $categoria) === 0
        ) {
            $resultado = $participante;
            break;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Buscar participantes | Rifa Premios</title>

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
            max-width: 850px;
            margin: 0 auto;
        }

        .volver {
            display: inline-block;
            text-decoration: none;
            color: #a94f78;
            background: white;
            padding: 11px 17px;
            border-radius: 11px;
            font-weight: 600;
            margin-bottom: 25px;
        }

        .tarjeta {
            background: rgba(255, 255, 255, 0.96);
            padding: 32px;
            border-radius: 22px;
            box-shadow: 0 15px 40px #b9789630;
        }

        h1 {
            color: #a94f78;
            font-size: 28px;
            margin-bottom: 10px;
        }

        .descripcion {
            color: #8d7581;
            margin-bottom: 25px;
            line-height: 1.6;
        }

        .campo {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 14px;
            color: #6c5360;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #ead8e1;
            border-radius: 10px;
            font-size: 15px;
            color: #51404a;
            background: #fffafd;
        }

        input:focus {
            outline: 2px solid #f3c4d8;
            border-color: #d887a9;
        }

        .boton {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 11px;
            background: #e8a4bf;
            color: #633b4e;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 5px;
        }

        .boton:hover {
            background: #dc8fb0;
            color: white;
        }

        .resultado {
            margin-top: 25px;
            padding: 20px;
            border-radius: 13px;
            background: #e8f7ed;
            border: 1px solid #c6e8d0;
            color: #38684a;
        }

        .sin-resultado {
            margin-top: 25px;
            padding: 18px;
            border-radius: 13px;
            background: #fff0f3;
            border: 1px solid #f4d1dc;
            color: #a94f78;
        }

        .resultado p {
            margin-top: 8px;
        }

        @media (max-width: 520px) {
            body {
                padding: 16px;
            }

            .tarjeta {
                padding: 23px;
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
            <h1>Buscar participantes </h1>

            <p class="descripcion">
                Completa los cuatro campos para buscar un participante.
                Los datos deben coincidir con un registro existente.
            </p>

            <form method="GET" action="buscar.php">

                <div class="campo">
                    <label for="nombre">Nombre</label>
                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        value="<?php echo htmlspecialchars($nombre); ?>"
                        required
                    >
                </div>

                <div class="campo">
                    <label for="apellido">Apellido</label>
                    <input
                        type="text"
                        id="apellido"
                        name="apellido"
                        value="<?php echo htmlspecialchars($apellido); ?>"
                        required
                    >
                </div>

                <div class="campo">
                    <label for="ciudad">Ciudad</label>
                    <input
                        type="text"
                        id="ciudad"
                        name="ciudad"
                        value="<?php echo htmlspecialchars($ciudad); ?>"
                        required
                    >
                </div>

                <div class="campo">
                    <label for="categoria">Categoría</label>
                    <input
                        type="text"
                        id="categoria"
                        name="categoria"
                        value="<?php echo htmlspecialchars($categoria); ?>"
                        required
                    >
                </div>

                <button type="submit" class="boton">
                    Buscar participante
                </button>
            </form>

            <?php if ($buscado && $resultado !== null): ?>
                <div class="resultado">
                    <h2>Participante encontrado</h2>

                    <p>
                        <strong>Nombre:</strong>
                        <?php echo htmlspecialchars($resultado["nombre"]); ?>
                    </p>

                    <p>
                        <strong>Apellido:</strong>
                        <?php echo htmlspecialchars($resultado["apellido"]); ?>
                    </p>

                    <p>
                        <strong>Ciudad:</strong>
                        <?php echo htmlspecialchars($resultado["ciudad"]); ?>
                    </p>

                    <p>
                        <strong>Categoría:</strong>
                        <?php echo htmlspecialchars($resultado["categoria"]); ?>
                    </p>
                </div>

            <?php elseif ($buscado): ?>
                <div class="sin-resultado">
                    No se encontró ningún participante con esos cuatro datos.
                    Revisa la información e inténtalo nuevamente.
                </div>
            <?php endif; ?>

        </section>
    </main>
</body>
</html>
