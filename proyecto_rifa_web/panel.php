<?php
session_start();

if (!isset($_SESSION["autenticado"]) || $_SESSION["autenticado"] !== true) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel principal | Rifa Premios</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: "Segoe UI", Arial, sans-serif;
            min-height: 100vh;
            padding: 30px;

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
            max-width: 1100px;
            margin: 0 auto;
        }

        .encabezado {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
            margin-bottom: 30px;
        }

        .encabezado h1 {
            color: #a94f78;
            font-size: 30px;
            margin-bottom: 7px;
        }

        .encabezado p {
            color: #795e70;
            font-size: 15px;
        }

        .boton-salir {
            display: inline-block;
            text-decoration: none;
            background: #ffffff;
            color: #a94f78;
            padding: 12px 20px;
            border-radius: 12px;
            font-weight: 600;
            border: 1px solid #f3d8e4;
            transition: 0.2s;
        }

        .boton-salir:hover {
            background: #ffeaf2;
            transform: translateY(-2px);
        }

        .bienvenida {
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid #ffffff;
            border-radius: 22px;
            padding: 30px;
            margin-bottom: 25px;
            box-shadow: 0 12px 35px #b9789620;
        }

        .bienvenida h2 {
            color: #80516a;
            font-size: 23px;
            margin-bottom: 10px;
        }

        .bienvenida p {
            color: #8d7581;
            line-height: 1.6;
        }

        .titulo-seccion {
            font-size: 21px;
            color: #80516a;
            margin-bottom: 18px;
        }

        .menu {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .tarjeta {
            display: block;
            text-decoration: none;
            background: rgba(255, 255, 255, 0.95);
            padding: 25px;
            border-radius: 20px;
            border: 1px solid #ffffff;
            box-shadow: 0 10px 30px #b9789620;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .rosa {
            background: #fbe0eb;
        }

        .lila {
            background: #e8e0ff;
        }

        .menta {
            background: #ddf3e4;
        }

        .azul {
            background: #dcecff;
        }

        .tarjeta h3 {
            color: #654c5a;
            font-size: 18px;
            margin-bottom: 9px;
        }

        .tarjeta p {
            color: #94808b;
            font-size: 14px;
            line-height: 1.5;
        }

    

        @media (max-width: 800px) {
            .menu {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 520px) {
            body {
                padding: 18px;
            }

            .menu {
                grid-template-columns: 1fr;
            }

            .bienvenida {
                padding: 23px;
            }

            .encabezado h1 {
                font-size: 25px;
            }
        }
    </style>
</head>

<body>
    <main class="contenedor">

        <header class="encabezado">
            <div>
                <h1>Rifa Premios</h1>
                <p>Panel de administración</p>
            </div>

            <a href="salir.php" class="boton-salir">
                Cerrar sesión
            </a>
        </header>

        <section class="bienvenida">
            <h2>¡Bienvenida/o al sistema! </h2>
            <p>
                Desde este panel puedes administrar la rifa,
                buscar participantes y gestionar sus comprobantes.
            </p>
        </section>

        <h2 class="titulo-seccion">Menú principal</h2>

        <section class="menu">

            <a href="rifa.php" class="tarjeta">
                <h3>Administrar rifa</h3>
                <p>Agregar o quitar números y consultar el total.</p>
            </a>

            <a href="buscar.php" class="tarjeta">
                <h3>Buscar participantes</h3>
                <p>Encontrar participantes usando sus datos.</p>
            </a>

            <a href="subir_comprobante.php" class="tarjeta">
                <h3>Subir comprobante</h3>
                <p>Adjuntar un archivo como comprobante de pago.</p>
            </a>

            <a href="archivos.php" class="tarjeta">
                <h3>Ver comprobantes</h3>
                <p>Consultar los archivos que se han subido.</p>
            </a>

        </section>

    </main>
</body>
</html>
