# Manual de usuario — Adivine el número

Guía para usar la aplicación "Adivine el número" (proyecto integrador de
Laboratorio de Programación y Lenguajes, UNPSJB).

Las imágenes de este manual están en la carpeta `capturas/` de esta misma
carpeta `docs/`. Cada captura tiene un número: `NN_nombre.png`.

---

## 1. Antes de empezar

1. Iniciá **Apache** y **MySQL** desde el panel de control de XAMPP.
2. Abrí el navegador en `http://localhost/adivine/`.

> Si en tu equipo el puerto 80 está ocupado por otro programa, entrá por
> `http://localhost:8082/adivine/` (es el puerto que escucha tu Apache).

---

## 2. Crear una cuenta

Si todavía no tenés cuenta, entrá a **"No tengo cuenta, quiero registrarme"**.

![Pantalla de inicio de sesión con el enlace para registrarse](capturas/01_login.png)

Completá los cinco datos que pide el formulario:

| Campo | Qué se necesita |
|---|---|
| Nombre de usuario | Entre 8 y 30 letras o números, sin espacios ni símbolos. No puede repetirse. |
| Correo electrónico | Un correo válido. |
| Contraseña | Entre 8 y 72 letras o números. |
| Fecha de nacimiento | Una fecha válida que no sea futura. |
| País de residencia | Elegilo de la lista. |

![Formulario de registro completo](capturas/02_registro.png)

Mientras escribís el **nombre de usuario**, la aplicación te avisa si está
disponible:

![Verificación del nombre de usuario disponible](capturas/03_registro_disponible.png)

Si el nombre ya está en uso o no cumple el formato, aparece un mensaje en rojo.
Si algún otro dato tiene errores, el formulario los marca debajo del campo
correspondiente:

![Errores de validación del formulario de registro](capturas/04_registro_errores.png)

Cuando todos los datos están bien, apretá **Registrarme** y la aplicación te
manda al inicio de sesión con un aviso de que la cuenta fue creada.

---

## 3. Iniciar sesión

Escribí tu **nombre de usuario** y tu **contraseña** y apretá **Iniciar
sesión**.

![Formulario de inicio de sesión](capturas/05_login_formulario.png)

### Recordar usuario

Si dejás tildada la casilla **"Recordar mi nombre de usuario"**, la aplicación
guarda **solo tu nombre de usuario** en una cookie del navegador (nunca la
contraseña). La próxima vez que abras la aplicación aparecen tu nombre ya
cargado y solamente tenés que escribir la contraseña:

![Inicio de sesión con el usuario recordado y la casilla de recordar usuario](capturas/06_recordar_usuario.png)

Si sos otra persona, apretá el enlace **"Usar otra cuenta"** para borrar el
nombre guardado.

### Mensaje de bienvenida

Al entrar, la aplicación te saluda y te informa cómo terminó tu última
partida:

![Mensaje de bienvenida con la fecha y el resultado de la última partida](capturas/07_bienvenida.png)

Si es tu primera vez, aparece un mensaje de bienvenida especial:

![Mensaje de bienvenida de primera vez](capturas/08_bienvenida_primera_vez.png)

Apretá **"Ir a mi página inicial"** para seguir.

---

## 4. La página inicial

Desde acá podés hacer todo lo que permite el juego:

![Página inicial del jugador con las tres secciones](capturas/09_inicio.png)

### 4.1. Empezar una nueva partida

Apretá **"Iniciar una nueva partida"** y elegí el nivel de dificultad:

| Nivel | Rango del número X |
|---|---|
| Bajo | entre 1000 y 2999 |
| Medio | entre 8500 y 11500 |
| Alto | entre 15000 y 18000 |

![Pantalla de elección del nivel de dificultad](capturas/10_nueva_partida.png)

Apretá **"Empezar a jugar"**.

### 4.2. Retomar o concluir una partida pendiente

Si dejaste una partida a medias, aparece en **"Partidas pendientes"**, con su
nivel, la fecha, los intentos que hiciste, el tiempo que lleva y el estado.

![Listado de partidas pendientes con las opciones de continuar y concluir](capturas/11_inicio_pendientes.png)

- **Continuar / Retomar**: volvés a la partida exactamente donde la dejaste.
- **Concluir**: terminás la partida sin adivinar el número (queda registrada
  como "no adivinó").

Si tenés **3 partidas interrumpidas** (el máximo permitido), la aplicación te
avisa que tenés que retomar o concluir alguna antes de poder interrumpir otra.

### 4.3. Ver tus estadísticas

La sección **"Mis estadísticas"** muestra, para cada nivel:

- **Partidas jugadas**: cuántas terminaste (ganadas, perdidas o vencidas).
- **Partidas ganadas**.
- **Tiempo mínimo y máximo** que tardaste en *adivinar* un número en ese nivel.

![Tabla de estadísticas personales por nivel](capturas/12_inicio_estadisticas.png)

### 4.4. Cerrar sesión

Apretá **"Cerrar sesión"** (en el menú o en la tarjeta de nueva partida).

---

## 5. Jugar una partida

La pantalla de juego tiene dos paneles: a la izquierda tu partida y a la
derecha las pistas.

![Pantalla de juego con el rango, los contadores de intentos y la primera pista](capturas/13_jugar.png)

### Qué se ve siempre

