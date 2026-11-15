# Resumen de las actividades realizadas

Este documento resume el trabajo realizado durante el desarrollo de la
aplicación web "Adivine el número", etapa por etapa. Sirve para mostrar en la
defensa oral cómo se construyó el proyecto y qué decisiones se tomaron.

---

## Etapa 0 — Análisis del enunciado y planificación

- Lectura del enunciado oficial (`docs/enunciado.md`) y descomposición en
  requisitos verificables (36 puntos de control).
- Detección de **14 ambigüedades** en el enunciado (orden del ranking, qué es
  el tiempo de partida, alcance del límite de partidas interrumpidas, momento
  de cada pista, etc.).
- Elaboración del **plan de desarrollo** (`docs/PLAN.md`): arquitectura en
  tres capas, modelo de datos definitivo con sus claves y estados, máquina de
  estados de la partida, listado de páginas y de endpoints AJAX, y tabla
  requisito → dónde se cumple.
- Definición del stack: PHP orientado a objetos sin frameworks, MySQL/MariaDB
  con `mysqli` y consultas preparadas, HTML5 semántico, CSS3 propio, JavaScript
  puro y AJAX con `fetch`.

## Etapa 1 — Base de datos y estructura del proyecto

- Creación del **script SQL** `sql/adivine_williams.sql`, con el estilo de la
  cátedra: `CREATE DATABASE IF NOT EXISTS`, `USE`, `DROP TABLE IF EXISTS` +
  `CREATE TABLE` por tabla, motor InnoDB, claves foráneas y `utf8mb4`.
  - 4 tablas: `paises`, `usuarios`, `partidas`, `intentos`.
  - Catálogo de **195 países** cargado en la misma base.
- `config/config.php` con los valores por defecto de XAMPP y la zona horaria
  `America/Argentina/Buenos_Aires`.
- Clase `Conexion`: conexión única a la base y utilidades de consultas
  preparadas (`prepare` + `bind_param`).
- Carpeta `includes/` con el arranque de la aplicación, el control de sesión,
  la cabecera, el pie y las funciones de ayuda (escape de salida, URLs,
  mensajes, token CSRF, cookie de usuario recordado).
- Hoja de estilos propia `css/estilos.css` (variables, tarjetas, formularios,
  tablas, avisos, diseño responsivo).
- `AGENTS.md` con el contexto y las reglas del proyecto.

## Etapa 2 — Registro e inicio de sesión

- Clase `Validador` con las reglas de validación y los mensajes de error
  concretos de cada campo.
- Clase `Usuario`: alta con `password_hash()`, autenticación con
  `password_verify()` y búsqueda por nombre de usuario.
- Clase `Pais` para el `<select>` del formulario de registro.
- `registro.php` con validación **en el servidor** campo por campo.
- `js/registro.js` + `ajax/verificar_usuario.php`: verificación por **AJAX** de
  la disponibilidad del nombre de usuario mientras se escribe.
- `index.php` con la casilla **"Recordar usuario"** (cookie `HttpOnly` con
  **solo** el nombre de usuario), `session_regenerate_id(true)` y token CSRF.
- `logout.php`.

## Etapa 3 — Bienvenida y página inicial

- Clase `Partida` con los niveles, los estados y las consultas de partidas
  pendientes, última partida terminada y partidas interrumpidas.
- Clase `Intento` (intentos por partida) y clase `Estadisticas` (estadísticas
  por nivel).
- `bienvenida.php`: saludo, fecha y resultado de la última partida o mensaje
  de primera vez.
- `inicio.php`: nueva partida, listado de partidas pendientes con
  **continuar / retomar / concluir**, estadísticas personales y cierre de
  sesión.
- `ajax/finalizar.php` + `js/inicio.js` para concluir una partida pendiente.

## Etapa 4 — El juego

- En la clase `Partida`: generación del número secreto con `random_int()`,
  generación de Y y Z (aleatorios, distintos, entre 41 y 79), registro de
  intentos, cálculo del **tiempo efectivo** de partida y las **cuatro pistas**
  (derivadas del número secreto y de los intentos fallados).
- `nueva_partida.php` con la elección de nivel.
- `jugar.php`: contadores de intentos, lista de pistas, lista de números
  arriesgados, campo de intento y botón de interrupción.
- `ajax/intento.php` + `js/juego.js`: envío de cada intento por **AJAX** con
  actualización de la pantalla **sin recargar**.
- `ajax/interrumpir.php`: pausa de la partida.
- Manejador global de excepciones para que un fallo interno nunca muestre
  detalles técnicos al jugador.

## Etapa 5 — Interrumpir, retomar y vencimiento

