# Plan de desarrollo — "Adivine el número"

Proyecto integrador · Examen final regular · **Laboratorio de Programación y Lenguajes**
UNPSJB — Facultad de Ingeniería · Alumno: **WILLIAMS**

> Documento aprobado en la Fase 0. Es la guía de trabajo de todo el proyecto:
> si una implementación se aparta de este plan, debe justificarse y anotarse acá.

---

## 1. Objetivo

Aplicación web (PHP + MySQL/MariaDB + HTML5 + CSS3 + JavaScript) que permita jugar a
adivinar un número **X** generado por el servidor, con pistas progresivas, 12 intentos
por partida, posibilidad de interrumpir y retomar, ranking por nivel y estadísticas
personales.

**Base de datos:** `adivine_williams` (debe incluir el apellido del alumno).

**Ejecución:** XAMPP — Apache + PHP + MariaDB, dentro de `htdocs`, en `http://localhost/adivine/`.

---

## 2. Stack (obligatorio, no cambiar sin consultar)

- PHP orientado a objetos, **una clase por archivo**, sin frameworks ni Composer.
- MySQL/MariaDB con extensión `mysqli` (interfaz orientada a objetos) y **consultas preparadas**.
- HTML5 semántico, **CSS3 propio** (sin Bootstrap), **JavaScript puro** (sin jQuery).
- AJAX con `fetch`.
- Sesiones con `$_SESSION` y `setcookie` para "recordar usuario".
- Código, comentarios, tablas, columnas y textos de interfaz **en español**
  (identificadores sin tildes ni ñ).
- Zona horaria fija `America/Argentina/Buenos_Aires`.

---

## 3. Arquitectura en capas

```
[ Páginas PHP ]  →  [ Clases (POO) ]  →  [ MySQL vía mysqli ]
      ↑                   ↑
[includes/] inicialización, control de sesión, cabecera/pie, helpers
[ ajax/ ] endpoints JSON consumidos con fetch()
```

Reglas:

- Las páginas **no** contienen lógica de negocio: rutean, piden datos a las clases y los muestran.
- Toda la lógica del juego (X, pistas, intentos, tiempos, vencimiento) vive en `clases/Partida.php`.
- `includes/control_sesion.php` se incluye al inicio de cada página privada: sin sesión → `index.php`.
- Toda salida de datos al navegador pasa por el helper `e()` (`htmlspecialchars`).
- Autocarga de clases con `spl_autoload_register` (carpeta `clases/`).

**Flujo del jugador**

```
index.php (login) → bienvenida.php → inicio.php ⇄ nueva_partida.php → jugar.php → resultado.php → inicio.php
```

---

## 4. Modelo de datos definitivo

Base `adivine_williams` (utf8mb4 / InnoDB). Script `sql/adivine_williams.sql` con
`CREATE DATABASE IF NOT EXISTS`, `USE`, y por cada tabla `DROP TABLE IF EXISTS` + `CREATE TABLE`.

### `paises`
| Columna | Tipo | Notas |
|---|---|---|
| `id` | INT UNSIGNED AI | PK |
| `nombre` | VARCHAR(80) NOT NULL | UNIQUE — lista completa de países |

### `usuarios`
| Columna | Tipo | Notas |
|---|---|---|
| `id` | INT UNSIGNED AI | PK |
| `nombre_usuario` | VARCHAR(30) NOT NULL | UNIQUE — regex `^[A-Za-z0-9]{8,30}$` |
| `email` | VARCHAR(120) NOT NULL | no único (ver ambigüedad 10) |
| `clave_hash` | VARCHAR(255) NOT NULL | `password_hash()` |
| `fecha_nacimiento` | DATE NOT NULL | válida y no futura |
| `id_pais` | INT UNSIGNED NOT NULL | FK → `paises` |
| `fecha_registro` | DATETIME NOT NULL | |

### `partidas`
| Columna | Tipo | Notas |
|---|---|---|
| `id` | INT UNSIGNED AI | PK |
| `id_usuario` | INT UNSIGNED NOT NULL | FK → `usuarios`, `ON DELETE CASCADE` |
| `nivel` | ENUM('bajo','medio','alto') | |
| `numero_secreto` | INT UNSIGNED NOT NULL | **X**: nunca viaja al navegador hasta el final |
| `rango_menos` | INT UNSIGNED NOT NULL | **Y** (41–79) |
| `rango_mas` | INT UNSIGNED NOT NULL | **Z** (41–79), Y ≠ Z |
| `estado` | ENUM('en_curso','interrumpida','finalizada','perdida') | |
| `resultado` | ENUM('acerto','no_acerto','vencida') NULL | NULL mientras la partida no termina |
| `tiempo_segundos` | INT UNSIGNED DEFAULT 0 | tiempo efectivo acumulado |
| `inicio_tramo` | DATETIME NULL | NULL ⇒ reloj pausado (partida interrumpida) |
| `fecha_inicio` | DATETIME NOT NULL | |
| `fecha_ultima_actividad` | DATETIME NOT NULL | base del vencimiento de 10 días |
| `fecha_fin` | DATETIME NULL | |

