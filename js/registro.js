/**
 * Formulario de registro: verificación de disponibilidad del nombre de usuario.
 *
 * Mientras el jugador escribe, se consulta al servidor (AJAX con fetch) para
 * avisarle si el nombre está disponible. La validación definitiva igual la
 * hace el servidor al enviar el formulario.
 */

document.addEventListener('DOMContentLoaded', function () {
    var campo = document.getElementById('nombre_usuario');
    var estado = document.getElementById('estado-usuario');

    if (!campo || !estado) {
        return;
    }

    var meta = document.querySelector('meta[name="csrf-token"]');
    var token = meta ? meta.getAttribute('content') : '';
    var temporizador = null;

    campo.addEventListener('input', function () {
        // Se espera un instante para no hacer una petición por cada tecla.
        window.clearTimeout(temporizador);
        temporizador = window.setTimeout(comprobar, 400);
    });

    function comprobar() {
        var valor = campo.value.trim();

        if (valor === '') {
            estado.textContent = 'Entre 8 y 30 letras o números, sin caracteres especiales.';
            estado.className = 'ayuda';
            return;
        }

        var datos = new FormData();
        datos.append('nombre_usuario', valor);
        datos.append('token_csrf', token);

        fetch('ajax/verificar_usuario.php', {
            method: 'POST',
            body: datos
        })
            .then(function (respuesta) {
                if (!respuesta.ok) {
                    throw new Error('Respuesta no válida del servidor.');
                }
                return respuesta.json();
            })
            .then(function (datosRespuesta) {
                estado.textContent = datosRespuesta.mensaje;
                estado.className = datosRespuesta.disponible ? 'ayuda disponible' : 'ayuda no-disponible';
            })
            .catch(function () {
                estado.textContent = 'No se pudo verificar el nombre de usuario. Probá de nuevo.';
                estado.className = 'ayuda no-disponible';
            });
    }
});
