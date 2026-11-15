<?php

/**
 * Registro de un jugador nuevo.
 *
 * Todos los datos se validan en el servidor (el JavaScript solo agrega una
 * ayuda: la verificación de disponibilidad del nombre de usuario mientras
 * se escribe).
 */

require_once __DIR__ . '/includes/inicializar.php';

if (!empty($_SESSION['usuario_id'])) {
    redirigir('inicio.php');
}

$paises = Pais::listar();
$errores = [];
$valores = [
    'nombre_usuario'   => '',
    'email'            => '',
    'fecha_nacimiento' => '',
    'id_pais'          => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verificarCsrf($_POST['token_csrf'] ?? null)) {
        $errores['general'] = 'La sesión venció. Volvé a intentar.';
    } else {
        $valores['nombre_usuario']   = trim((string) ($_POST['nombre_usuario'] ?? ''));
        $valores['email']            = trim((string) ($_POST['email'] ?? ''));
        $valores['fecha_nacimiento'] = trim((string) ($_POST['fecha_nacimiento'] ?? ''));
        $valores['id_pais']          = trim((string) ($_POST['id_pais'] ?? ''));
        $clave = (string) ($_POST['clave'] ?? '');

        // Se valida cada campo por separado para poder marcar el que falla.
        $errores['nombre_usuario']   = Validador::nombreUsuario($valores['nombre_usuario']);
        $errores['email']            = Validador::email($valores['email']);
        $errores['clave']            = Validador::clave($clave);
        $errores['fecha_nacimiento'] = Validador::fechaNacimiento($valores['fecha_nacimiento']);
        $errores['id_pais']          = Validador::pais($valores['id_pais']);

        if ($errores['id_pais'] === null && !Pais::existe((int) $valores['id_pais'])) {
            $errores['id_pais'] = 'El país de residencia no es válido.';
        }

        // La unicidad del nombre de usuario también se revisa acá, en el servidor.
        if ($errores['nombre_usuario'] === null && Usuario::existeNombre($valores['nombre_usuario'])) {
            $errores['nombre_usuario'] = 'Ese nombre de usuario ya está en uso. Elegí otro.';
        }

        $errores = array_filter($errores);

        if ($errores === []) {
            try {
                Usuario::registrar(
                    $valores['nombre_usuario'],
                    $valores['email'],
                    $clave,
                    $valores['fecha_nacimiento'],
                    (int) $valores['id_pais']
                );

                guardarMensaje('exito', '¡Tu cuenta fue creada! Ya podés iniciar sesión.');
                redirigir('index.php');
            } catch (RuntimeException $e) {
                $errores['nombre_usuario'] = $e->getMessage();
            }
        }
    }
}

$titulo = 'Crear una cuenta';
$subtitulo = 'Completá los datos para registrarte y poder jugar.';

require_once __DIR__ . '/includes/cabecera.php';
?>

<?php if (isset($errores['general'])): ?>
    <div class="aviso aviso-error" role="alert"><?= e($errores['general']) ?></div>
<?php endif; ?>

<div class="tarjeta ancho-limitado">
    <form method="post" action="<?= e(url('registro.php')) ?>" novalidate>
        <input type="hidden" name="token_csrf" value="<?= e(tokenCsrf()) ?>">

        <div class="campo">
            <label for="nombre_usuario">Nombre de usuario</label>
            <input type="text" id="nombre_usuario" name="nombre_usuario"
                   value="<?= e($valores['nombre_usuario']) ?>" maxlength="30" required
                   autocomplete="username" autofocus>
            <span class="ayuda" id="estado-usuario">
                Entre 8 y 30 letras o números, sin caracteres especiales.
            </span>
            <?php if (isset($errores['nombre_usuario'])): ?>
                <span class="error-campo"><?= e($errores['nombre_usuario']) ?></span>
            <?php endif; ?>
        </div>

        <div class="campo">
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email"
                   value="<?= e($valores['email']) ?>" maxlength="120" required
                   autocomplete="email">
            <?php if (isset($errores['email'])): ?>
                <span class="error-campo"><?= e($errores['email']) ?></span>
            <?php endif; ?>
        </div>

        <div class="campo">
            <label for="clave">Contraseña</label>
            <input type="password" id="clave" name="clave" maxlength="72" required
                   autocomplete="new-password">
            <span class="ayuda">Entre 8 y 72 letras o números.</span>
            <?php if (isset($errores['clave'])): ?>
                <span class="error-campo"><?= e($errores['clave']) ?></span>
            <?php endif; ?>
        </div>

        <div class="campo">
            <label for="fecha_nacimiento">Fecha de nacimiento</label>
            <input type="date" id="fecha_nacimiento" name="fecha_nacimiento"
                   value="<?= e($valores['fecha_nacimiento']) ?>"
                   max="<?= e(date('Y-m-d')) ?>" required>
            <?php if (isset($errores['fecha_nacimiento'])): ?>
                <span class="error-campo"><?= e($errores['fecha_nacimiento']) ?></span>
            <?php endif; ?>
        </div>

        <div class="campo">
            <label for="id_pais">País de residencia</label>
            <select id="id_pais" name="id_pais" required>
                <option value="">Elegí un país</option>
                <?php foreach ($paises as $pais): ?>
                    <option value="<?= e($pais->getId()) ?>"
                        <?= ((string) $pais->getId() === $valores['id_pais']) ? 'selected' : '' ?>>
                        <?= e($pais->getNombre()) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errores['id_pais'])): ?>
                <span class="error-campo"><?= e($errores['id_pais']) ?></span>
            <?php endif; ?>
        </div>

        <div class="acciones">
            <button type="submit" class="boton">Registrarme</button>
            <a href="<?= e(url('index.php')) ?>" class="boton boton-secundario">Ya tengo cuenta</a>
        </div>
    </form>
</div>

<script src="<?= e(url('js/registro.js')) ?>"></script>
<?php require_once __DIR__ . '/includes/pie.php'; ?>
