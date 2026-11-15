# Guion de defensa oral — "Adivine el número"

Guía para la defensa oral del **martes 15/12/2026 a partir de las 15:30**
(Laboratorio "Jorge ARDENGHI", Departamento de Informática).

Este documento tiene tres partes:

1. **Preparación** (qué tener listo antes de entrar).
2. **Guion** (qué decir y qué mostrar, en orden).
3. **Preguntas y respuestas** (las más probables del jurado, con la respuesta
   y el archivo del proyecto donde está resuelto).

> Las referencias son del tipo `clases/Partida.php → registrarIntento()`.
> Si en el momento no recordás un método, con esa referencia encontrás
> enseguida el código.

---

# 1. Preparación (antes de entrar al laboratorio)

## 1.1 Qué tener funcionando

- [ ] XAMPP iniciado: **Apache** y **MySQL**.
- [ ] Base `adivine_williams` importada (o la que tenés con datos).
- [ ] La carpeta `adivine/` dentro de `htdocs`.
- [ ] **Probar la URL exacta que vas a usar**: en esta máquina el puerto 80 lo
      ocupa VMware, así que entrá por `http://localhost:8082/adivine/`.
      Si en el aula hay otro equipo con el 80 libre, la URL normal
      `http://localhost/adivine/` también funciona (misma ruta).
- [ ] Un usuario de prueba con **partidas jugadas** para que el ranking no
      aparezca vacío en la demo (ver punto 1.3).
- [ ] Ventana del navegador maximizada, a aproximadamente **1366 × 768**.

## 1.2 Ventanas abiertas y listas

1. El **navegador** con la aplicación.
2. Un **editor de texto** (o el explorador de archivos) con la carpeta
   `adivine/` — por si te piden mostrar un archivo.
3. Un **terminal** con esta estructura, por si te piden mostrar la base:

   ```
   cd C:\xampp\mysql\bin
   mysql -u root -e "USE adivine_williams; SELECT * FROM partidas;"
   ```

4. La consola de **phpMyAdmin** (`http://localhost/phpmyadmin`) abierta en la
   base `adivine_williams`: si te preguntan por el modelo de datos, mostrás las
   tablas y sus relaciones en un clic.

## 1.3 Datos de demostración (para que el ranking se vea poblado)

Si el ranking te aparece vacío, abrí el navegador con **otro usuario** (o
insertá unos datos) y jugá dos o tres partidas en el mismo nivel: alcanza con
que haya **dos o tres jugadores que hayan adivinado**. Si preferís cargar los
datos directamente, este script te deja el ranking armado:

```sql
USE adivine_williams;

-- Jugador auxiliar para la demo (contraseña: clave1234)
INSERT INTO usuarios (nombre_usuario, email, clave_hash, fecha_nacimiento, id_pais, fecha_registro)
SELECT 'demo1', 'demo1@correo.com',
       '$2y$10$8ClQIFG1IuupdLc/8SFX0OnzEeiqYb2Q7oRpNLAUtas6ykxLZrpJC',
       '1995-01-01', 9, NOW()
FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM usuarios WHERE nombre_usuario = 'demo1');

-- Partida ganada por demo1 en el nivel bajo, en 35 segundos
INSERT INTO partidas (id_usuario, nivel, numero_secreto, rango_menos, rango_mas,
                      estado, resultado, tiempo_segundos, inicio_tramo,
                      fecha_inicio, fecha_ultima_actividad, fecha_fin)
SELECT id, 'bajo', 1500, 50, 60, 'finalizada', 'acerto', 35, NULL,
       DATE_SUB(NOW(), INTERVAL 1 DAY), DATE_SUB(NOW(), INTERVAL 1 DAY),
       DATE_SUB(NOW(), INTERVAL 1 DAY)
FROM usuarios WHERE nombre_usuario = 'demo1';
```

> El hash de la clave ya está calculado con `password_hash()`, por eso la
> contraseña de `demo1` es `clave1234` (te lo aclaro si te preguntan por el
> bloque de arriba).

