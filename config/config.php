<?php
/**
 * Configuración general del proyecto "Adivine el número".
 *
 * Los valores de conexión corresponden a los que trae XAMPP por defecto
 * (servidor localhost, usuario root y sin contraseña). Si en tu equipo
 * la contraseña de root no está vacía, cambiala acá solamente.
 */

// ---------------------------------------------------------------------------
//  Base de datos
// ---------------------------------------------------------------------------
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'adivine_williams');
define('DB_PUERTO', 3306);
define('DB_CHARSET', 'utf8mb4');

// ---------------------------------------------------------------------------
//  Aplicación
// ---------------------------------------------------------------------------
define('NOMBRE_APP', 'Adivine el número');

/**
 * Carpeta del proyecto dentro de htdocs (http://localhost/adivine/).
 * Si se renombra la carpeta del proyecto, hay que cambiar esta constante.
 */
define('RUTA_BASE', '/adivine');

// ---------------------------------------------------------------------------
//  Zona horaria: se fija en el servidor para que las fechas de la base y las
//  de PHP sean siempre la misma (la cátedra usa horario de San Juan).
// ---------------------------------------------------------------------------
define('ZONA_HORARIA', 'America/Argentina/Buenos_Aires');
date_default_timezone_set(ZONA_HORARIA);

// ---------------------------------------------------------------------------
//  Cookie de "recordar usuario": guarda SOLO el nombre de usuario,
//  nunca la contraseña.
// ---------------------------------------------------------------------------
define('COOKIE_USUARIO', 'adivine_usuario');
define('COOKIE_USUARIO_DIAS', 30);
