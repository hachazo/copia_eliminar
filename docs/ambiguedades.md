# Ambigüedades del enunciado y cómo se resolvieron

El enunciado oficial deja varios puntos sin especificar. Este documento registra
cada ambigüedad detectada y la decisión tomada en la implementación, para que
pueda explicarse en la defensa oral.

Todas las decisiones se tomaron de forma **conservadora** (lo más cercano al
texto del enunciado) y se aplicaron **de igual forma en todo el código**.

---

## 1. El orden del ranking

**Qué dice el enunciado:** «ranking de jugadores que acertaron el número de
acuerdo al nivel de dificultad seleccionado por el jugador, ordenado por tiempo
de partida **descendente** (el más rápido primero)».

**La contradicción:** "descendente" y "el más rápido primero" no pueden ser
ciertos al mismo tiempo: si se ordenara de forma descendente, el más lento
quedaría primero.

**Decisión:** se interpreta como **menor tiempo primero** (orden ascendente),
que es lo que explica la aclaración entre paréntesis y lo que tiene sentido
para un ranking de velocidad. Cada jugador aparece **una sola vez**, con su
mejor tiempo en ese nivel, y la fila del jugador con la sesión abierta se
resalta.

*Implementación:* `clases/Ranking.php` → `Ranking::porNivel()`.

## 2. Qué es el "tiempo de partida"

**Qué dice el enunciado:** «informar el resultado del juego y el tiempo que duró
la partida».

**La ambigüedad:** si el jugador interrumpe la partida y vuelve al día
siguiente, ¿el tiempo incluye la noche que estuvo away?

**Decisión:** el tiempo es **efectivo**: suma los tramos realmente jugados y
**no cuenta** el tiempo en que la partida estuvo interrumpida. Se calcula
siempre en el servidor.

Además, si el jugador cierra el navegador sin interrumpir, el tramo de juego se
cierra en el momento de su **último intento registrado**, de modo que el tiempo
en que estuvo ausente tampoco se cuenta.

*Implementación:* `clases/Partida.php` → `acumularTiempoHasta()`,
`prepararParaJugar()`, `interrumpir()` y `retomar()`, con las columnas
`tiempo_segundos` (tiempo acumulado) e `inicio_tramo` (reloj en pausa).

## 3. Límite de 3 partidas interrumpidas

**Qué dice el enunciado:** «El jugador puede interrumpir hasta 3 partidas».

**La ambigüedad:** ¿el límite es de partidas interrumpidas *simultáneas* o de
interrupciones *totales*? El enunciado aclara que «una partida puede
interrumpirse todas las veces que el jugador lo desee», así que el límite
tiene que ser de partidas simultáneas.

**Decisión:** se permiten como máximo **3 partidas en estado "interrumpida" al
mismo tiempo**. Al intentar interrumpir una cuarta, la operación se rechaza con
un mensaje que explica qué hacer. Además, solo puede haber **una partida en
curso** por jugador: si hay una abierta, la página de nueva partida la ofrece
para continuar o concluir en lugar de crear otra.

*Implementación:* `clases/Partida.php` → `contarInterrumpidas()`;
`ajax/interrumpir.php`; `inicio.php` y `nueva_partida.php` (avisos).

## 4. Vencimiento de las partidas a los 10 días

**Qué dice el enunciado:** «Una partida interrumpida deberá ser continuada o
finalizada dentro de los próximos 10 días. Si pasado ese período [...] la
partida se dará por perdida».

**Las ambigüedades:** (a) ¿desde qué momento se cuentan los 10 días? (b) ¿qué
pasa con las partidas que el jugador dejó *en curso* (sin interrumpir)?

**Decisiones:**

- Los 10 días se cuentan **desde la última actividad registrada** de la
  partida: el último intento, la interrupción o la reanudación. Retomar una
  partida reinicia el plazo, porque el jugador vuelve a estar en juego.
- El vencimiento se aplica **también a las partidas en curso**: si el jugador
  no vuelve a su partida en 10 días, se da por perdida. Si no, esa partida
  bloquearía para siempre la posibilidad de empezar otra (solo puede haber una
  en curso).
- La verificación se hace **al iniciar sesión y al cargar la página inicial**
  (en realidad, al cargar cualquier página privada). **No hace falta ninguna
  tarea programada** en el servidor.
