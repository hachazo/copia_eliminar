<?php

/**
 * Endpoint AJAX: registra un intento del jugador.
 *
 * Responde con el resultado del intento y el estado actualizado de la partida,
 * para que la pantalla se actualice sin recargar la página.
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

if (empty($_SESSION['usuario_id'])) {
    responder(['ok' => false, 'mensaje' => 'Tenés que iniciar sesión para jugar.']);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    responder(['ok' => false, 'mensaje' => 'Método no permitido.']);
}

$token = $_POST['token_csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);

if (!verificarCsrf($token)) {
    responder(['ok' => false, 'mensaje' => 'La sesión venció. Recargá la página.']);
}

$idPartida = (int) ($_POST['id_partida'] ?? 0);

if ($idPartida <= 0) {
    responder(['ok' => false, 'mensaje' => 'La partida indicada no es válida.']);
}

$partida = Partida::buscarPorId($idPartida);

if ($partida === null || $partida->getIdUsuario() !== (int) $_SESSION['usuario_id']) {
    responder(['ok' => false, 'mensaje' => 'Esa partida no existe o no es tuya.']);
}

if ($partida->getEstado() !== Partida::ESTADO_EN_CURSO) {
    responder(['ok' => false, 'mensaje' => 'Esa partida no está en curso.']);
}

// Un valor que no sea un entero positivo no consume intento.
$numeroTexto = trim((string) ($_POST['numero'] ?? ''));
$error = Validador::enteroPositivo($numeroTexto);

if ($error !== null) {
    responder(['ok' => false, 'mensaje' => $error]);
}

$estado = $partida->registrarIntento((int) $numeroTexto);

// Mensaje para el jugador, según el resultado del intento.
if ($estado['acertaste']) {
    $mensaje = '¡Acertaste! El número X era ' . $estado['numero_secreto'] . '.';
} elseif ($estado['finalizada']) {
    $mensaje = 'Se agotaron tus ' . Partida::MAX_INTENTOS . ' intentos. El número X era '
        . $estado['numero_secreto'] . '.';
} else {
    $mensaje = 'No es ese número. Te quedan ' . $estado['intentos_restantes'] . ' intentos.';
}

$respuesta = [
    'ok'      => true,
    'mensaje' => $mensaje,
] + $estado;

if ($estado['finalizada']) {
    $respuesta['redireccion'] = url('resultado.php?partida=' . $partida->getId());
}

responder($respuesta);
