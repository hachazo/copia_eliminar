<?php

/**
 * Cierre de sesión.
 *
 * Se destruyen los datos de la sesión del jugador. La cookie de "recordar
 * usuario" se conserva a propósito: guarda solo el nombre de usuario para que
 * el próximo ingreso pida únicamente la contraseña.
 */

require_once __DIR__ . '/includes/inicializar.php';

$_SESSION = [];

if (ini_get('session.use_cookies')) {
    $parametros = session_get_cookie_params();
    setcookie(
        session_name(),
        '',
        time() - 42000,
        $parametros['path'],
        $parametros['domain'],
        $parametros['secure'],
        $parametros['httponly']
    );
}

session_destroy();

redirigir('index.php?despedida=1');
