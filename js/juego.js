/**
 * Pantalla de juego.
 *
 * Cada intento se manda al servidor con fetch (AJAX) y la respuesta trae el
 * resultado y el estado actualizado de la partida, de modo que la página nunca
 * se recarga mientras se juega.
 */

document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('form-intento');

    if (!form) {
        return;
    }

    var meta = document.querySelector('meta[name="csrf-token"]');
    var token = meta ? meta.getAttribute('content') : '';
    var idPartida = form.getAttribute('data-partida');

    var campo = document.getElementById('numero');
    var botonAdivinar = document.getElementById('boton-adivinar');
    var botonInterrumpir = document.getElementById('boton-interrumpir');
    var mensaje = document.getElementById('mensaje-juego');
    var listaNumeros = document.getElementById('numeros-arriesgados');
    var listaPistas = document.getElementById('lista-pistas');
    var sinNumeros = document.getElementById('sin-numeros');
    var sinPistas = document.getElementById('sin-pistas');

    form.addEventListener('submit', function (evento) {
        evento.preventDefault();

        var valor = campo.value.trim();

        if (valor === '') {
            mostrarMensaje('Tenés que escribir un número para arriesgar.', 'error');
            campo.focus();
            return;
        }

        botonAdivinar.disabled = true;

        var datos = new FormData();
        datos.append('id_partida', idPartida);
        datos.append('numero', valor);
        datos.append('token_csrf', token);

        fetch('ajax/intento.php', {
            method: 'POST',
            body: datos
        })
            .then(function (respuesta) {
                return respuesta.json();
            })
            .then(function (datosRespuesta) {
                if (!datosRespuesta.ok) {
                    mostrarMensaje(datosRespuesta.mensaje, 'error');
                    botonAdivinar.disabled = false;
                    campo.focus();
                    return;
                }

                actualizarEstado(datosRespuesta);

                if (datosRespuesta.finalizada) {
                    // La partida terminó: se muestra el resultado.
                    campo.disabled = true;
                    botonAdivinar.disabled = true;
                    botonInterrumpir.disabled = true;
                    window.setTimeout(function () {
                        window.location.href = datosRespuesta.redireccion;
                    }, 2000);
                    return;
                }

                campo.value = '';
                botonAdivinar.disabled = false;
                campo.focus();
            })
            .catch(function () {
                mostrarMensaje('No se pudo registrar el intento. Probá de nuevo.', 'error');
                botonAdivinar.disabled = false;
            });
    });

    // Botón "Interrumpir la partida".
    botonInterrumpir.addEventListener('click', function () {
        if (!window.confirm('¿Querés interrumpir la partida? Podés retomarla después desde la página inicial.')) {
            return;
        }

        botonInterrumpir.disabled = true;

        var datos = new FormData();
        datos.append('id_partida', idPartida);
        datos.append('token_csrf', token);

        fetch('ajax/interrumpir.php', {
            method: 'POST',
            body: datos
        })
            .then(function (respuesta) {
                return respuesta.json();
            })
            .then(function (datosRespuesta) {
                if (datosRespuesta.ok) {
                    window.location.href = datosRespuesta.redireccion;
                } else {
                    mostrarMensaje(datosRespuesta.mensaje, 'error');
                    botonInterrumpir.disabled = false;
                }
            })
            .catch(function () {
                mostrarMensaje('No se pudo interrumpir la partida.', 'error');
                botonInterrumpir.disabled = false;
            });
    });

    /**
     * Muestra un mensaje con el color correspondiente.
     */
    function mostrarMensaje(texto, tipo) {
        mensaje.textContent = texto;
        mensaje.className = 'aviso aviso-' + tipo;
    }

    /**
     * Actualiza la pantalla con el estado que devuelve el servidor.
     */
    function actualizarEstado(datos) {
        document.getElementById('intentos-realizados').textContent = datos.intentos_realizados;
        document.getElementById('intentos-restantes').textContent = datos.intentos_restantes;

        // Lista de números arriesgados.
        listaNumeros.innerHTML = '';

        datos.numeros_arriesgados.forEach(function (numero) {
            var elemento = document.createElement('li');
            elemento.textContent = numero;
            listaNumeros.appendChild(elemento);
        });

        sinNumeros.style.display = datos.numeros_arriesgados.length ? 'none' : 'block';

        // Lista de pistas recibidas.
        listaPistas.innerHTML = '';

        datos.pistas.forEach(function (pista) {
            var elemento = document.createElement('li');
            var titulo = document.createElement('span');
            titulo.className = 'pista-titulo';
            titulo.textContent = 'Pista ' + pista.numero + ': ' + pista.titulo;
            elemento.appendChild(titulo);
            elemento.appendChild(document.createElement('br'));
            elemento.appendChild(document.createTextNode(pista.texto));
            listaPistas.appendChild(elemento);
        });

        sinPistas.style.display = datos.pistas.length ? 'none' : 'block';

        // Mensaje del intento.
        var tipo = 'info';

        if (datos.acertaste) {
            tipo = 'exito';
        } else if (datos.finalizada) {
            tipo = 'error';
        }

        mostrarMensaje(datos.mensaje, tipo);
    }
});