Índices: `(id_usuario, estado)` y `(nivel, resultado, tiempo_segundos)` (ranking).

### `intentos`
| Columna | Tipo | Notas |
|---|---|---|
| `id` | INT UNSIGNED AI | PK |
| `id_partida` | INT UNSIGNED NOT NULL | FK → `partidas`, `ON DELETE CASCADE` |
| `nro_intento` | TINYINT UNSIGNED NOT NULL | UNIQUE junto a `id_partida` |
| `numero` | INT UNSIGNED NOT NULL | número arriesgado |
| `fecha_hora` | DATETIME NOT NULL | |

### Máquina de estados

```
                    ┌──────────────┐
     nueva ────────▶│  en_curso    │── intento = X ─────────▶ finalizada (acerto)
                    └──────┬───────┘── 12 intentos agotados ─▶ finalizada (no_acerto)
                           │ interrumpir
                           ▼
                    ┌──────────────┐   retomar    ┌──────────────┐
                    │ interrumpida │────────────▶│  en_curso    │
                    └──────┬───────┘             └──────────────┘
                           │ concluir sin adivinar ▶ finalizada (no_acerto)
                           │ 10 días vencidos      ▶ perdida (vencida)
                           ▼
                        perdida
```

Reglas: una sola partida `en_curso` por usuario; máximo 3 partidas `interrumpida` simultáneas.
El estado vive siempre en la base de datos (no en la sesión) para poder retomar días después.

### Cálculo del tiempo (tiempo efectivo)

Método único `Partida::acumularTiempoHasta($momento)`: suma `momento − inicio_tramo` a
`tiempo_segundos` y deja `inicio_tramo = $momento`.

| Momento | Acción |
|---|---|
| Se crea la partida | `inicio_tramo = ahora` |
| Cada intento | cierra el tramo en el instante del intento → el tiempo entre intentos cuenta como juego |
| Se carga `jugar.php` de una partida `en_curso` | cierra el tramo en `fecha_ultima_actividad` (no en "ahora") y reabre en "ahora" → el tiempo en que el jugador estuvo ausente **no** cuenta |
| Interrumpir | cierra el tramo en "ahora", `inicio_tramo = NULL` (reloj pausado) |
| Retomar | `inicio_tramo = ahora` (reloj reactivado) |
| Finalizar | cierra el tramo en "ahora" |

---

## 5. Páginas

| Archivo | Función | Acceso |
|---|---|---|
| `index.php` | Inicio de sesión (usuario + contraseña + "Recordar usuario"). Con sesión activa → `inicio.php`. | público |
| `registro.php` | Formulario de registro + verificación AJAX de disponibilidad del nombre de usuario. | público |
| `bienvenida.php` | Mensaje de bienvenida + fecha y resultado de la última partida (o mensaje de primera vez). | privado |
| `inicio.php` | Página inicial: nueva partida, partidas pendientes (retomar/continuar/concluir), estadísticas por nivel, cerrar sesión. | privado |
| `nueva_partida.php` | Selección de nivel → crea la partida → `jugar.php`. | privado |
| `jugar.php` | Pantalla de juego: rango, pistas, intentos realizados y restantes, números arriesgados, campo de intento, botón interrumpir. | privado |
| `resultado.php` | Resultado, tiempo, X si no adivinó, ranking del nivel, enlace a `inicio.php`. | privado |
| `logout.php` | Destruye la sesión y vuelve a `index.php`. | público |

**Incluidos:** `includes/inicializar.php`, `includes/control_sesion.php`, `includes/cabecera.php`,
`includes/pie.php`, `includes/funciones.php` (helpers `e()`, `url()`, `redirigir()`, mensajes flash, CSRF).

---

## 6. Endpoints AJAX

| Endpoint | Datos | Respuesta JSON | Lo usa |
|---|---|---|---|
| `ajax/verificar_usuario.php` | POST `nombre_usuario` | `{disponible, mensaje}` | `registro.php` / `js/registro.js` |
| `ajax/intento.php` | POST `id_partida`, `numero` | `{ok, mensaje, acertaste, intentos_realizados, intentos_restantes, numeros_arriesgados[], pistas[], finalizada, resultado, numero_secreto?, tiempo_segundos, redireccion?}` | `jugar.php` / `js/juego.js` |
| `ajax/interrumpir.php` | POST `id_partida` | `{ok, mensaje, redireccion}` | `jugar.php` |
| `ajax/finalizar.php` | POST `id_partida` | `{ok, mensaje, redireccion}` | `jugar.php` e `inicio.php` |

