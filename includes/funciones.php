<?php

require_once __DIR__ . '/../config/config.php';

/**
 * Funciones de ayuda usadas por las páginas y por los endpoints AJAX.
 */

/**
 * Escapa un valor antes de imprimirlo en el HTML (protección contra XSS).
 */
function e(mixed $dato): string
{
    return htmlspecialchars((string) $dato, ENT_QUOTES, 'UTF-8');
}

/**
 * Construye una URL absoluta dentro de la aplicación.
 */
function url(string $ruta = ''): string
{
    return RUTA_BASE . '/' . ltrim($ruta, '/');
}

/**
 * Redirige a otra página de la aplicación y corta la ejecución.
 */
function redirigir(string $ruta): never
{
    header('Location: ' . url($ruta));
    exit;
}

/**
 * Devuelve la URL actual completa (para el formulario de "recordar usuario").
 */
function urlActual(): string
{
    return $_SERVER['REQUEST_URI'] ?? url('index.php');
}

// ---------------------------------------------------------------------------
//  Mensajes de una sola vez (mensaje "flash"): se guardan en la sesión y se
//  muestran en la página siguiente.
// ---------------------------------------------------------------------------

/**
 * @param string $tipo 'exito', 'error' o 'info'
 */
function guardarMensaje(string $tipo, string $texto): void
{
    $_SESSION['mensaje'] = ['tipo' => $tipo, 'texto' => $texto];
}

/**
 * @return array{tipo: string, texto: string}|null
 */
function obtenerMensaje(): ?array
{
    if (!isset($_SESSION['mensaje'])) {
        return null;
    }

    $mensaje = $_SESSION['mensaje'];
    unset($_SESSION['mensaje']);

    return $mensaje;
}

// ---------------------------------------------------------------------------
//  Token CSRF: se genera uno por sesión y se valida en cada formulario y
//  llamada AJAX, para que un tercero no pueda enviar solicitudes en nombre
//  del jugador.
// ---------------------------------------------------------------------------

function tokenCsrf(): string
{
    if (empty($_SESSION['token_csrf'])) {
        $_SESSION['token_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['token_csrf'];
}

/**
 * Compara el token recibido con el de la sesión de forma constante.
 */
function verificarCsrf(?string $token): bool
{
    return is_string($token)
        && !empty($_SESSION['token_csrf'])
        && hash_equals($_SESSION['token_csrf'], $token);
}

// ---------------------------------------------------------------------------
//  Formato de fechas y tiempos para mostrar en la interfaz.
// ---------------------------------------------------------------------------

/**
 * Muestra una fecha de la base (formato SQL) con el formato argentino.
 */
function formatearFecha(?string $fecha): string
{
    if ($fecha === null || $fecha === '') {
        return '—';
    }

    return date('d/m/Y H:i', strtotime($fecha));
}

/**
 * Muestra un tiempo en segundos como "3 min 25 s" (o "45 s" si es menos de un minuto).
 */
function formatearTiempo(int $segundos): string
{
    if ($segundos < 60) {
        return $segundos . ' s';
    }

    $minutos = intdiv($segundos, 60);
    $resto = $segundos % 60;

    return $minutos . ' min ' . str_pad((string) $resto, 2, '0', STR_PAD_LEFT) . ' s';
}

// ---------------------------------------------------------------------------
//  Cookie de "recordar usuario": guarda SOLO el nombre de usuario.
// ---------------------------------------------------------------------------

/**
 * Devuelve el nombre de usuario recordado (o cadena vacía).
 */
function usuarioRecordado(): string
{
    return isset($_COOKIE[COOKIE_USUARIO]) ? (string) $_COOKIE[COOKIE_USUARIO] : '';
}

/**
 * Guarda el nombre de usuario en la cookie para el próximo ingreso.
 */
function guardarUsuarioRecordado(string $nombreUsuario): void
{
    setcookie(COOKIE_USUARIO, $nombreUsuario, [
        'expires'  => time() + (COOKIE_USUARIO_DIAS * 24 * 60 * 60),
        'path'     => RUTA_BASE . '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

/**
 * Borra la cookie de "recordar usuario".
 */
function borrarUsuarioRecordado(): void
{
    setcookie(COOKIE_USUARIO, '', [
        'expires'  => time() - 3600,
        'path'     => RUTA_BASE . '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}