- Límite de **3 partidas interrumpidas** simultáneas, con mensaje explicativo
  en la interfaz y en la pantalla de juego.
- **Vencimiento a los 10 días**: la partida pasa al estado `perdida` y ya no se
  puede continuar ni finalizar. La verificación se hace al iniciar sesión y al
  cargar la página inicial, sin tareas programadas.
- Verificación del **tiempo efectivo**: el tiempo en que la partida estuvo
  interrumpida y el tiempo en que el jugador estuvo ausente **no se suman** al
  tiempo de la partida (y por lo tanto tampoco al ranking).

## Etapa 6 — Resultado, ranking y estadísticas

- Clase `Ranking`: un puesto por jugador con su mejor tiempo en cada nivel,
  ordenado de menor a mayor tiempo, con desempate por fecha de finalización.
- `resultado.php`: resultado de la partida, duración, número X cuando el
  jugador no adivinó, ranking del nivel y enlace a la página inicial.

## Etapa 7 — Cierre, pruebas y documentación

- **Auditoría de seguridad**: todas las consultas usan consultas preparadas
  (ningún dato del usuario se concatena en el SQL) y toda salida pasa por
  `htmlspecialchars`.
- **Pruebas funcionales** de cada etapa: registro con datos válidos e
  inválidos, unicidad del nombre de usuario, login y cookie de usuario
  recordado, generación del número secreto, aparición de las cuatro pistas en
  los momentos correctos, intento con valores no numéricos (que no gastan
  intento), fin de partida por acierto y por agotamiento de intentos,
  interrupción y retoma, límite de 3 partidas, vencimiento a los 10 días,
  tiempo efectivo y orden del ranking.
- **Prueba de humo** de las 9 páginas y los 4 endpoints AJAX: ningún error 500.
- **Reimportación del script SQL desde cero** (base borrada y script ejecutado)
  para comprobar que funciona tal como lo va a importar el profesor.
- Documentación entregable:
  - `docs/ambiguedades.md`: las 14 ambigüedades del enunciado y su resolución.
  - `docs/paginas.md`: lista de páginas, endpoints, clases y funciones.
  - `docs/manual_usuario.md`: manual con las 18 capturas a sacar.
  - `docs/resumen_actividades.md`: este documento.
  - `README.md`: instrucciones para ejecutarla en XAMPP.

---

## Errores encontrados durante el desarrollo

Durante las pruebas se detectaron y corrigieron dos errores propios, que se
mencionan porque explican la importancia de probar:

1. **Cadena de tipos incorrecta en un `bind_param`**: en el `INSERT` de la
   partida, la cadena de tipos tenía 7 letras para 9 parámetros, lo que
   provocaba un error fatal al crear una partida.
2. **Orden incorrecto de los tipos**: el campo `nivel` (texto) se enlazaba
   como entero, por lo que la base guardaba el nivel vacío y las partidas
   perdían su dificultad. Se detectó al notar que el título mostraba
   "Partida nivel" sin el nivel.

También se corrigió un uso incorrecto de `fetch_assoc()` sobre un
`mysqli_stmt` (ese método pertenece a `mysqli_result`).

---

## Conocimiento aplicado de la cátedra

| Tema | Dónde se aplica |
|---|---|
| Programación orientada a objetos (encapsulamiento, propiedades privadas, una clase por archivo, autocarga) | Toda la carpeta `clases/` |
| Conexión a bases de datos con `mysqli` en su interfaz orientada a objetos | `clases/Conexion.php` |
| Consultas preparadas para evitar inyección SQL | Todas las consultas de `clases/` y `ajax/` |
| Arquitectura por capas (páginas → clases → base de datos) | Todo el proyecto |
| HTML5 semántico (`header`, `main`, `footer`, `section`, `form`, `label`) | Todas las páginas |
| CSS3 propio: variables, `flexbox`, `grid`, media queries, animaciones | `css/estilos.css` |
| JavaScript puro sin librerías: `fetch`, `FormData`, `Promise`, `addEventListener` | `js/registro.js`, `js/juego.js`, `js/inicio.js` |
| AJAX para actualizar la página sin recargarla | `ajax/intento.php` + `js/juego.js` |
| Sesiones con `$_SESSION` y cookies con `setcookie` | `includes/inicializar.php`, `index.php`, `includes/funciones.php` |
| Validación de datos en el servidor y mensajes de error explicativos | `clases/Validador.php` |
| Seguridad: escape de salida, hash de contraseñas, token CSRF, renovación de sesión | Todo el proyecto |
| Manejo de fechas y horas y zona horaria | `config/config.php`, `clases/Partida.php` |
| Documentación del código en español | Todo el proyecto |
