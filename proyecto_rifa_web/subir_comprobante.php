<?php
session_start();

if (!isset($_SESSION["autenticado"]) || $_SESSION["autenticado"] !== true) {
    header("Location: index.php");
    exit;
}

$mensaje = "";
$tipoMensaje = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    if (
        !isset($_FILES["comprobante"]) ||
        $_FILES["comprobante"]["error"] !== UPLOAD_ERR_OK
    ) {
        $mensaje = "Selecciona un archivo válido para subir.";
        $tipoMensaje = "error";
    } else {
        $archivo = $_FILES["comprobante"];

        $tamanoMaximo = 5 * 1024 * 1024;

        $tiposPermitidos = [
            "application/pdf" => "pdf",
            "image/jpeg" => "jpg",
            "image/png" => "png"
        ];

        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $tipoReal = $finfo->file($archivo["tmp_name"]);

        if ($archivo["size"] > $tamanoMaximo) {
            $mensaje = "El archivo supera el limite de 5 MB.";
            $tipoMensaje = "error";

        } elseif (!isset($tiposPermitidos[$tipoReal])) {
            $mensaje = "Formato no permitido. Sube PDF, JPG o PNG.";
            $tipoMensaje = "error";

        } else {
            $carpeta = __DIR__ . "/comprobantes/";

            if (!is_dir($carpeta)) {
                mkdir($carpeta, 0755, true);
            }

            $nombreArchivo = bin2hex(random_bytes(16))
                . "." . $tiposPermitidos[$tipoReal];

            $destino = $carpeta . $nombreArchivo;

            if (move_uploaded_file($archivo["tmp_name"], $destino)) {
                $mensaje = "¡Comprobante subido correctamente!";
                $tipoMensaje = "exito";
            } else {
                $mensaje = "No se pudo guardar el archivo.";
                $tipoMensaje = "error";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Subir comprobante | Rifa Premios</title>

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
            max-width: 700px;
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

        .zona-archivo {
            padding: 25px;
            border: 2px dashed #e3a4bf;
            border-radius: 16px;
            background: #fff5f9;
            margin-bottom: 20px;
        }

        label {
            display: block;
            color: #79566a;
            font-weight: 600;
            margin-bottom: 12px;
        }

        input[type="file"] {
            width: 100%;
            color: #79566a;
            font-size: 14px;
        }

        .nota {
            color: #96828c;
            font-size: 13px;
            margin-top: 12px;
            line-height: 1.5;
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
        }

        .boton:hover {
            background: #dc8fb0;
            color: white;
        }

        .mensaje {
            padding: 14px;
            border-radius: 11px;
            margin-bottom: 20px;
            line-height: 1.5;
        }

        .exito {
            background: #e8f7ed;
            border: 1px solid #c6e8d0;
            color: #38684a;
        }

        .error {
            background: #fff0f3;
            border: 1px solid #f4d1dc;
            color: #a33e60;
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
            <h1>Subir comprobante </h1>

            <p class="descripcion">
                Selecciona el comprobante de pago que deseas guardar.
            </p>

            <?php if ($mensaje !== ""): ?>
                <div class="mensaje <?php echo $tipoMensaje; ?>" role="status">
                    <?php echo htmlspecialchars($mensaje); ?>
                </div>
            <?php endif; ?>

            <form method="POST" enctype="multipart/form-data">

                <div class="zona-archivo">
                    <label for="comprobante">
                        Seleccionar archivo
                    </label>

                    <input
                        type="file"
                        id="comprobante"
                        name="comprobante"
                        accept=".pdf,.jpg,.jpeg,.png"
                        required
                    >

                    <p class="nota">
                        Formatos permitidos: PDF, JPG y PNG.
                        Tamaño máximo: 5 MB.
                    </p>
                </div>

                <button type="submit" class="boton">
                    Subir comprobante
                </button>

            </form>
        </section>
    </main>
</body>
</html>
