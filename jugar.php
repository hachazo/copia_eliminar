<?php

/**
 * Pantalla de juego.
 *
 * El número secreto X no aparece en esta página: el jugador solo ve el rango
 * y las pistas que ya recibió. Cada intento se manda por AJAX, así que la
 * página nunca se recarga.
 */

require_once __DIR__ . '/includes/control_sesion.php';

$idUsuario = $usuarioActual['id'];
$idPartida = (int) ($_GET['partida'] ?? 0);

$partida = Partida::buscarPorId($idPartida);

if ($partida === null || $partida->getIdUsuario() !== $idUsuario) {
    guardarMensaje('error', 'Esa partida no existe o no es tuya.');
    redirigir('inicio.php');
}

// Si la partida ya terminó, se muestra la pantalla de resultado.
if (in_array($partida->getEstado(), [Partida::ESTADO_FINALIZADA, Partida::ESTADO_PERDIDA], true)) {
    redirigir('resultado.php?partida=' . $idPartida);
}

// Solo puede haber una partida en curso por jugador: no se retoma una
// interrumpida si ya hay otra en curso.
if ($partida->getEstado() === Partida::ESTADO_INTERRUMPIDA) {
    $otraEnCurso = Partida::enCursoPorUsuario($idUsuario);

    if ($otraEnCurso !== null) {
        guardarMensaje(
            'info',
            'Ya tenés una partida en curso. Concluila o interrumpila antes de retomar esta.'
        );
        redirigir('inicio.php');
    }
}

// Prepara la partida: si estaba interrumpida la retoma y ajusta el reloj.
$partida->prepararParaJugar();

$estado = $partida->estadoJuego();

$titulo = 'Partida nivel ' . $partida->getTextoNivel();
$subtitulo = 'Adiviná el número X. Tenés ' . Partida::MAX_INTENTOS . ' oportunidades.';

require_once __DIR__ . '/includes/cabecera.php';
?>

<div class="columnas-juego">

    <!-- Panel izquierdo: los datos de la partida y el formulario de intento -->
    <div class="tarjeta">
        <h2>Tu partida</h2>

        <div class="dato-partida">
            <div class="dato">
                <span class="valor" id="intentos-realizados"><?= e($estado['intentos_realizados']) ?></span>
                <span class="etiqueta">Intentos realizados</span>
            </div>
            <div class="dato">
                <span class="valor" id="intentos-restantes"><?= e($estado['intentos_restantes']) ?></span>
                <span class="etiqueta">Intentos restantes</span>
            </div>
            <div class="dato">
                <span class="valor"><?= e(Partida::MAX_INTENTOS) ?></span>
                <span class="etiqueta">Oportunidades</span>
            </div>
        </div>

        <div id="mensaje-juego" class="aviso aviso-info" role="status">
            ¡Adiviná el número! Escribí un número y presioná el botón.
        </div>

        <form id="form-intento" data-partida="<?= e($partida->getId()) ?>" novalidate>
            <div class="campo">
                <label for="numero">Número que arriesgás</label>
                <input type="number" id="numero" name="numero" min="1" step="1"
                       inputmode="numeric" placeholder="Por ejemplo, 1234" required>
                <span class="ayuda">Tiene que ser un número entero mayor que cero.</span>
            </div>

            <div class="acciones">
                <button type="submit" class="boton" id="boton-adivinar">Adivinar</button>
                <button type="button" class="boton boton-secundario" id="boton-interrumpir">
                    Interrumpir la partida
                </button>
                <a href="<?= e(url('inicio.php')) ?>" class="boton boton-secundario">Volver al inicio</a>
            </div>
        </form>

        <h3 style="margin-top:1.6rem;">Números que ya arriesgaste</h3>
        <ul class="lista-numeros" id="numeros-arriesgados">
            <?php foreach ($estado['numeros_arriesgados'] as $numero): ?>
                <li><?= e($numero) ?></li>
            <?php endforeach; ?>
        </ul>
        <p class="sin-dato" id="sin-numeros"
            <?= $estado['numeros_arriesgados'] === [] ? '' : 'style="display:none;"' ?>>
            Todavía no arriesgaste ningún número.
        </p>
    </div>

    <!-- Panel derecho: todas las pistas recibidas -->
    <div class="tarjeta">
        <h2>Pistas</h2>
        <ul class="lista-pistas" id="lista-pistas">
            <?php foreach ($estado['pistas'] as $pista): ?>
                <li>
                    <span class="pista-titulo">Pista <?= e($pista['numero']) ?>: <?= e($pista['titulo']) ?></span><br>
                    <?= e($pista['texto']) ?>
                </li>
            <?php endforeach; ?>
        </ul>
        <p class="sin-dato" id="sin-pistas"
           style="margin-top:.8rem;<?= $estado['pistas'] === [] ? '' : ' display:none;' ?>">
            Vas a recibir más pistas a medida que pasan los intentos fallados.
        </p>
    </div>

</div>

<script src="<?= e(url('js/juego.js')) ?>"></script>
<?php require_once __DIR__ . '/includes/pie.php'; ?>
