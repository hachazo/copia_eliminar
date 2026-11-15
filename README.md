# Adivine el número

Aplicación web para jugar a adivinar un número **X** "pensado" por la
computadora, con pistas progresivas, 12 intentos por partida, posibilidad de
interrumpir y retomar, ranking por nivel de dificultad y estadísticas
personales.

Proyecto integrador del examen final regular de **Laboratorio de Programación y
Lenguajes** — UNPSJB, Facultad de Ingeniería. Alumno: **Williams**.

---

## Requisitos para ejecutarla

- **XAMPP** (Apache + PHP 8.1 o superior + MariaDB/MySQL).
- La extensión **`mysqli`** de PHP habilitada (viene activada por defecto en
  XAMPP).
- No hace falta instalar nada más: no se usan frameworks ni Composer.

---

## Puesta en marcha

### 1. Copiar el proyecto

La carpeta `adivine/` tiene que estar dentro de `htdocs`:

```
C:\xampp\htdocs\adivine\
```

### 2. Iniciar Apache y MySQL

Desde el **panel de control de XAMPP**, apretá **Start** en Apache y en MySQL.

### 3. Crear la base de datos

Importá el script `sql/adivine_williams.sql`:

- **Opción A (phpMyAdmin):** abrí `http://localhost/phpmyadmin`, elegí la
  pestaña **Importar**, seleccioná el archivo `sql/adivine_williams.sql` y
  apretá **Continuar**.
- **Opción B (línea de comandos):**

  ```
  cd C:\xampp\mysql\bin
  mysql -u root < C:\xampp\htdocs\adivine\sql\adivine_williams.sql
  ```

El script crea la base `adivine_williams` con las tablas `paises`, `usuarios`,
`partidas` e `intentos`, y carga el catálogo de 195 países.

### 4. Abrir la aplicación

Entrá en:

```
http://localhost/adivine/
```

> **Si no te abre:** es probable que otro programa esté usando el puerto 80
> (por ejemplo, VMware). En ese caso entrá por `http://localhost:8082/adivine/`,
> que es el puerto que escucha tu Apache. Si cambiaste el puerto, actualizá la
> constante `RUTA_BASE` de `config/config.php`.

### 5. Registrarse y jugar

1. Creá una cuenta desde **"No tengo cuenta, quiero registrarme"**.
2. Iniciá sesión.
3. Apretá **"Iniciar una nueva partida"**, elegí el nivel y jugá.

---

## Configuración

Los datos de conexión están en `config/config.php`. Los valores por defecto son
los de XAMPP:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'adivine_williams');
```

Si tu instalación de MySQL tiene otra contraseña para `root`, cambiala ahí
únicamente. También se puede cambiar `RUTA_BASE` si la carpeta del proyecto no
se llama `adivine`.

---

## Estructura del proyecto

```
adivine/
├── index.php              Inicio de sesión (con "recordar usuario")
├── registro.php           Alta de jugador (con verificación AJAX)
├── bienvenida.php         Bienvenida + resultado de la última partida
├── inicio.php             Página inicial: nueva partida, pendientes, estadísticas
├── nueva_partida.php      Elección del nivel de dificultad
├── jugar.php              Pantalla de juego (pistas, intentos, arriesgados)
├── resultado.php          Resultado + ranking del nivel
├── logout.php             Cierre de sesión
├── ajax/                  Endpoints JSON: verificar_usuario, intento,
│                          interrumpir, finalizar
├── clases/                Conexion, Validador, Usuario, Pais, Intento,
│                          Partida, Ranking, Estadisticas
├── includes/              inicializar, control_sesion, cabecera, pie, funciones
├── config/config.php      Datos de conexión, ruta y zona horaria
├── css/estilos.css        Hoja de estilos propia
├── js/                    registro.js, juego.js, inicio.js
├── sql/adivine_williams.sql
├── docs/                  PLAN, ambiguedades, paginas, manual_usuario,
│                          resumen_actividades, enunciado
└── AGENTS.md              Contexto y reglas del proyecto
```

---

## Documentación

| Documento | Contenido |
|---|---|
| `docs/PLAN.md` | Plan de desarrollo aprobado: arquitectura, modelo de datos y mapa requisito → implementación. |
| `docs/ambiguedades.md` | Las 14 ambigüedades del enunciado y cómo se resolvieron. |
| `docs/paginas.md` | Lista de páginas, endpoints AJAX y clases, con su función. |
| `docs/manual_usuario.md` | Manual de usuario con la lista de las 18 capturas a sacar. |
| `docs/resumen_actividades.md` | Resumen del trabajo realizado etapa por etapa. |
| `docs/enunciado.md` | Transcripción del enunciado oficial. |

---

## Reglas del juego

- Niveles: **bajo** (1000–2999), **medio** (8500–11500), **alto** (15000–18000).
- **12 oportunidades** por partida.
- Pistas: 1) el rango (X−Y , X+Z); 2) divisibilidad por 2, 3, 5 y 7 (tras fallar
  3 intentos); 3) paridad de las cifras de las centenas y de las decenas (tras
  fallar 6); 4) suma de las cifras (tras fallar 9).
- Se puede **interrumpir** la partida y retomarla después en el mismo estado
  (hasta 3 partidas interrumpidas a la vez, y dentro de los 10 días).
- El **tiempo de partida** es efectivo: no cuenta el tiempo interrumpido.
- El **ranking** muestra, por nivel, a los jugadores que adivinaron, del más
  rápido al más lento.
