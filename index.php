<?php

/**
 * Inicio de sesión.
 *
 * Si el jugador ya tiene sesión abierta se lo manda a la bienvenida.
 * Incluye la opción "Recordar usuario": guarda SOLO el nombre de usuario en
 * una cookie, para que la próxima vez solamente haya que escribir la contraseña.
 */

require_once __DIR__ . '/includes/inicializar.php';

if (!empty($_SESSION['usuario_id'])) {
    redirigir('bienvenida.php');
}

// Permite usar otra cuenta: borra la cookie del usuario recordado.
if (isset($_GET['olvidar'])) {
    borrarUsuarioRecordado();
    redirigir('index.php');
}

$error = '';
$recordado = usuarioRecordado();
$nombreUsuario = $recordado;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verificarCsrf($_POST['token_csrf'] ?? null)) {
        $error = 'La sesión venció. Volvé a intentar.';
    } else {
        $nombreUsuario = trim((string) ($_POST['nombre_usuario'] ?? ''));
        $clave = (string) ($_POST['clave'] ?? '');

        if ($nombreUsuario === '' || $clave === '') {
            $error = 'Ingresá tu nombre de usuario y tu contraseña.';
        } else {
            $usuario = Usuario::autenticar($nombreUsuario, $clave);

            if ($usuario === null) {
                $error = 'El nombre de usuario o la contraseña no son correctos.';
                // No se muestra en qué dato se equivocó, por seguridad.
                $nombreUsuario = $recordado;
            } else {
                // Se renueva el identificador de sesión para evitar el secuestro de sesión.
                session_regenerate_id(true);

                $_SESSION['usuario_id'] = $usuario->getId();
                $_SESSION['usuario_nombre'] = $usuario->getNombreUsuario();
                $_SESSION['token_csrf'] = bin2hex(random_bytes(32));

                if (!empty($_POST['recordar'])) {
                    guardarUsuarioRecordado($usuario->getNombreUsuario());
                } else {
                    borrarUsuarioRecordado();
                }

                // Se actualizan las partidas vencidas antes de mostrar la bienvenida.
                Partida::vencerVencidas($usuario->getId());

                redirigir('bienvenida.php');
            }
        }
    }
}

$titulo = 'Iniciar sesión';
$subtitulo = 'Ingresá con tu nombre de usuario y tu contraseña para jugar.';

require_once __DIR__ . '/includes/cabecera.php';
?>

<?php if (isset($_GET['despedida'])): ?>
    <div class="aviso aviso-info" role="alert">Cerraste sesión correctamente.</div>
<?php endif; ?>

<?php if ($error !== ''): ?>
    <div class="aviso aviso-error" role="alert"><?= e($error) ?></div>
<?php endif; ?>

<div class="tarjeta ancho-limitado">
    <form method="post" action="<?= e(url('index.php')) ?>" novalidate>
        <input type="hidden" name="token_csrf" value="<?= e(tokenCsrf()) ?>">

        <div class="campo">
            <label for="nombre_usuario">Nombre de usuario</label>
            <?php if ($recordado !== ''): ?>
                <input type="text" id="nombre_usuario" name="nombre_usuario"
                       value="<?= e($recordado) ?>" readonly>
                <span class="ayuda">
                    Estás jugando como <strong><?= e($recordado) ?></strong>.
                    <a href="<?= e(url('index.php?olvidar=1')) ?>">Usar otra cuenta</a>
                </span>
            <?php else: ?>
                <input type="text" id="nombre_usuario" name="nombre_usuario"
                       value="<?= e($nombreUsuario) ?>" maxlength="30" required
                       autocomplete="username" autofocus>
                <span class="ayuda">Entre 8 y 30 letras o números, sin caracteres especiales.</span>
            <?php endif; ?>
        </div>

        <div class="campo">
            <label for="clave">Contraseña</label>
            <input type="password" id="clave" name="clave" maxlength="72" required
                   autocomplete="current-password" autofocus>
            <?php if ($recordado === ''): ?>
                <span class="ayuda">Entre 8 y 72 letras o números.</span>
            <?php endif; ?>
        </div>

        <?php if ($recordado === ''): ?>
            <div class="campo-check">
                <input type="checkbox" id="recordar" name="recordar" value="1" checked>
                <label for="recordar">Recordar mi nombre de usuario</label>
            </div>
        <?php endif; ?>

        <div class="acciones">
            <button type="submit" class="boton">Iniciar sesión</button>
            <a href="<?= e(url('registro.php')) ?>" class="boton boton-secundario">
                No tengo cuenta, quiero registrarme
            </a>
        </div>
    </form>
</div>

<?php require_once __DIR__ . '/includes/pie.php'; ?>