Todos devuelven JSON (`application/json; charset=utf-8`), validan sesión + propiedad de la partida
+ token CSRF, y usan consultas preparadas.

---

## 7. Clases (una por archivo, propiedades privadas)

| Clase | Responsabilidad |
|---|---|
| `Conexion` | Envoltorio de `mysqli`: conexión única, `consultar()` con `prepare`+`bind_param`, `fila()`, `todas()`, `valor()`, `ultimoId()`. Fija `SET time_zone = '-03:00'`. |
| `Validador` | Reglas de validación estáticas con mensaje de error concreto. |
| `Usuario` | `registrar()`, `autenticar()`, `existeNombre()`, `buscarPorNombre()`, `ultimaPartida()`. |
| `Pais` | `listar()` para el `<select>`, `existe()`. |
| `Intento` | `registrar()`, `listarPorPartida()`. |
| `Partida` | Toda la lógica del juego: `crear()`, `registrarIntento()`, `obtenerPistas()`, `interrumpir()`, `retomar()`, `concluir()`, `vencer()`, `estaVencida()`, tiempos. |
| `Ranking` | `porNivel($nivel)`: aciertos con mejor tiempo por jugador, puesto y marca del jugador actual. |
| `Estadisticas` | `porUsuario($id)`: por nivel, partidas jugadas y tiempo mínimo/máximo (solo ganadas). |

---

## 8. Requisitos → dónde se cumplen

| # | Requisito | Dónde |
|---|---|---|
| 1 | Registro con los 5 campos | `registro.php` |
| 2 | Usuario ≥8 alfanuméricos sin especiales | `Validador::nombreUsuario()` + `js/registro.js` |
| 3 | Nombre de usuario único | `Usuario::existeNombre()` + `UNIQUE` + AJAX |
| 4 | Clave ≥8 alfanuméricos, encriptada | `Validador::clave()`, `password_hash()`/`password_verify()` |
| 5 | Email, fecha de nacimiento y país válidos | `Validador::email()/fechaNacimiento()/pais()` |
| 6 | Login usuario + contraseña | `index.php` + `Usuario::autenticar()` |
| 7 | Cookie "recordar usuario" (solo usuario) | `index.php` + `setcookie` con `HttpOnly` |
| 8 | Próxima vez solo se pide la contraseña | `index.php` precarga el usuario desde la cookie |
| 9 | Bienvenida con fecha y resultado de la última partida | `bienvenida.php` + `Usuario::ultimaPartida()` |
| 10 | Mensaje de primera vez | `bienvenida.php` |
| 11 | Iniciar nueva partida | `inicio.php` → `nueva_partida.php` |
| 12 | Retomar/continuar/concluir no finalizadas | `inicio.php`, `jugar.php`, `ajax/finalizar.php` |
| 13 | Estadísticas personales por nivel | `inicio.php` + `Estadisticas` |
| 14 | Cerrar sesión | `logout.php` |
| 15 | Niveles bajo/medio/alto con sus rangos | `nueva_partida.php` + `Partida::crear()` con `random_int()` |
| 16 | X nunca al navegador hasta el final | `Partida` no expone `numero_secreto` en el JSON del juego |
| 17 | 12 oportunidades | `Partida::MAX_INTENTOS = 12` |
| 18 | Pista 1: rango (X−Y, X+Z), Y≠Z, 41–79 | `Partida::obtenerPistas()`; Y y Z se generan una vez |
| 19 | Pista 2: divisible por 2,3,5,7 (tras fallar 3) | `Partida::obtenerPistas()` |
| 20 | Pista 3: paridad de centenas y decenas (tras fallar 6) | `Partida::obtenerPistas()` |
| 21 | Pista 4: sumatoria de cifras (tras fallar 9) | `Partida::obtenerPistas()` |
| 22 | Visibles pistas, intentos, restantes, arriesgados | `jugar.php` + `js/juego.js` |
| 23 | Intentos por AJAX sin recargar | `ajax/intento.php` + `fetch` |
| 24 | Interrumpir y retomar en el mismo estado | `ajax/interrumpir.php`, `Partida::interrumpir()/retomar()` |
| 25 | Máximo 3 partidas interrumpidas | `Partida::contarInterrumpidas()` + mensaje |
| 26 | Vencimiento a los 10 días | `Partida::estaVencida()/vencer()` en login e `inicio.php` |
| 27 | Resultado y duración de la partida | `resultado.php` |
| 28 | Si no adivinó, mostrar X | `resultado.php` |
| 29 | Registrar resultado con todos los datos | `Partida::finalizar()` + tabla `intentos` |
| 30 | Ranking por nivel, el más rápido primero | `Ranking::porNivel()` + `resultado.php` |
| 31 | Enlace a la página inicial | `resultado.php` |
| 32 | BD `adivine_williams` | `sql/adivine_williams.sql` + `config/config.php` |
| 33 | Script SQL de creación | `sql/adivine_williams.sql` |
| 34 | Deliverables (manual, páginas, resumen, README) | `docs/`, `README.md` (Fase 7) |
| 35 | Buenas prácticas: HTML5, CSS3 propio, JS puro, AJAX, POO, SQL preparado, escape | Todo el proyecto |
| 36 | Zona horaria fija | `config/config.php` + `SET time_zone='-03:00'` |

