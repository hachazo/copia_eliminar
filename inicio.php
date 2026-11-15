<?php

/**
 * Página inicial del jugador.
 *
 * Desde acá se puede:
 *   - iniciar una nueva partida,
 *   - retomar, continuar o concluir una partida que todavía no terminó,
 *   - ver las estadísticas personales,
 *   - cerrar sesión.
 */

require_once __DIR__ . '/includes/control_sesion.php';

$idUsuario = $usuarioActual['id'];

$pendientes = Partida::pendientesPorUsuario($idUsuario);
$estadisticas = Estadisticas::porUsuario($idUsuario);
$interrumpidas = Partida::contarInterrumpidas($idUsuario);

$titulo = 'Mi página inicial';
$subtitulo = 'Hola ' . $usuarioActual['nombre_usuario'] . ', ¿qué querés hacer?';

require_once __DIR__ . '/includes/cabecera.php';
?>

<!-- 1. Nueva partida -->
<div class="tarjeta">
    <h2>Nueva partida</h2>
    <p>
        Elegí el nivel de dificultad y tratá de adivinar el número X que está pensando
        la computadora. Tenés 12 oportunidades y cuatro pistas para ayudarte.
    </p>
    <div class="acciones">
        <a href="<?= e(url('nueva_partida.php')) ?>" class="boton">Iniciar una nueva partida</a>
        <a href="<?= e(url('logout.php')) ?>" class="boton boton-secundario">Cerrar sesión</a>
    </div>
</div>

<!-- 2. Partidas pendientes -->
<div class="tarjeta">
    <h2>Partidas pendientes</h2>

    <?php if ($interrumpidas >= 3): ?>
        <div class="aviso aviso-info" role="alert">
            Tenés <?= e($interrumpidas) ?> partidas interrumpidas, que es el máximo permitido.
            Retomá o concluí alguna de ellas para poder interrumpir otra.
        </div>
    <?php endif; ?>

    <?php if ($pendientes === []): ?>
        <p class="sin-dato">No tenés partidas pendientes. ¡Podés iniciar una nueva!</p>
    <?php else: ?>
        <p>
            <?= count($pendientes) ?>
            partida<?= count($pendientes) === 1 ? '' : 's' ?> pendiente<?= count($pendientes) === 1 ? '' : 's' ?>.
            Podés retomarlas donde las dejaste o concluirlas.
        </p>

        <div class="tabla-envoltura">
            <table>
                <thead>
                    <tr>
                        <th>Nivel</th>
                        <th>Empezó</th>
                        <th>Última actividad</th>
                        <th>Intentos</th>
                        <th>Tiempo</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($pendientes as $partida): ?>
                    <?php $intentos = Intento::contarPorPartida($partida->getId()); ?>
                    <tr>
                        <td>
                            <?= e($partida->getTextoNivel()) ?>
                            <br><small class="sin-dato"><?= e($partida->getRangoNivel()) ?></small>
                        </td>
                        <td><?= e(formatearFecha($partida->getFechaInicio())) ?></td>
                        <td><?= e(formatearFecha($partida->getFechaUltimaActividad())) ?></td>
                        <td><?= e($intentos) ?> de <?= e(Partida::MAX_INTENTOS) ?></td>
                        <td><?= e(formatearTiempo($partida->getTiempoSegundos())) ?></td>
                        <td>
                            <?php if ($partida->getEstado() === Partida::ESTADO_EN_CURSO): ?>
                                <span class="etiqueta-estado">En curso</span>
                            <?php else: ?>
                                <span class="etiqueta-estado">Interrumpida</span>
                            <?php endif; ?>
                        </td>
                        <td class="acciones" style="margin-top:0;">
                            <a href="<?= e(url('jugar.php?partida=' . $partida->getId())) ?>" class="boton">
                                <?= $partida->getEstado() === Partida::ESTADO_EN_CURSO ? 'Continuar' : 'Retomar' ?>
                            </a>
                            <button type="button"
                                    class="boton boton-peligro"
                                    data-partida="<?= e($partida->getId()) ?>">
                                Concluir
                            </button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<!-- 3. Estadísticas personales -->
<div class="tarjeta">
    <h2>Mis estadísticas</h2>

    <div class="tabla-envoltura">
        <table>
            <thead>
                <tr>
                    <th>Nivel</th>
                    <th>Rango de números</th>
                    <th>Partidas jugadas</th>
                    <th>Partidas ganadas</th>
                    <th>Tiempo mínimo</th>
                    <th>Tiempo máximo</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($estadisticas as $datos): ?>
                <tr>
                    <td><?= e($datos['texto']) ?></td>
                    <td><?= e($datos['rango']) ?></td>
                    <td><?= e($datos['partidas_jugadas']) ?></td>
                    <td><?= e($datos['partidas_ganadas']) ?></td>
                    <td>
                        <?= $datos['tiempo_minimo'] === null
                            ? '<span class="sin-dato">—</span>'
                            : e(formatearTiempo($datos['tiempo_minimo'])) ?>
                    </td>
                    <td>
                        <?= $datos['tiempo_maximo'] === null
                            ? '<span class="sin-dato">—</span>'
                            : e(formatearTiempo($datos['tiempo_maximo'])) ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <p class="sin-dato" style="margin-top:.8rem;">
        Los tiempos mínimo y máximo son los que tardaste en <strong>adivinar</strong> un número
        en ese nivel. Si todavía no ganaste ninguna partida, no hay tiempos para mostrar.
    </p>
</div>

<script src="<?= e(url('js/inicio.js')) ?>"></script>
<?php require_once __DIR__ . '/includes/pie.php'; ?>