- Al vencer, la partida pasa al estado `perdida` con resultado `vencida`, la
  fecha de fin registrada es el día en que venció el plazo y el tiempo de juego
  queda congelado.

*Implementación:* `clases/Partida.php` → `estaVencida()`, `vencer()`,
`vencerVencidas()`; `includes/control_sesion.php`; `index.php`.

## 5. Qué cuenta como "partida jugada"

**Qué dice el enunciado:** «para cada nivel de dificultad, el total de partidas
jugadas y los tiempos mínimo y máximo utilizados para adivinar un número».

**Las ambigüedades:** ¿cuenta una partida en la que el jugador no adivinó? ¿Y
el tiempo mínimo y máximo se calcula con todas las partidas o solo con las
ganadas?

**Decisiones:**

- **Partida jugada** = toda partida terminada: ganada, perdida por agotar los 12
  intentos o vencida por plazo.
- Los **tiempos mínimo y máximo** se calculan **solo con las partidas en las que
  el jugador adivinó el número** (el enunciado habla de "tiemtos utilizados
  para adivinar"). Si el jugador no ganó ninguna, se muestra "—".

*Implementación:* `clases/Estadisticas.php` → `Estadisticas::porUsuario()`.

## 6. Qué partida se muestra en la bienvenida

**Qué dice el enunciado:** «se deberá mostrar un mensaje de bienvenida con la
fecha de su última partida junto con el resultado (si adivinó o no adivinó)».

**La ambigüedad:** ¿"última partida" incluye las que están pendientes? ¿Y cómo
se informa una partida vencida?

**Decisiones:**

- Se muestra la última partida **terminada** (con cualquier resultado). Si el
  jugador todavía no terminó ninguna, se le muestra el mensaje de **primera
  vez**.
- Las partidas vencidas se informan como **"no adivinó"**, porque el jugador
  efectivamente no adivinó el número.

*Implementación:* `clases/Partida.php` → `ultimaTerminada()`;
`bienvenida.php`.

## 7. Qué valores cuentan como intento

**Qué dice el enunciado:** «El jugador dispone de 12 oportunidades» y
«la lista de números arriesgados en los intentos realizados».

**La ambigüedad:** ¿qué pasa si el jugador escribe algo que no es un número? ¿Un
número fuera del rango del nivel?

**Decisiones:**

- Solo se acepta un **entero positivo**. Un valor no numérico (o no entero, o
  menor o igual a cero) **no consume intento**: se devuelve un mensaje de error
  y la partida sigue igual.
- **Cualquier entero válido cuenta como intento**, aunque esté fuera del rango
  del nivel: el riesgo es del jugador y le debe costar una oportunidad.

*Implementación:* `clases/Validador.php` → `enteroPositivo()`;
`ajax/intento.php`.

## 8. Cuándo aparece cada pista

**Qué dice el enunciado:** «Si el jugador no acertó en los 3 primeros intentos,
la aplicación deberá dar la segunda ayuda [...] en la tercera ayuda [...] si el
jugador no acertó en los 6 primeros intentos [...] si el jugador no acertó en
los 9 primeros intentos [...]».

**La ambigüedad:** ¿la pista aparece *en* el tercer fallo o *después* de él?

**Decisión:** la segunda pista se muestra a partir del **cuarto** intento (es
decir, cuando ya se fallaron los tres primeros), la tercera a partir del
séptimo y la cuarta a partir del décimo. Es decir, la pista está disponible
exactamente cuando se cumplieron los 3, 6 o 9 fallos que pide el enunciado.

La primera pista (el rango) está disponible desde el comienzo.

*Implementación:* `clases/Partida.php` → `obtenerPistas()`, que deriva las
pistas del número secreto y de la cantidad de intentos fallados (por eso no
hace falta guardarlas en la base de datos).

## 9. La primera pista: los valores Y y Z

**Qué dice el enunciado:** «informar el rango (X-Y, X+Z) dentro del que se
encuentra el número X, donde Y y Z son números aleatorios distintos mayores que
40 y menores que 80».

**La ambigüedad:** ¿Y y Z se vuelven a generar cada vez que el jugador retoma la
partida?

**Decisión:** Y y Z se generan **una sola vez**, al crear la partida, y se
guardan en la base de datos (`rango_menos` y `rango_mas`). Al retomar la
partida se siguen mostrando los mismos valores, tal como exige el enunciado
al pedir que la partida se retome "en el mismo estado en el que estaba".

*Implementación:* `clases/Partida.php` → `crear()`.

## 10. El correo electrónico no tiene que ser único

**Qué dice el enunciado:** el nombre de usuario "debe ser único en la base de
datos", pero no pide lo mismo del correo.

**Decisión:** el correo **no es único** (la tabla no tiene restricción `UNIQUE`
sobre `email`). Solo el nombre de usuario es único, y esa unicidad la
garantiza la base de datos con una clave `UNIQUE`, además de la comprobación
en PHP y la verificación por AJAX.

## 11. Partida en curso abandonada (decisión complementaria)

**La ambigüedad:** el enunciado solo pone el plazo de 10 días a las partidas
*interrumpidas*.

**Decisión:** el plazo se aplica también a las partidas **en curso** (ver el
punto 4). Si el jugador tiene una partida en curso y pide una nueva, la
aplicación no lo bloquea: le ofrece **concluir la anterior** (queda como "no
adivinó") o seguir con ella.

*Implementación:* `nueva_partida.php`; `clases/Partida.php` → `enCursoPorUsuario()`.

## 12. La cookie de "recordar usuario" al cerrar sesión

**La ambigüedad:** ¿la cookie se borra al cerrar sesión?

**Decisión:** la cookie **se conserva**, porque guarda **solo el nombre de
usuario** (nunca la contraseña) y el enunciado pide que la próxima vez el
jugador "solamente deba ingresar su contraseña". Desmarcar la casilla
"Recordar mi nombre de usuario" en el login sí la borra, y el enlace "Usar otra
cuenta" de la pantalla de login también.

*Implementación:* `includes/funciones.php` → `guardarUsuarioRecordado()`,
`borrarUsuarioRecordado()`; `logout.php`.

## 13. Empates en el ranking

**La ambigüedad:** dos jugadores pueden adivinar en el mismo segundo.

**Decisión:** a igual tiempo, queda **arriba el que terminó antes**. Si
coinciden también las fechas, se ordena alfabéticamente por nombre de usuario
para que el orden sea siempre estable.

*Implementación:* `clases/Ranking.php` → `ORDER BY t.mejor_tiempo ASC,
t.primera_fecha ASC, u.nombre_usuario ASC`.

## 14. Token CSRF (medida de seguridad)

**Decisión:** se agregó un **token CSRF** a los formularios y a las llamadas
AJAX. No es una funcionalidad pedida por el enunciado, sino una buena práctica
de seguridad (evita que un tercero envíe solicitudes en nombre del jugador).
Es invisible para el usuario y no cambia ninguna funcionalidad.

*Implementación:* `includes/funciones.php` → `tokenCsrf()`, `verificarCsrf()`.

---

## Resumen para la defensa

| # | Ambigüedad | Decisión |
|---|---|---|
| 1 | "descendente (el más rápido primero)" | Menor tiempo primero; un puesto por jugador con su mejor tiempo |
| 2 | Tiempo de partida | Tiempo efectivo: solo los tramos jugados |
| 3 | Límite de 3 interrumpidas | 3 simultáneas; una sola en curso |
| 4 | Vencimiento de 10 días | Desde la última actividad; se aplica también a las en curso |
| 5 | "Partida jugada" | Todas las terminadas; los tiempos, solo de las ganadas |
| 6 | Última partida | La última terminada; las vencidas, "no adivinó" |
| 7 | Qué cuenta como intento | Solo enteros positivos; fuera de rango también cuenta |
| 8 | Momento de las pistas | Tras fallar el 3.º, el 6.º y el 9.º intento |
| 9 | Valores Y y Z | Se generan una vez y se guardan |
| 10 | Correo electrónico | No es único |
| 11 | Partida en curso abandonada | También se vence a los 10 días; se puede concluir para empezar otra |
| 12 | Cookie al cerrar sesión | Se conserva (solo el nombre de usuario) |
| 13 | Empates en el ranking | Arriba el que terminó antes |
| 14 | Token CSRF | Incluido como buena práctica de seguridad |