---

## 9. Ambigüedades del enunciado — decisiones por defecto

Se documentan en detalle en `docs/ambiguedades.md`. Resumen:

| # | Ambigüedad | Decisión |
|---|---|---|
| 1 | "descendente (el más rápido primero)" | Se interpreta **menor tiempo primero**. Un puesto por jugador con su mejor tiempo en ese nivel; se resalta al jugador actual. |
| 2 | Tiempo de la partida | Tiempo efectivo: suma de los tramos jugados, sin contar el tiempo interrumpido. Se calcula en el servidor. |
| 3 | Límite de 3 interrumpidas | Máximo 3 en estado `interrumpida` a la vez; con 3 ya no se puede interrumpir otra. Solo una partida `en_curso` por jugador. |
| 4 | Vencimiento de 10 días | Se cuenta desde la última actividad registrada (último intento, interrupción o reanudación). Se verifica al iniciar sesión y al cargar `inicio.php`, sin tareas programadas. La partida pasa a `perdida`. |
| 5 | "Partida jugada" | Cuentan todas las terminadas: acertó, agotó los 12 intentos o venció. Tiempos mínimo y máximo: solo partidas ganadas (si no hay, "—"). |
| 6 | Última partida (bienvenida) | La última terminada, con cualquier resultado. Las vencidas se informan como "no adivinó". |
| 7 | Intentos | Solo se acepta un entero positivo; un valor no numérico no consume intento. Cualquier entero válido cuenta, aunque esté fuera de rango. |
| 8 | Momento de las pistas | Pista 2 al fallar el 3.º intento, 3 al fallar el 6.º, 4 al fallar el 9.º. Se derivan de X y de los intentos fallidos. |
| 9 | Rango de la pista 1 | Y y Z se generan una sola vez al crear la partida y se guardan; no se regeneran al retomar. |
| 10 | Correo | No se exige que sea único. |
| 11 | *(nueva)* Partida `en_curso` abandonada | Se le aplica el mismo vencimiento de 10 días por inactividad y, al pedir una nueva partida con una `en_curso` abierta, se ofrece "concluir la anterior (no adivinó)". |
| 12 | *(nueva)* Cookie al cerrar sesión | Persiste (solo el nombre de usuario). Desmarcar la casilla en el login la borra. |
| 13 | *(nueva)* Empate en el ranking | A igual tiempo, queda arriba quien terminó antes (menor `fecha_fin`). |
| 14 | *(nueva)* Seguridad CSRF | Token CSRF en formularios y endpoints AJAX (buenas prácticas, invisible para el usuario). |

---

## 10. Fases de trabajo

| Fase | Contenido | Entregable verificable |
|---|---|---|
| 1 | SQL + configuración + `Conexion` + `includes/` + CSS base + `AGENTS.md` | Script importado desde cero; consulta real a la BD |
| 2 | `Validador`, `Usuario`, `Pais`, `registro.php`, `index.php`, `logout.php` | Alta real de usuario y login con "recordar usuario" |
| 3 | `bienvenida.php`, `inicio.php` | Bienvenida con y sin partidas |
| 4 | `Partida`, `nueva_partida.php`, `jugar.php`, `ajax/intento.php`, `js/juego.js` | Partida completa con las 4 pistas |
| 5 | Interrupción, reanudación, límite de 3, vencimiento de 10 días, tiempo efectivo | Interrumpir → salir → volver → retomar igual |
| 6 | `resultado.php`, `Ranking`, `Estadisticas` | Ranking con tiempos y estadísticas completas |
| 7 | Revisión final + `docs/` + `README.md` + reimportación del SQL | Checklist final por requisito |

**Verificación:** `php -l` con `E:\xampp\php\php.exe -l` sobre cada PHP tocado; pruebas reales
contra Apache (`http://localhost/adivine/`) y con `E:\xampp\mysql\bin\mysql.exe -u root`.
No se afirma nada que no se haya ejecutado.
