<?php

/**
 * Control de acceso a las páginas privadas.
 *
 * Se incluye al principio de cada página que necesita que haya un jugador
 * con sesión iniciada. Si no la hay, el visitante es enviado al inicio de
 * sesión.
 */

require_once __DIR__ . '/inicializar.php';

if (empty($_SESSION['usuario_id'])) {
    guardarMensaje('info', 'Tenés que iniciar sesión para poder jugar.');
    redirigir('index.php');
}

// Datos del jugador con la sesión iniciada, disponibles en todas las páginas.
$usuarioActual = [
    'id'             => (int) $_SESSION['usuario_id'],
    'nombre_usuario' => (string) $_SESSION['usuario_nombre'],
];

// Las partidas que pasaron los 10 días sin actividad se dan por perdidas.
// La verificación se hace al cargar cualquier página privada, así que no hace
// falta ninguna tarea programada en el servidor.
$partidasVencidas = Partida::vencerVencidas($usuarioActual['id']);

if ($partidasVencidas > 0) {
    guardarMensaje(
        'info',
        $partidasVencidas === 1
            ? 'Una de tus partidas se dio por perdida: pasaron más de '
                . Partida::DIAS_VENCIMIENTO . ' días desde tu última actividad en ella.'
            : $partidasVencidas . ' de tus partidas se dieron por perdidas: pasaron más de '
                . Partida::DIAS_VENCIMIENTO . ' días desde tu última actividad en ellas.'
    );
}