## 1.4 Frase de arranque

Si te presentan ("Williams, de la cátedra de Laboratorio de Programación y
Lenguajes, exponga su proyecto"), arrancá con:

> "Buenas días. Mi proyecto integrador se llama **Adivine el número** y es una
> aplicación web donde el jugador adivina un número que piensa la computadora.
> Está desarrollado en **PHP con programación orientada a objetos**, con
> **MySQL** de XAMPP usando la extensión `mysqli` y **consultas preparadas**,
> **HTML5**, **CSS3** propio, **JavaScript** sin librerías y **AJAX** con
> `fetch`. Son 9 páginas, 4 endpoints AJAX y 8 clases. Te la voy a mostrar
> funcionando y después te explico las decisiones de diseño."

---

# 2. Guion de la demostración (6–8 minutos)

Hacé la demo **en este orden**, porque cuenta una historia completa:
registro → login → bienvenida → nueva partida → pistas → interrupción →
resultado → ranking → estadísticas.

---

### 2.1 Registro (1 minuto)

**Mostrá:** `registro.php` (abrila el enlace *"No tengo cuenta, quiero registrarme"*).

**Decí:**
> "El formulario pide los cinco datos que exige el enunciado: nombre de
> usuario, correo, contraseña, fecha de nacimiento y país. El país sale de una
> tabla `paises` de la base, con 195 países cargados por el script SQL."

**Hacé esta demonstration en vivo (es el punto fuerte):**
1. Escribí un nombre de usuario corto (por ejemplo `abc`) → **no pasa nada**
   todavía.
2. Escribí `nombreDePrueba` → en un instante aparece en **verde**: *"Ese nombre
   de usuario está disponible"*.
3. Escribí el mismo nombre de una cuenta ya existente → aparece en **rojo**.

**Decí:**
> "Esto es AJAX: el JavaScript manda el nombre al servidor con `fetch` y el
> servidor responde en JSON si el nombre está disponible o no. Pero ojo: esto
> es **solo una ayuda**. La validación de verdad la hace el servidor cuando
> envío el formulario; el JavaScript se puede esquivar."

**Completá el registro** con datos válidos y mandalo.

**Si preguntan por la seguridad del formulario:**
> "Además hay un token CSRF: el servidor genera un token en la sesión, lo
> esconde en un campo oculto y lo valida en cada envío con `hash_equals`. Es
> para que un tercero no pueda mandar el formulario en mi nombre."

---

### 2.2 Inicio de sesión y "recordar usuario" (1 minuto)

**Mostrá:** `index.php`.

**Decí:**
> "El login es con nombre de usuario y contraseña. La contraseña se compara
> con `password_verify` contra el hash guardado con `password_hash`; en la
> base **nunca** está la contraseña en claro, solo su hash."

**Tildá "Recordar mi nombre de usuario", entrá, y después cerrá sesión y volvé
a abrir `index.php`.**

**Decí:**
> "Acá está el *recordar usuario*: guardo **solo el nombre de usuario** en una
> cookie con `setcookie`, con `HttpOnly` para que el JavaScript no la lea.
> **Nunca** guardo la contraseña. Por eso la próxima vez el formulario aparece
> con el nombre ya cargado y bloqueado, y solo tengo que escribir la clave.
> Si no sos yo, el enlace *Usar otra cuenta* borra la cookie."

**Si preguntan por `session_regenerate_id`:**
> "Cuando el login es correcto llamo a `session_regenerate_id(true)`, que genera
> un identificador de sesión nuevo y borra el anterior. Es para evitar el
> secuestro de sesión: si alguien se había quedado con el ID viejo, no le
> sirve."

---

### 2.3 Bienvenida y página inicial (1 minuto)

**Mostrá:** `bienvenida.php` → botón *Ir a mi página inicial* → `inicio.php`.

**Decí:**
> "Esta es la bienvenida que pide el enunciado: la fecha de mi última partida
> y el resultado. Si es la primera vez, muestra un mensaje de primera vez."

**En `inicio.php`, señalá las cuatro secciones:**
> "Acá están las cuatro funcionalidades que pide el enunciado: **iniciar una
> nueva partida**, **retomar, continuar o concluir** las partidas que quedaron
> pendientes, **mis estadísticas** por nivel, y **cerrar sesión**."

---

### 2.4 Nueva partida y juego (2 minutos)

**Mostrá:** `nueva_partida.php` → elegí **medio** → *Empezar a jugar*.

**Decí:**
> "El número X se genera en el **servidor** con `random_int()`, dentro del
> rango del nivel: bajo entre 1000 y 2999, medio entre 8500 y 11500 y alto
> entre 15000 y 18000. X se guarda en la base y **no se manda al navegador**
> hasta que termina la partida. Fíjate que en el código de la página no
> aparece."

**Hacé 3 intentos fallidos** (por ejemplo 1000, 2000, 3000).

**Decí:**
> "Cada intento va por AJAX con `fetch` y la respuesta trae el estado
> actualizado, así que **la página no se recarga**. Se ven los contadores de
> intentos, los números arriesgados y la lista de pistas."

**Mostrá que apareció la pista 2:**
> "Esta es la segunda pista: si X es divisible por 2, 3, 5 y 7. Sale cuando
> fallé los tres primeros intentos, tal como dice el enunciado."

**Si tenés tiempo**, seguí hasta ver las cuatro pistas (6 y 9 fallos).

**Si preguntan cómo hago para que X no llegue al navegador:**
> "El número secreto es una propiedad **privada** de la clase `Partida`, y el
> método que arma la respuesta del juego, `estadoJuego()`, lo devuelve en
> `numero_secreto` **únicamente cuando la partida ya terminó**. Durante la
> partida lo único que sale es el rango, que es un dato derivado."

---

### 2.5 Interrupción (30 segundos)

**Apretá** *Interrumpir la partida* → confirmá.

**Decí:**
> "Se interrumpe, el reloj se pausa y la partida queda guardada en la base con
> su estado exacto: mismo X, mismos intentos, mismas pistas. En la página
> inicial aparece como pendiente, con las opciones de **Retomar** o
> **Concluir**. Y se puede interrumpir hasta 3 partidas a la vez; si tenés 3,
> el sistema te avisa y no te deja interrumpir una cuarta."

---

### 2.6 Resultado y ranking (1 minuto)

**Volvé a `inicio.php`**, retomá la partida, ganá (o concluila).

**Mostrá:** `resultado.php`.

**Decí:**
> "Acá está el resultado, el tiempo que duró la partida y, si no adiviné, el
> número X. Abajo está el **ranking del nivel**: los jugadores que adivinaron,
> del más rápido al más lento, con mi fila resaltada."

**Si preguntan por el "descendente" del enunciado:**
> "El enunciado dice 'descendente (el más rápido primero)', que se contradice:
> si fuera descendente, el más lento quedaría primero. Lo interpreté como
> **menor tiempo primero**, que es lo que explica el paréntesis y lo que tiene
> sentido para un ranking de velocidad. Lo dejé documentado en
> `docs/ambiguedades.md`."

---

### 2.7 Estadísticas y cierre (30 segundos)

**Mostrá:** la tabla *Mis estadísticas* de `inicio.php`.

**Decí:**
> "Por cada nivel muestro el total de partidas jugadas y los tiempos mínimo y
> máximo. Los tiempos son solo de las partidas **ganadas**, porque el
> enunciado habla de 'tiempos utilizados para adivinar un número'; si el
> jugador no ganó ninguna, se muestra un guion."

---

# 3. Recorrido técnico del código (por si te piden "mostrame cómo lo hiciste")

**Decí:** "La aplicación está en **tres capas**: las páginas no tienen lógica
de negocio, solo piden datos a las clases y los muestran."

```
Pages (index, registro, inicio, jugar, resultado...)
   ↓
Clases (Conexion, Validador, Usuario, Pais, Intento, Partida, Ranking, Estadisticas)
   ↓
MySQL / MariaDB  (mysqli + consultas preparadas)
```

**Puntos para señalar si te preguntan dónde está cada cosa:**

| Qué te preguntan | Dónde está |
|---|---|
| Conexión y consultas preparadas | `clases/Conexion.php` → `consultar()`, `fila()`, `todas()`, `valor()`, `ejecutar()` |
| Validaciones | `clases/Validador.php` |
| Alta y autenticación de usuarios | `clases/Usuario.php` → `registrar()`, `autenticar()` |
| Toda la lógica del juego | `clases/Partida.php` |
| Número secreto, Y y Z | `clases/Partida.php` → `crear()` |
| Pistas | `clases/Partida.php` → `obtenerPistas()` |
| Tiempo de partida | `clases/Partida.php` → `acumularTiempoHasta()`, `interrumpir()`, `retomar()` |
| Vencimiento a los 10 días | `clases/Partida.php` → `estaVencida()`, `vencer()`, `vencerVencidas()` |
| Ranking | `clases/Ranking.php` → `porNivel()` |
| Estadísticas | `clases/Estadisticas.php` → `porUsuario()` |
| Endpoints JSON | `ajax/verificar_usuario.php`, `ajax/intento.php`, `ajax/interrumpir.php`, `ajax/finalizar.php` |
| JavaScript del juego | `js/juego.js` |
| CSS | `css/estilos.css` (propio, sin Bootstrap) |
| Script de la base | `sql/adivine_williams.sql` |

---

# 4. Preguntas más probables y cómo responderlas

## A. Sobre el enunciado y las decisiones tomadas

**A1. "¿Qué ambigüedades encontraste y cómo las resolviste?"**
> "Encontré catorce. Las dejé todas documentadas en `docs/ambiguedades.md` con
> el argumento de cada una. Las más importantes: el orden del ranking, que el
> enunciado se contradice, y lo resolví como menor tiempo primero; el tiempo
> de partida, que lo definí como tiempo **efectivo**, sin contar lo
> interrumpido; el momento en que aparece cada pista; y el alcance del límite
> de tres partidas interrumpidas, que lo interpreté como tres partidas
> interrumpidas **simultáneas**, porque el enunciado dice que una misma
> partida se puede interrumpir todas las veces que se quiera."

**A2. "¿Por qué no guardan las pistas en la base?"**
> "Porque se **derivan** del número secreto y de la cantidad de intentos
> fallados: la pista 2 aparece con 3 fallos, la 3 con 6 y la 4 con 9. Si las
> guardara, tendría que mantenerlas sincronizadas con los intentos; derivarlas
> garantiza que nunca se contradigan. La primera pista sí se guarda, porque
> los valores Y y Z se generan una sola vez y tienen que seguir siendo los
> mismos al retomar la partida."

**A3. "¿Qué pasa si el jugador abandona la partida sin interrumpirla?"**
> "Queda en estado *en curso*. Como solo puede haber una partida en curso por
> jugador, si vuelve a empezar una nueva, el sistema le ofrece **concluir** la
> anterior, que queda como 'no adivinó'. Además le apliqué el mismo plazo de
> 10 días: si no vuelve en 10 días, esa partida también se da por perdida.
> Igual, el enunciado solo lo pedía para las interrumpidas; lo hice así para
> no dejar una partida que bloquee al jugador para siempre, y lo dejé
> documentado."

**A4. "¿Cómo verificás que la partida vencida no se pueda continuar?"**
> "El estado `perdida` no está en la lista de estados pendientes, y en
> `jugar.php` si la partida está finalizada o perdida, redirige a la pantalla
> de resultado. Y además el endpoint AJAX de intento rechaza cualquier
> intento si la partida no está *en curso*."

**A5. "¿Qué pasa si el jugador intenta interrumpir una cuarta partida?"**
> "El endpoint comprueba cuántas tiene interrumpidas y, si ya hay 3, devuelve
> un mensaje que le explica que retome o concluya alguna. El estado en la base
> no se toca: la partida sigue *en curso*."

## B. Sobre seguridad

**B1. "¿Cómo evitás la inyección SQL?"**
> "Todas las consultas van con `prepare` y `bind_param`. En la clase
> `Conexion` el método `consultar()` recibe el SQL con marcadores `?`, la
> cadena de tipos y el arreglo de valores, y los enlaza con `bind_param`.
> Ningún dato del usuario se concatena dentro de una cadena SQL. Además
> los valores que llegan por `$_GET` o `$_POST` se convierten a entero con
> `(int)` antes de consultarlos, y los textos pasan por el validador."

**B2. "¿Cómo evitás XSS?"**
> "Toda salida pasa por el helper `e()`, que es `htmlspecialchars` con
> `ENT_QUOTES` y UTF-8. Lo usé en las 120 impresiones del proyecto; las
> únicas que no lo usan son literales internos como los valores por defecto de
> un `<select>`."

**B3. "¿Por qué usás `password_hash` y no MD5?"**
> "Porque MD5 es rápido, y lo que se busca con una contraseña es que el
> cálculo sea **lento** para que no se pueda probar a fuerza bruta. Uso
> `password_hash` con `PASSWORD_DEFAULT`, que en PHP 8 usa bcrypt, y
> `password_verify` para comparar. Además el hash usa una sal aleatoria, así
> que dos contraseñas iguales dan hashes distintos."

**B4. "¿Qué es el token CSRF y por qué lo pusiste?"**
> "Es un valor aleatorio que el servidor guarda en la sesión y que vuelve en
> cada formulario o llamada AJAX. Si no coincide, el pedido se rechaza. Evita
> que un sitio malicioso haga que mi navegador mande un formulario a mi
> nombre. No es una funcionalidad que pida el enunciado, lo agregué como
> buena práctica de seguridad, y está documentado en las ambigüedades."

**B5. "¿Qué pasa con la cookie de 'recordar usuario'?"**
> "Guarda **solo** el nombre de usuario, con `HttpOnly` para que el
> JavaScript no pueda leerla, y con `SameSite=Lax`. La contraseña nunca se
> guarda en una cookie. Al cerrar sesión la cookie **se conserva** a
> propósito, para que la próxima vez solo pida la contraseña; desmarcar la
> casilla o usar el enlace 'Usar otra cuenta' la borra."

## C. Sobre PHP y POO

**C1. "¿Por qué una clase por archivo?"**
> "Es la forma de que el PHP constituye una **autocarga**: en
> `includes/inicializar.php` registro un `spl_autoload_register` que, cuando
> se usa una clase que todavía no está cargada, busca el archivo con ese
> nombre en la carpeta `clases/` y lo incluye. Así no tengo que andar
> haciendo `require` en cada página."

**C2. "¿Qué ventaja tiene frente a un código con funciones?"**
> "Encapsulamiento: las propiedades de `Partida`, `Usuario` o `Pais` son
> privadas, así que nadie puede cambiar el número secreto por error desde
> afuera. Además cada clase tiene una responsabilidad única: `Validador` solo
> valida, `Ranking` solo arma el ranking, `Conexion` solo habla con la base."

**C3. "¿Por qué `Partida` tiene tantos métodos?"**
> "Porque cada método hace una sola cosa, que es lo que se ve en la
> programación orientada a objetos: `crear()` genera la partida,
> `registrarIntento()` aplica un intento, `obtenerPistas()` devuelve las
> pistas, `interrumpir()` y `retomar()` gestionan la pausa, `vencer()`
> aplica el plazo, `concluir()` la cierra sin adivinar. La página `jugar.php`
> es finita: llama a la clase y muestra."

**C4. "¿Qué patrón usaste para la conexión?"**
> "Un **singleton** de facto: la clase `Conexion` tiene la conexión en una
> propiedad estática privada y un método `obtener()` que la crea la primera
> vez y la reutiliza. El constructor es privado justamente para que no se
> pueda instanciar la clase y abrir varias conexiones."

**C5. "¿Por qué el estado de la partida está en la base y no en la sesión?"**
> "Porque el enunciado pide poder **interrumpir una partida y continuarla en
> otro momento**, incluso días después y desde otra computadora. La sesión
> expira y vive en el servidor de sesiones; la base de datos persiste."

## D. Sobre la base de datos y SQL

**D1. "¿Por qué la base se llama `adivine_williams`?"**
> "Porque el enunciado pide que el nombre de la base incluya el apellido del
> alumno."

**D2. "¿Qué tablas tenés y cómo se relacionan?"**
> "Cuatro: `paises`, `usuarios`, `partidas` e `intentos`. Un usuario tiene
> un país y muchas partidas; una partida tiene muchos intentos. Las
> relaciones están con claves foráneas reales en InnoDB, con
> `ON DELETE CASCADE` en las partidas y los intentos, así que si borro un
> usuario se van también sus partidas."

**D3. "¿Qué índices pusiste y por qué?"**
> "En `usuarios`, un índice único por `nombre_usuario`, que es la regla del
> enunciado y además hace que la base rechace duplicados aunque la aplicación
> fallara. En `partidas`, un índice compuesto por `id_usuario` y `estado` para
> el listado de partidas pendientes, y otro por `nivel`, `resultado` y
> `tiempo_segundos` para el ranking. En `intentos`, una clave única por
> partida y número de intento, que garantiza que la numeración no tenga
> huecos."

**D4. "¿Por qué no guardaste las pistas en una tabla?"**
> "Ver respuesta A2: se derivan de X y de los intentos fallados, así que
> guardarlas sería redundante."

**D5. "¿Qué pasa si el jugador escribe un número que no es un entero?"**
> "El servidor lo rechaza con `Validador::enteroPositivo()`, que usa
> `filter_var` con `FILTER_VALIDATE_INT` para detectar también los números
> fuera de rango. **No se consume intento**, que es lo que decided el
> enunciado. En cambio, cualquier entero válido cuenta como intento, aunque
> esté fuera del rango del nivel."

## E. Sobre el juego y las reglas

**E1. "¿Cómo se generan Y y Z?"**
> "Con `random_int(41, 79)` para cada uno, y con un bucle que vuelve a tirar
> el segundo mientras sean iguales, para que sean distintos como pide el
> enunciado. Se generan **una sola vez**, al crear la partida, y se guardan
> en las columnas `rango_menos` y `rango_mas`, porque la pista 1 tiene que
> seguir siendo la misma al retomar la partida."

**E2. "¿Cómo se calcula el tiempo de la partida?"**
> "Es tiempo **efectivo**: suma los tramos jugados y no cuenta el tiempo
> interrumpido. Se hace en el servidor con dos columnas: `tiempo_segundos`,
> que es el tiempo acumulado, e `inicio_tramo`, que es el momento en que
> arrancó el tramo en curso. Cuando se interrumpe, se suma el tramo hasta ese
> momento y `inicio_tramo` queda en NULL, que es el reloj pausado. Cuando se
> retoma, `inicio_tramo` vuelve a tener valor. Y si el jugador simplemente se
> va sin interrumpir, el tramo se cierra en el momento de su último intento
> registrado, así que el tiempo en que estuvo ausente tampoco se cuenta."

**E3. "¿Por qué el ranking usa el tiempo y no la fecha?"**
> "Porque el enunciado pide ordenar por tiempo de partida y las partidas se
> pueden jugar en momentos distintos. El tiempo efectivo es lo justo: si
> dos jugadores acertan en partidas de 20 y 60 segundos, el primero fue más
> rápido, aunque el segundo haya jugado hoy y el otro ayer."

**E4. "¿Qué pasa si dos jugadores tienen el mismo tiempo?"**
> "Queda arriba el que terminó antes; si coinciden también las fechas, se
> ordena alfabéticamente para que el orden sea estable. Está documentado
> como ambigüedad 13."

**E5. "¿Cómo se que el jugador no gana truchando?"**
> "No se puede: X se genera con `random_int`, que usa un generador criptográficamente
> seguro, y vive en el servidor. El cliente nunca lo ve hasta que termina la
> partida."

## F. Sobre el front-end

**F1. "¿Por qué `fetch` y no jQuery?"**
> "Porque el enunciado pide JavaScript puro y porque `fetch` ya viene en los
> navegadores: no hace falta cargar ninguna librería externa. Uso `FormData`
> para mandar los datos y `Promise` con `then` y `catch` para manejar la
> respuesta y los errores."

**F2. "¿Cómo mostrás los errores?"**
> "Cada respuesta del endpoint trae un campo `mensaje` en JSON, y el
> JavaScript lo muestra en un `<div class="aviso aviso-error">`. Para los
> errores de validación del formulario, el servidor re-renderiza la página con
> el mensaje **debajo del campo** que falló."

**F3. "¿Cómo manejás el error si el servidor no responde?"**
> "El `catch` del `fetch` muestra un mensaje y vuelve a habilitar el botón
> del intento, para que el jugador pueda reintentar."

**F4. "¿El CSS es propio?"**
> "Sí, no usé Bootstrap ni ninguna otra librería. Está en `css/estilos.css`,
> con variables CSS para los colores y las medidas, `flexbox` y `grid` para
> las distribuciones, y media queries para que se vea bien en el celular."

**F5. "¿Cómo es la estructura del HTML?"**
> "HTML5 semántico: `<header>` con la navegación, `<main>` con el contenido,
> `<footer>`, `<form>` con `<label>` para cada campo, `<table>` para las
> tablas de datos y `<ul>` para las listas. Todo etiquetado, para que se pueda
> navegar con el teclado y con lector de pantalla."

## G. Sobre las pruebas

**G1. "¿Cómo probaste que funciona?"**
> "Hice tres tipos de pruebas. Una **prueba funcional por HTTP** con `curl`,
> que simula el flujo completo: registro, login, creación de partida, los 12
> intentos, la aparición de las pistas, la interrupción, el vencimiento y el
> ranking. Una **verificación automática de 39 comprobaciones** contra el
> enunciado, escrita en PHP: por ejemplo, generé 30 partidas seguidas y
> comprobé que X siempre cae dentro del rango del nivel, y que Y y Z están
> entre 41 y 79 y nunca son iguales. Y una **prueba de humo** de las 9
> páginas y los 4 endpoints, que no devuelve ningún error 500."

**G2. "¿Qué bugs encontraste?"**
> "Dos míos, y están contados en el resumen de actividades porque explican
> por qué probé tanto. El primero: en el `INSERT` de la partida, la cadena
> de tipos del `bind_param` tenía 7 letras para 9 parámetros, y eso provocaba
> un error fatal al crear una partida. El segundo: el orden de los tipos
> estaba mal y el campo `nivel`, que es texto, se enlazaba como entero; la
> base guardaba el nivel vacío y las partidas perdían la dificultad. Lo detecté
> porque el título de la pantalla decía 'Partida nivel' sin el nivel."

**G3. "¿Cómo verificaste que el script SQL funciona?"**
> "Borré la base entera, ejecuté el script desde cero y comprobé que creaba
> las cuatro tablas, las claves foráneas y los 195 países sin un solo error.
> Antes de borrarla hice un backup con `mysqldump` y después restauré los
> datos."

**G4. "¿Qué probaste con la seguridad?"**
> "Que el endpoint de intento rechaza un token CSRF inválido, una partida que
> no es del jugador y una partida que ya terminó; que la partida vencida no
> se puede retomar; y que una partida ajena no se puede ver desde la URL de
> `resultado.php`."

---

# 5. Preguntas incómodas (las que seguro te van a preguntar)

**H1. "¿Qué le faltaría a la aplicación?"**
> "Para el alcance del enunciado, nada: están las nueve páginas, las cuatro
> pistas, la interrupción con su límite y su vencimiento, el ranking y las
> estadísticas. Si lo extendía, me gustaría agregar un tablero general de
> récords entre todos los jugadores y exportar el ranking, pero el enunciado
> no lo pide y no quise agregar funcionalidades de más."

**H2. "¿Qué harías distinto si lo empezaras de nuevo?"**
> "Empezaría escribiendo los tests desde el principio, en vez de construirlos
> al final. Y separaría mejor las clases de dominio de las de acceso a datos:
> ahora `Partida` hace las dos cosas, y si mañana quiero cambiar de base de
> datos tendría que tocar la clase de juego."

**H3. "¿Qué pasa si dos personas se registran al mismo tiempo con el mismo
nombre?"**
> "La comprobación en PHP puede dar una falsa alarma entre las dos, pero el
> índice `UNIQUE` de la base es la garantía real: el segundo INSERT falla con
> un error de clave duplicada, y en `Usuario::registrar()` lo traduzco a un
> mensaje claro para el jugador en vez de mostrarle un error técnico."

**H4. "¿Por qué no usaste un framework?"**
> "Porque el enunciado da la opción de usarlos, pero también da por hecho
> que se apliquen las buenas prácticas de la cursada, y la cátedra trabaja PHP
> orientado a objetos sin frameworks. Además así se ve con más claridad el
> manejo de sesiones, de la base y del AJAX, que es justo lo que se evalúa."

**H5. "¿Qué tan seguro es un hash bcrypt?"**
> "Es una de las formas más recomendadas para contraseñas: usa una sal
> aleatoria, un costo configurable y es lento a propósito. No es lo mismo que
> cifrar, que sería reversible; para guardar contraseñas lo correcto es un
> hash con sal, y eso es lo que hace `password_hash`. Aun así, en producción
> conviene agregar un límite de intentos de login, que en este proyecto no
> implementé porque el enunciado no lo pedía."

**H6. "¿El token CSRF no es una funcionalidad extra que no pedían?"**
> "Es una medida de seguridad, no una funcionalidad: el jugador no ve nada
> distinto. Lo aclaro en el documento de ambigüedades, en la ambigüedad 14,
> precisamente para que se vea que fue una decisión consciente."

---

# 6. Si te preguntan algo que no sabés

Frase honesta y útil:

> "Eso no lo implementé porque el enunciado no lo pedía, pero lo puedo
> resolver de esta forma: …"

o, si es algo que sí está hecho y no te acordás del detalle:

> "Está resuelto en `clases/Partida.php`, en el método `registrarIntento()`.
> Lo que hace es exactamente eso."

Nunca inventes un resultado de una prueba: si lo ejecutaste, decí "lo probé y
funcionó"; si no, decí "esa parte la verifiqué por código".

---

# 7. Cierre de la exposición

> "Con esto termino. La aplicación permite registrarse, iniciar sesión con la
> opción de recordar el usuario, jugar partidas de 12 intentos con cuatro
> pistas, interrumpirlas y retomarlas en el mismo estado con un plazo de 10
> días, ver el ranking por nivel y las estadísticas personales. Está hecha en
> PHP orientado a objetos con `mysqli` y consultas preparadas, HTML5, CSS3
> propio y JavaScript con AJAX, y la base `adivine_williams` se crea con el
> script que va adjunto. Las ambigüedades del enunciado están resueltas y
> documentadas. Gracias, ¿tienen alguna pregunta?"

---

# 8. Checklist final (5 minutos antes)

- [ ] Apache y MySQL encendidos.
- [ ] La aplicación abre en la URL correcta.
- [ ] Un usuario con partidas ganadas para que el ranking se vea poblado.
- [ ] Navegador maximizado, sin ventanas de developer tools abiertas.
- [ ] Editor de texto con la carpeta `adivine/` a mano.
- [ ] Terminal con `cd C:\xampp\mysql\bin` listo.
- [ ] phpMyAdmin abierto en `adivine_williams`.
- [ ] Leíste el resumen de ambigüedades (es lo que más seguro te preguntan).
- [ ] Tenés claros los dos bugs que encontraste (dan una buena impresión de
      que probaste de verdad).
