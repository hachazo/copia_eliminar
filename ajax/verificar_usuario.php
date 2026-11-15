<?php

/**
 * Endpoint AJAX: verifica si un nombre de usuario está disponible.
 *
 * Se usa desde el formulario de registro mientras el jugador escribe.
 * Responde siempre en formato JSON.
 */

require_once __DIR__ . '/../includes/inicializar.php';

header('Content-Type: application/json; charset=utf-8');

/**
 * Devuelve la respuesta JSON y termina la ejecución.
 *
 * @param array<string, mixed> $datos
 */
function responder(array $datos): never
{
    echo json_encode($datos, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(['disponible' => false, 'mensaje' => 'Método no permitido.']);
}

// El token CSRF puede venir en el formulario o en la cabecera de la petición.
$token = $_POST['token_csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);

if (!verificarCsrf($token)) {
    responder(['disponible' => false, 'mensaje' => 'La sesión venció. Recargá la página.']);
}

$nombreUsuario = trim((string) ($_POST['nombre_usuario'] ?? ''));
$error = Validador::nombreUsuario($nombreUsuario);

if ($error !== null) {
    responder(['disponible' => false, 'mensaje' => $error]);
}

if (Usuario::existeNombre($nombreUsuario)) {
    responder(['disponible' => false, 'mensaje' => 'Ese nombre de usuario ya está en uso.']);
}

responder(['disponible' => true, 'mensaje' => 'Ese nombre de usuario está disponible.']);
