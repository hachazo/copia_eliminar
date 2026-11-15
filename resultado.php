<?php

/**
 * Resultado de la partida.
 *
 * Informa el resultado del juego, el tiempo que duró y el número X cuando el
 * jugador no lo adivinó. Además muestra el ranking de los jugadores que
 * acertaron en el mismo nivel de dificultad.
 */

require_once __DIR__ . '/includes/control_sesion.php';

$idUsuario = $usuarioActual['id'];
$idPartida = (int) ($_GET['partida'] ?? 0);

$partida = Partida::buscarPorId($idPartida);

if ($partida === null || $partida->getIdUsuario() !== $idUsuario) {
    guardarMensaje('error', 'Esa partida no existe o no es tuya.');
    redirigir('inicio.php');
}

$ranking = Ranking::porNivel($partida->getNivel(), $idUsuario);
$intentos = Intento::contarPorPartida($idPartida);

$titulo = 'Resultado de la partida';
$subtitulo = 'Partida de nivel ' . $partida->getTextoNivel()
    . ' (' . $partida->getRangoNivel() . ')';

require_once __DIR__ . '/includes/cabecera.php';
?>

<!-- Resultado -->
<div class="tarjeta">
    <?php if ($partida->gano()): ?>
        <h2 class="marcador acierto">¡Adivinaste el número!</h2>
        <p>
            El número X era <strong><?= e($partida->getNumeroSecreto()) ?></strong> y lo
            adivinaste en el intento <strong><?= e($intentos) ?></strong> de
            <?= e(Partida::MAX_INTENTOS) ?>.
        </p>
    <?php elseif ($partida->getResultado() === 'vencida'): ?>
        <h2 class="marcador fallo">La partida se dio por perdida</h2>
        <p>
            Pasaron más de <?= e(Partida::DIAS_VENCIMIENTO) ?> días desde tu última
            actividad en esta partida, así que se dio por perdida y ya no se puede
            continuar. El número X era <strong><?= e($partida->getNumeroSecreto()) ?></strong>.
        </p>
    <?php else: ?>
        <h2 class="marcador fallo">No adivinaste el número</h2>
        <p>
            El número X era <strong><?= e($partida->getNumeroSecreto()) ?></strong>.
            Agotaste tus <?= e(Partida::MAX_INTENTOS) ?> oportunidades.
        </p>
    <?php endif; ?>

    <div class="dato-partida">
        <div class="dato">
            <span class="valor"><?= e(formatearTiempo($partida->getTiempoSegundos())) ?></span>
            <span class="etiqueta">Duración de la partida</span>
        </div>
        <div class="dato">
            <span class="valor"><?= e($intentos) ?></span>
            <span class="etiqueta">Intentos realizados</span>
        </div>
        <div class="dato">
            <span class="valor"><?= e($partida->getTextoNivel()) ?></span>
            <span class="etiqueta">Nivel</span>
        </div>
        <div class="dato">
            <span class="valor" style="font-size:1rem;">
                <?= e(formatearFecha($partida->getFechaFin() ?? $partida->getFechaInicio())) ?>
            </span>
            <span class="etiqueta">Fecha</span>
        </div>
    </div>

    <div class="acciones">
        <a href="<?= e(url('inicio.php')) ?>" class="boton">Volver a mi página inicial</a>
        <a href="<?= e(url('nueva_partida.php')) ?>" class="boton boton-secundario">Jugar otra partida</a>
    </div>
</div>

<!-- Ranking del nivel -->
<div class="tarjeta">
    <h2>Ranking del nivel <?= e($partida->getTextoNivel()) ?></h2>

    <?php if ($ranking === []): ?>
        <p class="sin-dato">
            Todavía no hay jugadores que hayan adivinado un número en este nivel.
            ¡Sé el primero en aparecer en el ranking!
        </p>
    <?php else: ?>
        <p class="sin-dato">
            Jugadores que adivinaron el número en este nivel, ordenados de menor a mayor
            tiempo (el más rápido primero).
        </p>

        <div class="tabla-envoltura">
            <table>
                <thead>
                    <tr>
                        <th>Puesto</th>
                        <th>Jugador</th>
                        <th>Mejor tiempo</th>
                        <th>Partidas ganadas</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($ranking as $fila): ?>
                    <tr class="<?= $fila['es_el_jugador'] ? 'fila-actual' : '' ?>">
                        <td><?= e($fila['puesto']) ?></td>
                        <td>
                            <?= e($fila['nombre_usuario']) ?>
                            <?php if ($fila['es_el_jugador']): ?>
                                <span class="sin-dato">(vos)</span>
                            <?php endif; ?>
                        </td>
                        <td><?= e(formatearTiempo($fila['mejor_tiempo'])) ?></td>
                        <td><?= e($fila['partidas_ganadas']) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php require_once __DIR__ . '/includes/pie.php'; ?>
