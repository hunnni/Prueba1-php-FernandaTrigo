<?php
session_start();

header("Content-Type: application/json; charset=UTF-8");

$metodo = $_SERVER["REQUEST_METHOD"];
$accion = $_GET["accion"] ?? "";


$archivoParticipantes = __DIR__ . "/participantes.json";
$archivoPremios = __DIR__ . "/premios.json";

function responder($codigo, $datos)
{
    http_response_code($codigo);
    echo json_encode(
        $datos,
        JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
    );
    exit;
}

function leerJSON($archivo)
{
    if (!file_exists($archivo)) {
        return [];
    }

    $contenido = file_get_contents($archivo);
    $datos = json_decode($contenido, true);

    return is_array($datos) ? $datos : [];
}

function guardarJSON($archivo, $datos)
{
    $resultado = file_put_contents(
        $archivo,
        json_encode(
            $datos,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
        ),
        LOCK_EX
    );

    return $resultado !== false;
}

if ($accion === "login" && $metodo === "POST") {
    $usuario = $_POST["usuario"] ?? "";
    $pass = $_POST["pass"] ?? "";

    if ($usuario === "userupla" && $pass === "upla123") {
        session_regenerate_id(true);
        $_SESSION["autenticado"] = true;

        responder(200, [
            "mensaje" => "Sesion iniciada correctamente"
        ]);
    }

    responder(401, [
        "error" => "Usuario o contrasena incorrectos"
    ]);
}

if ($accion === "logout" && $metodo === "GET") {
    $_SESSION = [];

    if (ini_get("session.use_cookies")) {
        $parametros = session_get_cookie_params();

        setcookie(
            session_name(),
            "",
            time() - 42000,
            $parametros["path"],
            $parametros["domain"],
            $parametros["secure"],
            $parametros["httponly"]
        );
    }

    session_destroy();

    responder(200, [
        "mensaje" => "Sesion cerrada correctamente"
    ]);
}

if (empty($_SESSION["autenticado"])) {
    responder(401, [
        "error" => "Debes iniciar sesion primero"
    ]);
}

if ($accion === "participantes" && $metodo === "GET") {
    $participantes = leerJSON($archivoParticipantes);

    responder(200, $participantes);
}

if ($accion === "premios" && $metodo === "GET") {
    $premios = leerJSON($archivoPremios);

    responder(200, $premios);
}

if ($accion === "agregar" && $metodo === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    $apellido = trim($_POST["apellido"] ?? "");
    $numeroRifa = $_POST["numero_rifa"] ?? "";

    if ($nombre === "" || $apellido === "" || $numeroRifa === "") {
        responder(400, [
            "error" => "Debes enviar nombre, apellido y numero_rifa"
        ]);
    }

    if (!filter_var($numeroRifa, FILTER_VALIDATE_INT)
        || (int)$numeroRifa < 1) {
        responder(400, [
            "error" => "El numero de rifa debe ser un entero positivo"
        ]);
    }

    $participantes = leerJSON($archivoParticipantes);

    
    foreach ($participantes as $participante) {
        if ((int)$participante["numero_rifa"] === (int)$numeroRifa) {
            responder(409, [
                "error" => "Ese numero de rifa ya esta registrado"
            ]);
        }
    }

    $ids = array_column($participantes, "id");
    $nuevoId = empty($ids) ? 1 : max($ids) + 1;

    $nuevoParticipante = [
        "id" => $nuevoId,
        "nombre" => $nombre,
        "apellido" => $apellido,
        "numero_rifa" => (int)$numeroRifa
    ];

    $participantes[] = $nuevoParticipante;

    if (!guardarJSON($archivoParticipantes, $participantes)) {
        responder(500, [
            "error" => "No se pudieron guardar los datos"
        ]);
    }

    responder(201, [
        "mensaje" => "Participante registrado correctamente",
        "participante" => $nuevoParticipante
    ]);
}

if ($accion === "actualizar" && $metodo === "POST") {
    $id = filter_var(
        $_POST["id"] ?? null,
        FILTER_VALIDATE_INT

    );

    if ($id === false || $id === null || $id < 1) {
        responder(400, [
            "error" => "Debes enviar un ID valido"
        ]);
        
    }

    

    $participantes = leerJSON($archivoParticipantes);
    $encontrado = false;

    foreach ($participantes as &$participante) {
        if ((int)$participante["id"] === $id) {
            $nombre = trim($_POST["nombre"] ?? $participante["nombre"]);
            $apellido = trim($_POST["apellido"] ?? $participante["apellido"]);
            $numeroRifa = $_POST["numero_rifa"] ?? $participante["numero_rifa"];

            if ($nombre === "" || $apellido === "") {
                unset($participante);
                responder(400, [
                    "error" => "Nombre y apellido no pueden estar vacios"
                ]);
            }

            if (!filter_var($numeroRifa, FILTER_VALIDATE_INT)
                || (int)$numeroRifa < 1) {
                unset($participante);
                responder(400, [
                    "error" => "El numero de rifa debe ser un entero positivo"
                ]);
            }

            foreach ($participantes as $otro) {
                if ((int)$otro["id"] !== $id
                    && (int)$otro["numero_rifa"] === (int)$numeroRifa) {
                    unset($participante);
                    responder(409, [
                        "error" => "Ese numero de rifa ya esta registrado"
                    ]);
                }
            }

            $participante["nombre"] = $nombre;
            $participante["apellido"] = $apellido;
            $participante["numero_rifa"] = (int)$numeroRifa;

            $encontrado = true;
            break;
        }
    }
    unset($participante);

    if (!$encontrado) {
        responder(404, [
            "error" => "Participante no encontrado"
        ]);
    }

    if (!guardarJSON($archivoParticipantes, $participantes)) {
        responder(500, [
            "error" => "No se pudieron guardar los cambios"
        ]);
    }

    responder(200, [
        "mensaje" => "Participante actualizado correctamente"
    ]);
}

if ($accion === "eliminar" && $metodo === "GET") {
    $id = filter_var(
        $_GET["id"] ?? null,
        FILTER_VALIDATE_INT
    );

    if ($id === false || $id === null || $id < 1) {
        responder(400, [
            "error" => "Debes enviar un ID valido"
        ]);
    }

    $participantes = leerJSON($archivoParticipantes);
    $cantidadAntes = count($participantes);

    $participantes = array_values(array_filter(
        $participantes,
        function ($participante) use ($id) {
            return (int)$participante["id"] !== $id;
        }
    ));

    if (count($participantes) === $cantidadAntes) {
        responder(404, [
            "error" => "Participante no encontrado"
        ]);
    }

    if (!guardarJSON($archivoParticipantes, $participantes)) {
        responder(500, [
            "error" => "No se pudo eliminar el participante"
        ]);
    }

    responder(200, [
        "mensaje" => "Participante eliminado correctamente"
    ]);
}

responder(404, [
    "error" => "Accion o metodo no valido"
]);
