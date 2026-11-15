# Ejercicio integrador para examen final regular

Universidad Nacional de la Patagonia San Juan Bosco · Facultad de Ingeniería · LABORATORIO DE PROGRAMACION Y LENGUAJES

Alumno: WILLIAMS

> Transcripción en texto del enunciado oficial (PDF "Ejercicio integrador para examen final regular"). Se respeta la redacción original.

## Adivine el número

Desarrolle una aplicación web que permita jugar a adivinar un número X, que fue “pensado” por la computadora. Para esto, considere:

- Para poder jugar, el usuario o jugador primero debe registrarse. Para esto, debe completar un formulario ingresando los siguientes datos: nombre de usuario, dirección de correo electrónico, contraseña de acceso, fecha de nacimiento y país de residencia. Los datos para el registro deben tener las siguientes características:
  - Nombre de usuario: debe tener al menos 8 caracteres alfanuméricos (sin caracteres especiales). Debe ser único en la base de datos, es decir que no puede repetirse.
  - Contraseña de acceso: debe tener al menos 8 caracteres alfanuméricos. Se sugiere que la contraseña se guarde encriptada en la base de datos.
- Una vez que se ha registrado, puede iniciar sesión en la aplicación del juego. El logueo se realiza ingresando su nombre de usuario y contraseña de acceso. En este punto, la aplicación debe brindar la posibilidad de que el jugador pueda guardar sus datos de inicio de sesión (lo que comúnmente se denomina "recordar usuario"), de manera tal que la próxima vez que quiera jugar o utilizar la aplicación solamente deba ingresar su contraseña.
- Una vez que el jugador se logueo e inició la sesión, se deberá mostrar un mensaje de bienvenida con la fecha de su última partida junto con el resultado (si adivinó o no adivinó el número). A continuación de esto, se debe presentar la página inicial del jugador, la que debe tener funcionalidades para que pueda:
  - Iniciar una nueva partida,
  - Retomar/continuar/concluir una partida no finalizada o interrumpida, y
  - Visualizar sus estadísticas personales
- Si desea iniciar una nueva partida, debe seleccionar el nivel de dificultad del número X a adivinar: bajo (número entre 1000 y 2999), medio (número entre 8500 y 11500) o alto (número entre 15000 y 18000). Luego comienza la partida, la que tiene las siguientes reglas:
  - El jugador dispone de 12 oportunidades para acertar el número X.
  - Al iniciar la partida, y como primera ayuda, la aplicación le deberá informar el rango (X-Y, X+Z) dentro del que se encuentra el número X, donde Y y Z son números aleatorios distintos mayores que 40 y menores que 80.
  - Si el jugador no acertó en los 3 primeros intentos, la aplicación deberá dar la segunda ayuda indicando si el número X es divisible o no por cada uno de los siguientes números: 2, 3, 5 y 7.
  - Si el jugador no acertó en los 6 primeros intentos, en la tercera ayuda la aplicación deberá informar la paridad de la cifra de las centenas y la de las decenas.
  - Finalmente, si el jugador no acertó en los 9 primeros intentos, la aplicación deberá dar la cuarta y última ayuda, consistente en indicar la sumatoria de las cifras de X.
- En todo momento de la partida, el jugador debe tener visible la siguiente información: lista de todas las pistas recibidas, número de intentos realizados, número de intentos restantes y la lista números arriesgados en los intentos realizados.
- El jugador debe tener la posibilidad de interrumpir la partida que está jugando para continuarla en otro momento. Para esto, se deberán implementar los mecanismos necesarios para que el jugador pueda retomar la partida luego, y en el mismo estado en el que estaba cuando la interrumpió.
- El jugador puede interrumpir hasta 3 partidas. Y una partida puede interrumpirse (para finalizarla luego) todas las veces que el jugador lo desee.
- Una partida interrumpida deberá ser continuada o finalizada dentro de los próximos 10 días. Si pasado ese período, el jugador no la continúa o finaliza, entonces la partida se dará por perdida y no podrá ser continuada ni finalizada.
- Al finalizar la partida, la aplicación deberá informar el resultado del juego y el tiempo que duró la partida. En caso de que el jugador no haya adivinado, se deberá informar el número X. Por otro lado, si acertó, se deberá registrar en la base de datos el resultado de la partida junto a todos los datos que sean necesarios y relativos a ella. Finalmente, se deberá mostrar el ranking de jugadores que acertaron el número de acuerdo al nivel de dificultad seleccionado por el jugador, ordenado por tiempo de partida descendente (el más rápido primero). Desde aquí, el jugador debe tener un recurso para dirigirse a su página inicial.
- Por último, respecto a las estadísticas personales, en la página inicial del usuario, se debe presentar donde se indique, para cada nivel de dificultad, el total de partidas jugadas y los tiempos mínimo y máximo utilizados para adivinar un número.

## Consideraciones sobre el trabajo a realizar

- La aplicación Web desarrollada debe incluir las buenas prácticas aprendidas durante la cursada, usando estándares y lenguajes (HTML5, CSS3, JavaScript, PHP, AJAX), estructuras de archivos apropiadas y el paradigma orientado a objetos. Si lo desea, puede utilizar frameworks de desarrollo basados en los lenguajes de programación que se presentan en la materia.
- En caso de ser necesario, enunciar como resolvió las ambigüedades que surjan.
- La entrega del trabajo deberá incluir:
  - el código fuente
  - un manual del usuario de la aplicación, incluyendo capturas de la aplicación desarrollada
  - en caso de trabajar con frameworks, se deberá presentar una guía de instalación de la aplicación desarrollada
  - un detalle que incluya una lista de las páginas web principales que forman parte de la aplicación web y la función que cumple cada una dentro de la aplicación
  - un resumen de las actividades realizadas para el desarrollo de la aplicación web
  - en caso de utilizar bases de datos, se deberá enviar un script SQL con todas las consultas **para crear la base de datos y las tablas** utilizadas en la aplicación web. **El nombre de la base de datos debe incluir el apellido del alumno.**
- El presente enunciado es válido únicamente para ser desarrollado y presentado por el alumno indicado y en el segundo turno de examen del mes de diciembre de 2026.
- El alumno es responsable de cumplimentar la aprobación de las materias correlativas de Laboratorio de Programación y Lenguajes y de registrar su inscripción para rendir el examen final en el sistema de alumnos (SIU-Guaraní), dentro de los plazos establecidos para ello.
- **IMPORTANTE**: Solamente se enviarán 3 enunciados del proyecto integrador a cada alumno. Si un alumno solicitó 3 enunciados y no desarrolló ninguno, no se le asignará un cuarto. En ese caso, el examen final consistirá en realizar un ejercicio que será entregado al comienzo del examen final y no podrá utilizar ningún material de ayuda para programar.
- **Fecha de entrega**: Sábado 12 de diciembre de 2026 hasta las 15:00.
- **Forma de entrega:** Enviar por correo electrónico a lpyl.cr.unpsjb@outlook.com. Considere que si envía su trabajo desde una cuenta de correo electrónico de GMail, Google suele bloquear el envío de archivos que contienen scripts. Si eso sucediera, por favor guarde su trabajo en una nube o drive y envíe el link para que pueda descargarse.
- **Fecha de defensa:** Martes 15 de diciembre de 2026 a partir de las 15:30, en el Laboratorio "Jorge ARDENGHI" del Departamento de Informática.
