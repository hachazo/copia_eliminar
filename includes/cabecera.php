<?php

/**
 * Encabezado común de todas las páginas: <head>, barra de navegación y
 * mensajes de aviso de la página anterior.
 *
 * La página que lo incluye puede definir $titulo y $subtitulo.
 */

require_once __DIR__ . '/inicializar.php';

$titulo    = $titulo ?? NOMBRE_APP;
$subtitulo = $subtitulo ?? '';
$mensaje   = obtenerMensaje();
$haySesion = !empty($_SESSION['usuario_id']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= e(tokenCsrf()) ?>">
    <title><?= e($titulo) ?> · <?= e(NOMBRE_APP) ?></title>
    <link rel="stylesheet" href="<?= e(url('css/estilos.css')) ?>">
</head>
<body>
<header class="cabecera">
    <div class="contenedor cabecera-contenido">
        <a class="marca" href="<?= e(url($haySesion ? 'inicio.php' : 'index.php')) ?>">
            <?= e(NOMBRE_APP) ?>
        </a>

        <?php if ($haySesion): ?>
            <nav class="navegacion" aria-label="Menú principal">
                <a href="<?= e(url('inicio.php')) ?>">Inicio</a>
                <a href="<?= e(url('nueva_partida.php')) ?>">Nueva partida</a>
                <a href="<?= e(url('logout.php')) ?>">Cerrar sesión</a>
            </nav>
            <span class="usuario-actual"><?= e($_SESSION['usuario_nombre']) ?></span>
        <?php endif; ?>
    </div>
</header>

<main class="contenedor">
    <?php if ($mensaje !== null): ?>
        <div class="aviso aviso-<?= e($mensaje['tipo']) ?>" role="alert">
            <?= e($mensaje['texto']) ?>
        </div>
    <?php endif; ?>

    <?php if ($subtitulo !== ''): ?>
        <h1 class="titulo-pagina"><?= e($titulo) ?></h1>
        <p class="subtitulo"><?= e($subtitulo) ?></p>
    <?php else: ?>
        <h1 class="titulo-pagina"><?= e($titulo) ?></h1>
    <?php endif; ?>
