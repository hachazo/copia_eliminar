/**
 * Página inicial: botón "Concluir" de las partidas pendientes.
 *
 * La partida se concluye en el servidor (AJAX con fetch) y después se
 * muestra la pantalla de resultado.
 */

document.addEventListener('DOMContentLoaded', function () {
    var meta = document.querySelector('meta[name="csrf-token"]');
    var token = meta ? meta.getAttribute('content') : '';
    var botones = document.querySelectorAll('button[data-partida]');

    Array.prototype.forEach.call(botones, function (boton) {
        boton.addEventListener('click', function () {
            if (!window.confirm('¿Querés concluir esta partida sin adivinar el número?')) {
                return;
            }

            boton.disabled = true;

            var datos = new FormData();
            datos.append('id_partida', boton.getAttribute('data-partida'));
            datos.append('token_csrf', token);

            fetch('ajax/finalizar.php', {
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
                    if (datosRespuesta.ok) {
                        window.location.href = datosRespuesta.redireccion;
                    } else {
                        window.alert(datosRespuesta.mensaje);
                        boton.disabled = false;
                    }
                })
                .catch(function () {
                    window.alert('No se pudo concluir la partida. Probá de nuevo.');
                    boton.disabled = false;
                });
        });
    });
});
