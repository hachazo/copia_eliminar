<?php

/**
 * Elección del nivel de dificultad e inicio de una partida nueva.
 *
 * El número secreto X se genera en el servidor (dentro de la clase Partida)
 * y nunca se envía al navegador.
 */

require_once __DIR__ . '/includes/control_sesion.php';

$idUsuario = $usuarioActual['id'];

// Solo puede haber una partida en curso por jugador.
$partidaEnCurso = Partida::enCursoPorUsuario($idUsuario);
$interrumpidas = Partida::contarInterrumpidas($idUsuario);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verificarCsrf($_POST['token_csrf'] ?? null)) {
        $error = 'La sesión venció. Volvé a intentar.';
    } elseif ($partidaEnCurso !== null) {
        $error = 'Ya tenés una partida en curso. Concluila o continuá antes de empezar otra.';
    } else {
        $nivel = (string) ($_POST['nivel'] ?? '');

        if (!isset(Partida::NIVELES[$nivel])) {
            $error = 'Elegí un nivel de dificultad.';
        } else {
            $partida = Partida::crear($idUsuario, $nivel);
            redirigir('jugar.php?partida=' . $partida->getId());
        }
    }
}

$titulo = 'Nueva partida';
$subtitulo = 'Elegí el nivel de dificultad del número que tenés que adivinar.';

require_once __DIR__ . '/includes/cabecera.php';
?>

<?php if ($error !== ''): ?>
    <div class="aviso aviso-error" role="alert"><?= e($error) ?></div>
<?php endif; ?>

<?php if ($partidaEnCurso !== null): ?>
    <div class="tarjeta">
        <h2>Tenés una partida en curso</h2>
        <p>
            La empezaste el <?= e(formatearFecha($partidaEnCurso->getFechaInicio())) ?> en el nivel
            <strong><?= e($partidaEnCurso->getTextoNivel()) ?></strong>, con
            <?= e(Intento::contarPorPartida($partidaEnCurso->getId())) ?> de
            <?= e(Partida::MAX_INTENTOS) ?> intentos usados.
        </p>
        <div class="acciones">
            <a href="<?= e(url('jugar.php?partida=' . $partidaEnCurso->getId())) ?>" class="boton">
                Continuar esa partida
            </a>
            <a href="<?= e(url('inicio.php')) ?>" class="boton boton-secundario">Volver al inicio</a>
        </div>
    </div>
<?php endif; ?>

<?php if ($interrumpidas >= 3): ?>
    <div class="aviso aviso-info" role="alert">
        Tenés <?= e($interrumpidas) ?> partidas interrumpidas, que es el máximo permitido.
        Podés empezar esta partida, pero no vas a poder interrumpirla hasta que retomes
        o concluyas alguna de las anteriores.
    </div>
<?php endif; ?>

<div class="tarjeta">
    <h2>Nivel de dificultad</h2>

    <form method="post" action="<?= e(url('nueva_partida.php')) ?>">
        <input type="hidden" name="token_csrf" value="<?= e(tokenCsrf()) ?>">

        <div class="rejilla rejilla-3">
            <?php foreach (Partida::NIVELES as $clave => $nivel): ?>
                <label class="nivel">
                    <input type="radio" name="nivel" value="<?= e($clave) ?>"
                        <?= $clave === 'bajo' ? 'checked' : '' ?>>
                    <strong><?= e($nivel['texto']) ?></strong>
                    <span class="rango">
                        Números entre <?= e($nivel['minimo']) ?> y <?= e($nivel['maximo']) ?>
                    </span>
                </label>
            <?php endforeach; ?>
        </div>

        <div class="acciones">
            <button type="submit" class="boton" <?= $partidaEnCurso !== null ? 'disabled' : '' ?>>
                Empezar a jugar
            </button>
            <a href="<?= e(url('inicio.php')) ?>" class="boton boton-secundario">Volver al inicio</a>
        </div>
    </form>
</div>

<div class="tarjeta">
    <h2>Reglas de la partida</h2>
    <ul>
        <li>La computadora piensa un número <strong>X</strong> dentro del rango del nivel elegido.</li>
        <li>Tenés <strong><?= e(Partida::MAX_INTENTOS) ?> oportunidades</strong> para adivinarlo.</li>
        <li>Arrancás con una pista: el rango dentro del que está el número.</li>
        <li>Si no acertás en los primeros intentos vas recibiendo más pistas.</li>
        <li>Podés <strong>interrumpir</strong> la partida y retomarla más adelante, en el mismo estado.</li>
    </ul>
</div>

<?php require_once __DIR__ . '/includes/pie.php'; ?>
