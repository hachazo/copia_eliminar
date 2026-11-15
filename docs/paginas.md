# Páginas web de la aplicación y función de cada una

Esta es la lista de las páginas principales que forman parte de la aplicación
"Adivine el número" y la función que cumple cada una dentro del sistema.

---

## 1. Páginas del jugador

### `index.php` — Inicio de sesión
Primera pantalla de la aplicación. Permite ingresar con el **nombre de usuario** y
la **contraseña**.

- Si el jugador ya tiene una sesión abierta, lo manda directo a la página de
  bienvenida.
- Incluye la casilla **"Recordar mi nombre de usuario"**: guarda **solo** el
  nombre de usuario en una cookie (nunca la contraseña), de modo que la próxima
  vez solamente hay que escribir la contraseña. El enlace **"Usar otra cuenta"**
  borra esa cookie.
- Valida el token CSRF, renueva el identificador de sesión
  (`session_regenerate_id(true)`) y no revela si el error fue en el usuario o en
  la contraseña.
- Enlace al formulario de registro.

### `registro.php` — Alta de jugador
Formulario de creación de cuenta con los cinco datos que pide el enunciado:
**nombre de usuario**, **correo electrónico**, **contraseña**, **fecha de
nacimiento** y **país de residencia**.

- El nombre de usuario se verifica por **AJAX** mientras se escribe (verde si
  está disponible, rojo si ya existe o si no cumple el formato).
- Todos los datos se validan **en el servidor**, campo por campo, y cada error
  se muestra junto al campo correspondiente.
- La contraseña se guarda **encriptada** con `password_hash()`.
- El país se elige de una lista cargada desde la tabla `paises`.

### `bienvenida.php` — Mensaje de bienvenida
Se muestra al iniciar sesión.

- Saluda al jugador por su nombre de usuario.
- Informa la **fecha de su última partida** y el **resultado** (si adivinó o no
  el número). Si todavía no terminó ninguna partida, muestra el mensaje de
  **primera vez**.
- Botones para ir a la página inicial o empezar a jugar.

### `inicio.php` — Página inicial del jugador
Es el centro de la aplicación y tiene las cuatro funcionalidades que pide el
enunciado:

1. **Iniciar una nueva partida** (enlace a `nueva_partida.php`).
2. **Retomar, continuar o concluir** una partida no finalizada o interrumpida:
   lista todas las partidas pendientes con su nivel, fechas, intentos usados,
   tiempo acumulado y estado, y ofrece los botones *Continuar*, *Retomar* y
   *Concluir*.
3. **Ver las estadísticas personales**: una tabla por nivel de dificultad con
   el total de partidas jugadas, las ganadas y los tiempos mínimo y máximo
   usados para adivinar.
4. **Cerrar sesión**.

Además avisa al jugador cuando tiene 3 partidas interrumpidas (el máximo) y
cuando una de sus partidas venció por el plazo de 10 días.

### `nueva_partida.php` — Elección del nivel
Pantalla para elegir la dificultad antes de empezar:

| Nivel | Rango del número X |
|---|---|
| Bajo | entre 1000 y 2999 |
| Medio | entre 8500 y 11500 |
| Alto | entre 15000 y 18000 |

- Explica las reglas de la partida (12 oportunidades y cuatro pistas).
- Si el jugador tiene una partida en curso, la muestra y le ofrece continuarla
  o concluirla en lugar de crear otra.
- Al confirmar, el **servidor** genera el número secreto X y los valores Y y Z
  de la primera pista, guarda la partida y redirige a `jugar.php`.

### `jugar.php` — Pantalla de juego
Es la pantalla donde se juega. Se divide en dos paneles:

- **Tu partida**: intentos realizados, intentos restantes, oportunidades
  totales, el campo para escribir el número, el botón **Adivinar** y el botón
  **Interrumpir la partida**, y la lista de **números arriesgados**.
- **Pistas**: la lista de **todas las pistas** recibidas hasta el momento.

- El número secreto X **no aparece en esta página**: solo se envía al navegador
  cuando la partida termina.
- Cada intento se manda por **AJAX** (`fetch`) y la respuesta trae el resultado
  y el estado actualizado, por lo que **la página nunca se recarga** mientras
  se juega.
- Si la partida estaba interrumpida, al abrirla se **retoma automáticamente**
  en el mismo estado (mismo X, mismas pistas, mismos intentos).
- Si la partida ya terminó o venció, redirige a la pantalla de resultado.

