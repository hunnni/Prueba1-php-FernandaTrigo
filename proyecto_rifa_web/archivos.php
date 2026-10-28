<?php
session_start();

if (!isset($_SESSION["autenticado"]) || $_SESSION["autenticado"] !== true) {
    header("Location: index.php");
    exit;
}

$carpeta = __DIR__ . "/comprobantes/";
$rutaWeb = "comprobantes/";
$archivos = [];

if (is_dir($carpeta)) {
    foreach (scandir($carpeta) as $archivo) {
        if ($archivo === "." || $archivo === "..") {
            continue;
        }

        $rutaCompleta = $carpeta . $archivo;

        if (is_file($rutaCompleta)) {
            $extension = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));

            $archivos[] = [
                "nombre" => $archivo,
                "extension" => $extension,
                "tamano" => filesize($rutaCompleta)
            ];
        }
    }
}

function formatoTamano($bytes) {
    if ($bytes < 1024) {
        return $bytes . " bytes";
    }

    if ($bytes < 1024 * 1024) {
        return round($bytes / 1024, 1) . " KB";
    }

    return round($bytes / (1024 * 1024), 2) . " MB";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprobantes guardados</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px 16px;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #fbc2eb, #c2e9fb, #e2c2ff);
            min-height: 100vh;
            color: #493b55;
        }

        .contenedor {
            max-width: 950px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 22px;
            box-shadow: 0 10px 30px #75508025;
        }

        h1 {
            color: #b04f91;
            text-align: center;
        }

        .volver {
            display: inline-block;
            margin-bottom: 20px;
            color: #a13e82;
            text-decoration: none;
            font-weight: bold;
        }

        .galeria {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 20px;
            margin-top: 25px;
        }

        .archivo {
            border: 1px solid #f0d9ec;
            border-radius: 16px;
            padding: 14px;
            background: #fffaff;
            overflow: hidden;
        }

        .vista-previa {
            width: 100%;
            height: 200px;
            object-fit: contain;
            background: #f8f2fa;
            border-radius: 10px;
            display: block;
        }

        .nombre {
            overflow-wrap: anywhere;
            font-size: 13px;
            margin: 12px 0 6px;
        }

        .detalle {
            color: #777;
            font-size: 13px;
        }

        .boton {
            display: block;
            text-align: center;
            text-decoration: none;
            background: #d66caf;
            color: white;
            padding: 10px;
            margin-top: 12px;
            border-radius: 10px;
            font-weight: bold;
        }

        .vacio {
            text-align: center;
            padding: 35px 10px;
            background: #fff6fc;
            border-radius: 14px;
        }
    </style>
</head>

<body>
    <main class="contenedor">
        <a class="volver" href="panel.php"> Volver al panel</a>

        <h1>Comprobantes guardados</h1>
        <p>Desde aquí puedes revisar los archivos que has subido.</p>

        <?php if (count($archivos) === 0): ?>
            <div class="vacio">
                Todavía no hay comprobantes guardados.
            </div>
        <?php else: ?>
            <div class="galeria">
                <?php foreach ($archivos as $archivo): ?>
                    <?php
                    $esImagen = in_array(
                        $archivo["extension"],
                        ["jpg", "jpeg", "png"]
                    );

                    $urlArchivo = $rutaWeb . rawurlencode($archivo["nombre"]);
                    ?>

                    <article class="archivo">
                        <?php if ($esImagen): ?>
                            <a href="<?= htmlspecialchars($urlArchivo, ENT_QUOTES, 'UTF-8') ?>"
                               target="_blank" rel="noopener">
                                <img
                                    class="vista-previa"
                                    src="<?= htmlspecialchars($urlArchivo, ENT_QUOTES, 'UTF-8') ?>"
                                    alt="Vista previa del comprobante">
                            </a>
                        <?php else: ?>
                            <div class="vista-previa"
                                 style="display:flex;align-items:center;justify-content:center;">
                                 Archivo PDF
                            </div>
                        <?php endif; ?>

                        <p class="nombre">
                            <strong>Archivo:</strong>
                            <?= htmlspecialchars($archivo["nombre"], ENT_QUOTES, 'UTF-8') ?>
                        </p>

                        <p class="detalle">
                            Tamaño: <?= formatoTamano($archivo["tamano"]) ?>
                        </p>

                        
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
