# AGENTS.md — "Adivine el número"

Instrucciones permanentes para cualquier sesión que trabaje en este proyecto.
Este archivo resume el contexto, el stack y las reglas acordadas.

> **Estado actual (Fase 7 completada):** la aplicación está terminada y
> verificada. Las 7 fases están implementadas, probadas y documentadas.
> Documentación de entrega en `docs/` y `README.md`.

## Contexto

- Proyecto integrador del **examen final regular** de *Laboratorio de Programación y Lenguajes*
  (UNPSJB, Facultad de Ingeniería).
- Alumno: **Williams**. Trabajo **individual**.
- Entrega: **sábado 12/12/2026 15:00**. Defensa oral: **martes 15/12/2026 15:30**.
- Enunciado oficial transcrito en `docs/enunciado.md` (fuente de verdad ante cualquier
  diferencia con este resumen).
- El plan aprobado está en `docs/PLAN.md`; las ambigüedades resueltas, en `docs/ambiguedades.md`.

## Entorno verificado

- PHP **8.2.12** en `E:\xampp\php\php.exe` (**no está en el PATH**: usar la ruta completa).
- MariaDB **10.4.32** en `E:\xampp\mysql\bin\mysql.exe`, `root` sin contraseña.
- **El puerto 80 de esta máquina lo ocupa VMware (`vmnat.exe`)**: Apache escucha en el
  **8082** y por HTTPS en el 443. La app se prueba en `http://localhost:8082/adivine/`.
  La constante `RUTA_BASE` de `config/config.php` vale `/adivine` y sirve para ambos.

## Stack (obligatorio)

- **PHP orientado a objetos, una clase por archivo.** Sin frameworks, sin Composer.
- **MySQL/MariaDB** de XAMPP con la extensión **`mysqli`** (interfaz OOP) y **consultas preparadas**.
- **HTML5** semántico, **CSS3 propio** (sin Bootstrap), **JavaScript puro** (sin jQuery).
- **AJAX con `fetch`**.
- Sesiones con `$_SESSION` y `setcookie` para "recordar usuario".
- Base de datos: **`adivine_williams`** (debe incluir el apellido).
- Ejecución: XAMPP dentro de `htdocs` → `http://localhost/adivine/`.
- Zona horaria fija `America/Argentina/Buenos_Aires`.
- Código, comentarios, tablas, columnas y textos de interfaz **en español**;
  identificadores **sin tildes ni ñ**.

## Estructura

```
adivine/
├── index.php          inicio de sesión
├── registro.php       alta de jugador
├── bienvenida.php     bienvenida + última partida
├── inicio.php         página inicial + estadísticas
├── nueva_partida.php  elección de nivel
├── jugar.php          pantalla de juego
├── resultado.php      resultado + ranking
├── logout.php
├── ajax/              endpoints JSON (verificar_usuario, intento, interrumpir, finalizar)
├── clases/            Conexion, Validador, Usuario, Pais, Intento, Partida, Ranking, Estadisticas
├── includes/          inicializar, control_sesion, cabecera, pie, funciones
├── config/config.php  credenciales XAMPP, rutas, zona horaria
├── css/estilos.css
├── js/                registro.js, juego.js, inicio.js
├── sql/adivine_williams.sql
└── docs/              PLAN, ambiguedades, paginas, manual_usuario, resumen_actividades, enunciado
```

## Reglas de trabajo

1. **Fases**: no pasar a la siguiente fase sin aprobación del usuario. Cada fase termina con
   `php -l` sobre los PHP tocados y una prueba real de lo implementado.
2. **Cambios chicos y revisables**: no reescribir archivos que ya funcionan sin avisar.
3. **Honestidad técnica**: no afirmar que algo funciona si no se ejecutó; no inventar resultados
   de pruebas ni funciones de PHP. Verificar firmas con `php --rf nombre_funcion` si hay dudas.
4. **Seguridad**: consultas preparadas siempre; `htmlspecialchars` en toda salida; páginas
   privadas con control de sesión; `session_regenerate_id(true)` al iniciar sesión;
   token CSRF en formularios y AJAX; nunca guardar la contraseña en cookies.
5. **POO real**: propiedades privadas, una responsabilidad por método, la lógica del juego
   en las clases y no en las páginas.
6. **No agregar funcionalidades** que el enunciado no pide (panel de administración,
   recuperación de contraseña, etc.).
7. **No tocar la configuración de XAMPP** ni instalar nada sin avisar. Trabajar solo dentro de
   la carpeta del proyecto.

## Reglas de negocio clave

- 12 intentos por partida; niveles bajo (1000–2999), medio (8500–11500), alto (15000–18000).
- Pistas: 1) rango (X−Y, X+Z) con Y, Z aleatorios distintos en 41–79; 2) divisibilidad por
  2, 3, 5 y 7 al fallar el 3.º intento; 3) paridad de centenas y decenas al fallar el 6.º;
  4) sumatoria de cifras al fallar el 9.º.
- X se genera en el servidor con `random_int()` y **nunca** viaja al navegador hasta el final.
- Máximo 3 partidas interrumpidas a la vez; una partida interrumpida debe continuarse o
  finalizarse dentro de los 10 días, si no se da por perdida.
- El tiempo de partida es **efectivo** (suma de tramos jugados, sin el tiempo interrumpido)
  y se calcula en el servidor.
- Ranking por nivel: **el más rápido primero** (menor tiempo), un puesto por jugador con su
  mejor tiempo en ese nivel.