### `resultado.php` — Resultado de la partida
Pantalla final de la partida:

- Informa el **resultado**: si el jugador **adivinó** el número, si **no lo
  adivinó** (en cuyo caso muestra cuál era el número X) o si la partida **se dio
  por perdida** por el plazo de 10 días.
- Muestra la **duración** de la partida, los intentos realizados, el nivel y la
  fecha.
- Muestra el **ranking de los jugadores que acertaron en ese nivel**, ordenados
  de menor a mayor tiempo (el más rápido primero), con la fila del jugador
  actual resaltada.
- Botones para **volver a la página inicial** y para jugar otra partida.

### `logout.php` — Cierre de sesión
Destruye los datos de la sesión del jugador y lo devuelve al inicio de sesión.
La cookie de "recordar usuario" se conserva (solo contiene el nombre de
usuario).

---

## 2. Endpoints AJAX (`ajax/`)

No son páginas para el usuario: son servicios que devuelven **JSON** y se
consultan desde JavaScript con `fetch`.

| Archivo | Función |
|---|---|
| `ajax/verificar_usuario.php` | Indica si un nombre de usuario está disponible (se usa en el registro mientras se escribe). |
| `ajax/intento.php` | Registra un intento: valida el número, lo guarda en la base, actualiza el estado de la partida y devuelve el resultado con los intentos, las pistas y los números arriesgados. |
| `ajax/interrumpir.php` | Interrumpe la partida en curso: pausa el reloj y la deja lista para retomarse. Avisa si ya hay 3 partidas interrumpidas. |
| `ajax/finalizar.php` | Concluye una partida pendiente sin adivinar el número (resultado "no adivinó"). |

Todos validan la sesión, el **token CSRF** y que la partida pertenezca al
jugador con la sesión abierta.

---

## 3. Archivos de apoyo

| Archivo | Función |
|---|---|
| `config/config.php` | Datos de conexión a la base, ruta del proyecto, zona horaria y configuración de la cookie. |
| `includes/inicializar.php` | Arranque común: configuración, autocarga de clases, sesión y manejador de errores. |
| `includes/control_sesion.php` | Control de acceso a las páginas privadas y verificación de las partidas vencidas. |
| `includes/cabecera.php` / `includes/pie.php` | Encabezado (navegación) y pie comunes. |
| `includes/funciones.php` | Funciones de ayuda: escape de salida, URLs, mensajes, token CSRF, cookie y formato de fechas y tiempos. |
| `clases/*.php` | Las clases del modelo (ver la sección siguiente). |
| `css/estilos.css` | Hoja de estilos propia de la aplicación. |
| `js/registro.js`, `js/juego.js`, `js/inicio.js` | JavaScript puro del cliente. |
| `sql/adivine_williams.sql` | Script de creación de la base de datos y de todas las tablas. |

---

## 4. Clases (programación orientada a objetos)

Una clase por archivo, con propiedades privadas y una responsabilidad por
método:

| Clase | Responsabilidad |
|---|---|
| `Conexion` | Conexión con la base y consultas preparadas (`prepare` + `bind_param`). |
| `Validador` | Reglas de validación de los datos de entrada, con el mensaje de error concreto. |
| `Usuario` | Registro, autenticación y búsqueda de jugadores. |
| `Pais` | Catálogo de países de residencia. |
| `Intento` | Intentos realizados en una partida. |
| `Partida` | Toda la lógica del juego: número secreto, pistas, intentos, tiempos, interrupción, retoma y vencimiento. |
| `Ranking` | Ranking de jugadores por nivel de dificultad. |
| `Estadisticas` | Estadísticas personales por nivel de dificultad. |

---

## 5. Diagrama del recorrido del jugador

```
        index.php  (login)
             │  (nombre de usuario + contraseña)
             ▼
        bienvenida.php  ──►  inicio.php  ◄──────────────┐
                             │      │                  │
                             │      ├──► nueva_partida.php ──► jugar.php ──► resultado.php
                             │      │         (nivel)           │              (resultado + ranking)
                             │      └──► (pendientes) ──────────┘
                             ▼
                        [Pistas, intentos, números arriesgados]
```

| Página | Permisos |
|---|---|
| `index.php`, `registro.php`, `logout.php` | Público |
| `bienvenida.php`, `inicio.php`, `nueva_partida.php`, `jugar.php`, `resultado.php` | Requiere sesión iniciada |
