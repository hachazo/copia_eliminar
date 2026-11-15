<?php

/**
 * Endpoint AJAX: interrumpe la partida en curso.
 *
 * La partida queda pausada en el servidor (con el mismo número secreto, las
 * mismas pistas y los mismos intentos) para poder retomarla más adelante.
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

// El jugador puede tener hasta 3 partidas interrumpidas al mismo tiempo.
$interrumpidas = Partida::contarInterrumpidas((int) $_SESSION['usuario_id']);

if ($interrumpidas >= 3) {
    responder([
        'ok'      => false,
        'mensaje' => 'Ya tenés ' . $interrumpidas . ' partidas interrumpidas (el máximo es 3). '
            . 'Retomá o concluí alguna de ellas para poder interrumpir otra.',
    ]);
}

$partida->interrumpir();

responder([
    'ok'          => true,
    'mensaje'     => 'Partida interrumpida. Podés retomarla cuando quieras desde la página inicial.',
    'redireccion' => url('inicio.php'),
]);