- **Pistas**: todas las que recibiste hasta el momento.
- **Intentos realizados** y **intentos restantes**.
- **Números arriesgados**: la lista de todos los números que probaste.

### Las cuatro pistas

| # | Pista | Cuándo aparece |
|---|---|---|
| 1 | El rango (X−Y , X+Z) | Desde el comienzo |
| 2 | Si X es divisible por 2, 3, 5 y 7 | Cuando fallaste los 3 primeros intentos |
| 3 | Si la cifra de las centenas y la de las decenas son pares o impares | Cuando fallaste los 6 primeros intentos |
| 4 | La suma de las cifras de X | Cuando fallaste los 9 primeros intentos |

![Partida con las cuatro pistas recibidas](capturas/14_jugar_pistas.png)

### Cómo hacer un intento

Escribí el número en el campo **"Número que arriesgás"** y apretá **Adivinar**
(o Enter). La página **no se recarga**: al instante ves el resultado y los
contadores se actualizan.

- Si el número no es un entero positivo, la aplicación te avisa y **no gasta**
  un intento.
- Cualquier número, aunque esté fuera del rango del nivel, cuenta como
  intento.

Tenés **12 oportunidades**. Si se te terminan, la partida acaba y te dice cuál
era el número.

### Interrumpir la partida

Apretá **"Interrumpir la partida"** y confirmá. La partida queda pausada: podés
cerrar el navegador y seguir más adelante.

![Confirmación de la interrupción de la partida](capturas/15_jugar_interrumpir.png)

> Podés tener hasta **3 partidas interrumpidas** al mismo tiempo, y cada
> partida se puede interrumpir todas las veces que quieras. Una partida
> interrumpida se tiene que continuar o finalizar dentro de los **10 días
> siguientes**; pasado ese plazo se da por perdida.

---

## 6. El resultado de la partida

Al terminar, la aplicación muestra el resultado, el tiempo que duró la partida
y, si no adivinaste, **cuál era el número X**.

![Pantalla de resultado de una partida ganada](capturas/16_resultado_ganada.png)

![Pantalla de resultado de una partida no ganada con el número X](capturas/17_resultado_no_ganada.png)

Debajo está el **ranking del nivel**: los jugadores que adivinaron el número en
ese nivel, del más rápido al más lento. Tu fila aparece resaltada.

![Ranking de jugadores del nivel con la fila del jugador actual resaltada](capturas/18_ranking.png)

Desde ahí volvés a tu página inicial con el botón **"Volver a mi página
inicial"**.

---

## 7. Resumen de las capturas que tenés que sacar

Guardá las imágenes en la carpeta `docs/capturas/` con **exactamente** estos
nombres (en minúsculas, con guion bajo):

| Nro. | Archivo | Qué tiene que mostrar |
|---|---|---|
| 01 | `01_login.png` | La pantalla de inicio de sesión, con el enlace "No tengo cuenta, quiero registrarme". |
| 02 | `02_registro.png` | El formulario de registro completo, con los cinco campos. |
| 03 | `03_registro_disponible.png` | El campo "Nombre de usuario" con el mensaje verde "Ese nombre de usuario está disponible". |
| 04 | `04_registro_errores.png` | El formulario con errores de validación marcados debajo de los campos. |
| 05 | `05_login_formulario.png` | El formulario de inicio de sesión con usuario y contraseña. |
| 06 | `06_recordar_usuario.png` | El login con el usuario ya cargado (bloqueado) y el mensaje "Estás jugando como…". |
| 07 | `07_bienvenida.png` | La bienvenida con la fecha y el resultado de la última partida. |
| 08 | `08_bienvenida_primera_vez.png` | La bienvenida de un usuario que todavía no jugó ninguna partida. |
| 09 | `09_inicio.png` | La página inicial completa: nueva partida, pendientes y estadísticas. |
| 10 | `10_nueva_partida.png` | La pantalla de elección de nivel con los tres niveles y sus rangos. |
| 11 | `11_inicio_pendientes.png` | El listado de partidas pendientes con los botones Continuar/Retomar y Concluir. |
| 12 | `12_inicio_estadisticas.png` | La tabla de estadísticas por nivel (con números ya cargados). |
| 13 | `13_jugar.png` | La pantalla de juego al empezar: rango, contadores y primera pista. |
| 14 | `14_jugar_pistas.png` | La pantalla con las cuatro pistas y varios números arriesgados. |
| 15 | `15_jugar_interrumpir.png` | El diálogo de confirmación al interrumpir la partida. |
| 16 | `16_resultado_ganada.png` | El resultado de una partida ganada, con el número X y la duración. |
| 17 | `17_resultado_no_ganada.png` | El resultado de una partida no ganada, mostrando el número X. |
| 18 | `18_ranking.png` | El ranking del nivel con la fila del jugador actual resaltada. |

**Consejos para las capturas:**

- Usá una ventana de aproximadamente **1366 × 768** para que se vean enteras.
- Verificá que no se vea la barra de direcciones con datos personales.
- Para la captura 04, mandá un formulario con datos inválidos a propósito
  (por ejemplo, un nombre de usuario de 5 letras y un correo sin arroba).
- Para la captura 14, hace varios intentos hasta que aparezcan las cuatro
  pistas.
- Para la captura 18, conviene que haya al menos dos o tres jugadores con
  partidas ganadas en el mismo nivel.
