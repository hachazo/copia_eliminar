<?php

/**
 * Endpoint AJAX: concluye una partida pendiente sin adivinar el número.
 *
 * Se usa desde la página inicial ("Concluir") y desde la pantalla de juego.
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

if (!$partida->estaPendiente()) {
    responder(['ok' => false, 'mensaje' => 'Esa partida ya estaba terminada.']);
}

$partida->concluir();

responder([
    'ok'         => true,
    'mensaje'    => 'Partida concluida.',
    'redireccion' => url('resultado.php?partida=' . $partida->getId()),
]);
