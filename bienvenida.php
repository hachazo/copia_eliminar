<?php

/**
 * Mensaje de bienvenida.
 *
 * Al iniciar sesión se muestra la fecha de la última partida del jugador y el
 * resultado (si adivinó o no el número). Si todavía no jugó ninguna vez, se
 * lo welcomes con un mensaje de primera vez.
 */

require_once __DIR__ . '/includes/control_sesion.php';

$ultimaPartida = Partida::ultimaTerminada($usuarioActual['id']);

$titulo = '¡Hola, ' . $usuarioActual['nombre_usuario'] . '!';

require_once __DIR__ . '/includes/cabecera.php';
?>

<div class="tarjeta ancho-limitado">
    <?php if ($ultimaPartida === null): ?>
        <h2>¡Bienvenido a Adivine el número!</h2>
        <p>
            Esta es tu <strong>primera vez</strong> en la aplicación: todavía no jugaste
            ninguna partida. Cuando quieras, iniciá una y tratá de adivinar el número
            que está pensando la computadora.
        </p>
        <p class="sin-dato">
            Tenés 12 oportunidades por partida y cuatro pistas que te van a ayudando
            a medida que pasan los intentos.
        </p>
    <?php else: ?>
        <h2>Tu última partida</h2>
        <p>
            Jugaste por última vez el
            <strong><?= e(formatearFecha($ultimaPartida->getFechaFin() ?? $ultimaPartida->getFechaInicio())) ?></strong>
            en el nivel <strong><?= e($ultimaPartida->getTextoNivel()) ?></strong>
            (<?= e($ultimaPartida->getRangoNivel()) ?>).
        </p>
        <p>
            <?php if ($ultimaPartida->gano()): ?>
                <span class="aviso aviso-exito" style="display:block;">
                    ¡Adivinaste el número! La partida duró <?= e(formatearTiempo($ultimaPartida->getTiempoSegundos())) ?>.
                </span>
            <?php else: ?>
                <span class="aviso aviso-error" style="display:block;">
                    No adivinaste el número en esa partida. Duró <?= e(formatearTiempo($ultimaPartida->getTiempoSegundos())) ?>.
                </span>
            <?php endif; ?>
        </p>
        <p class="sin-dato">¡Vamos a por otra partida!</p>
    <?php endif; ?>

    <div class="acciones">
        <a href="<?= e(url('inicio.php')) ?>" class="boton">Ir a mi página inicial</a>
        <a href="<?= e(url('nueva_partida.php')) ?>" class="boton boton-secundario">Jugar ahora</a>
    </div>
</div>

<?php require_once __DIR__ . '/includes/pie.php'; ?>
