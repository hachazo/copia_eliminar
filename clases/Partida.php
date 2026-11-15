<?php

/**
 * Partida de un jugador.
 *
 * En esta primera versión la clase ya conoce los niveles, los estados y las
 * consultas para listar las partidas del jugador. La lógica de juego
 * (generar el número secreto, registrar intentos y dar las pistas) se
 * completa en la fase siguiente.
 */
class Partida
{
    /** Cantidad de oportunidades por partida. */
    public const MAX_INTENTOS = 12;

    /** Días que el jugador tiene para continuar o finalizar una partida interrumpida. */
    public const DIAS_VENCIMIENTO = 10;

    /** Niveles de dificultad con el rango dentro del que se elige X. */
    public const NIVELES = [
        'bajo'  => ['minimo' => 1000,  'maximo' => 2999,  'texto' => 'Bajo'],
        'medio' => ['minimo' => 8500,  'maximo' => 11500, 'texto' => 'Medio'],
        'alto'  => ['minimo' => 15000, 'maximo' => 18000, 'texto' => 'Alto'],
    ];

    /** Estados posibles de una partida. */
    public const ESTADO_EN_CURSO = 'en_curso';
    public const ESTADO_INTERRUMPIDA = 'interrumpida';
    public const ESTADO_FINALIZADA = 'finalizada';
    public const ESTADO_PERDIDA = 'perdida';

    private int $id;
    private int $idUsuario;
    private string $nivel;
    private int $numeroSecreto;
    private int $rangoMenos;
    private int $rangoMas;
    private string $estado;
    private ?string $resultado;
    private int $tiempoSegundos;
    private ?string $inicioTramo;
    private string $fechaInicio;
    private string $fechaUltimaActividad;
    private ?string $fechaFin;

    private function __construct(array $fila)
    {
        $this->id = (int) $fila['id'];
        $this->idUsuario = (int) $fila['id_usuario'];
        $this->nivel = (string) $fila['nivel'];
        $this->numeroSecreto = (int) $fila['numero_secreto'];
        $this->rangoMenos = (int) $fila['rango_menos'];
        $this->rangoMas = (int) $fila['rango_mas'];
        $this->estado = (string) $fila['estado'];
        $this->resultado = $fila['resultado'] !== null ? (string) $fila['resultado'] : null;
        $this->tiempoSegundos = (int) $fila['tiempo_segundos'];
        $this->inicioTramo = $fila['inicio_tramo'] !== null ? (string) $fila['inicio_tramo'] : null;
        $this->fechaInicio = (string) $fila['fecha_inicio'];
        $this->fechaUltimaActividad = (string) $fila['fecha_ultima_actividad'];
        $this->fechaFin = $fila['fecha_fin'] !== null ? (string) $fila['fecha_fin'] : null;
    }

    /**
     * Construye la partida a partir de una fila de la tabla partidas.
     *
     * @param array<string, mixed> $fila
     */
    public static function desdeFila(array $fila): self
    {
        return new self($fila);
    }

    /**
     * Busca una partida por su identificador.
     */
    public static function buscarPorId(int $id): ?self
    {
        $fila = Conexion::fila('SELECT * FROM partidas WHERE id = ?', 'i', [$id]);

        return $fila === null ? null : new self($fila);
    }

    /**
     * Lista las partidas que todavía no terminaron: las que están en curso y
     * las interrumpidas. Son las que el jugador puede retomar o concluir.
     *
     * @return array<int, self>
     */
    public static function pendientesPorUsuario(int $idUsuario): array
    {
        $filas = Conexion::todas(
            "SELECT * FROM partidas
             WHERE id_usuario = ? AND estado IN ('en_curso', 'interrumpida')
             ORDER BY FIELD(estado, 'en_curso', 'interrumpida'), fecha_ultima_actividad DESC",
            'i',
            [$idUsuario]
        );

        $partidas = [];
        foreach ($filas as $fila) {
            $partidas[] = new self($fila);
        }

        return $partidas;
    }

    /**
     * Devuelve la última partida terminada del jugador (ganada, perdida o vencida).
     */
    public static function ultimaTerminada(int $idUsuario): ?self
    {
        $fila = Conexion::fila(
            "SELECT * FROM partidas
             WHERE id_usuario = ? AND estado IN ('finalizada', 'perdida')
             ORDER BY COALESCE(fecha_fin, fecha_ultima_actividad) DESC, id DESC
             LIMIT 1",
            'i',
            [$idUsuario]
        );

        return $fila === null ? null : new self($fila);
    }

    /**
     * Devuelve la partida que el jugador tiene en curso, si hay alguna.
     * Solo puede haber una: así el jugador no se confunde entre partidas.
     */
    public static function enCursoPorUsuario(int $idUsuario): ?self
    {
        $fila = Conexion::fila(
            "SELECT * FROM partidas
             WHERE id_usuario = ? AND estado = 'en_curso'
             ORDER BY fecha_inicio DESC LIMIT 1",
            'i',
            [$idUsuario]
        );

        return $fila === null ? null : new self($fila);
    }

    /**
     * Cuenta cuántas partidas tiene el jugador interrumpidas.
     * El máximo permitido es 3.
     */
    public static function contarInterrumpidas(int $idUsuario): int
    {
        return (int) Conexion::valor(
            "SELECT COUNT(*) FROM partidas WHERE id_usuario = ? AND estado = 'interrumpida'",
            'i',
            [$idUsuario]
        );
    }

    /**
     * Texto del nivel de dificultad (Bajo, Medio o Alto).
     */
    public function getTextoNivel(): string
    {
        return self::NIVELES[$this->nivel]['texto'] ?? $this->nivel;
    }

    /**
     * Rango de números del nivel, para mostrarlo en la interfaz.
     */
    public function getRangoNivel(): string
    {
        $nivel = self::NIVELES[$this->nivel] ?? null;

        if ($nivel === null) {
            return '';
        }

        return $nivel['minimo'] . ' - ' . $nivel['maximo'];
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getIdUsuario(): int
    {
        return $this->idUsuario;
    }

    public function getNivel(): string
    {
        return $this->nivel;
    }

    public function getEstado(): string
    {
        return $this->estado;
    }

    public function getResultado(): ?string
    {
        return $this->resultado;
    }

    public function getTiempoSegundos(): int
    {
        return $this->tiempoSegundos;
    }

    /**
     * Número secreto X.
     *
     * Solo se consulta cuando la partida ya terminó, para poder informarle al
     * jugador cuál era el número. Durante la partida nunca sale del servidor.
     */
    public function getNumeroSecreto(): int
    {
        return $this->numeroSecreto;
    }

    public function getFechaInicio(): string
    {
        return $this->fechaInicio;
    }

    public function getFechaUltimaActividad(): string
    {
        return $this->fechaUltimaActividad;
    }

    public function getFechaFin(): ?string
    {
        return $this->fechaFin;
    }

    /**
     * Indica si la partida terminó con el jugador adivinando el número.
     */
    public function gano(): bool
    {
        return $this->resultado === 'acerto';
    }

    /**
     * Indica si la partida todavía se puede jugar (está en curso o interrumpida).
     */
    public function estaPendiente(): bool
    {
        return in_array($this->estado, [self::ESTADO_EN_CURSO, self::ESTADO_INTERRUMPIDA], true);
    }

    /**
     * Suma al tiempo de partida el tramo que va desde el inicio del tramo
     * actual hasta el momento indicado.
     *
     * El tiempo de una partida es "efectivo": suma los tramos realmente
     * jugados y no cuenta los periodos en que estuvo interrumpida.
     */
    private function acumularTiempoHasta(string $momento): void
    {
        if ($this->inicioTramo === null) {
            return;
        }

        $delta = strtotime($momento) - strtotime($this->inicioTramo);

        if ($delta > 0) {
            $this->tiempoSegundos += $delta;
        }

        $this->inicioTramo = $momento;
    }

    /**
     * Guarda en la base los cambios del estado de la partida.
     */
    private function guardar(): void
    {
        Conexion::ejecutar(
            'UPDATE partidas
             SET estado = ?, resultado = ?, tiempo_segundos = ?, inicio_tramo = ?,
                 fecha_fin = ?, fecha_ultima_actividad = ?
             WHERE id = ?',
            'ssisssi',
            [
                $this->estado,
                $this->resultado,
                $this->tiempoSegundos,
                $this->inicioTramo,
                $this->fechaFin,
                $this->fechaUltimaActividad,
                $this->id,
            ]
        );
    }

    /**
     * Concluye la partida sin adivinar el número.
     *
     * La partida queda terminada con resultado "no adivinó" y se cierra el
     * tramo de juego para que el tiempo final sea correcto.
     */
    public function concluir(): void
    {
        if (!$this->estaPendiente()) {
            return;
        }

        $ahora = date('Y-m-d H:i:s');

        $this->acumularTiempoHasta($ahora);
        $this->inicioTramo = null;
        $this->estado = self::ESTADO_FINALIZADA;
        $this->resultado = 'no_acerto';
        $this->fechaFin = $ahora;
        $this->fechaUltimaActividad = $ahora;

        $this->guardar();
    }

    // -----------------------------------------------------------------------
    //  Lógica de juego
    // -----------------------------------------------------------------------

    /**
     * Crea una partida nueva: genera en el servidor el número secreto X y los
     * dos valores Y y Z de la primera pista.
     *
     * X se genera con random_int() y se guarda en la base: nunca se envía al
     * navegador hasta que la partida termina.
     */
    public static function crear(int $idUsuario, string $nivel): self
    {
        if (!isset(self::NIVELES[$nivel])) {
            throw new RuntimeException('El nivel de dificultad no es válido.');
        }

        $rango = self::NIVELES[$nivel];

        // Número secreto X, dentro del rango del nivel elegido.
        $numeroSecreto = random_int($rango['minimo'], $rango['maximo']);

        // Y y Z: números aleatorios distintos, mayores que 40 y menores que 80.
        $rangoMenos = random_int(41, 79);
        $rangoMas = random_int(41, 79);

        while ($rangoMas === $rangoMenos) {
            $rangoMas = random_int(41, 79);
        }

        $ahora = date('Y-m-d H:i:s');

        Conexion::ejecutar(
            'INSERT INTO partidas
                (id_usuario, nivel, numero_secreto, rango_menos, rango_mas, estado,
                 resultado, tiempo_segundos, inicio_tramo, fecha_inicio, fecha_ultima_actividad)
             VALUES (?, ?, ?, ?, ?, ?, NULL, 0, ?, ?, ?)',
            'isiiissss',
            [
                $idUsuario,
                $nivel,
                $numeroSecreto,
                $rangoMenos,
                $rangoMas,
                self::ESTADO_EN_CURSO,
                $ahora,
                $ahora,
                $ahora,
            ]
        );

        $partida = self::buscarPorId(Conexion::ultimoId());

        if ($partida === null) {
            throw new RuntimeException('No se pudo crear la partida.');
        }

        return $partida;
    }

    /**
     * Registra un intento del jugador y actualiza el estado de la partida.
     *
     * @return array<string, mixed> Estado actualizado de la partida.
     */
    public function registrarIntento(int $numero): array
    {
        $ahora = date('Y-m-d H:i:s');
        $intentosRealizados = $this->getIntentosRealizados();

        // Se guarda el número arriesgado.
        Conexion::ejecutar(
            'INSERT INTO intentos (id_partida, nro_intento, numero, fecha_hora) VALUES (?, ?, ?, ?)',
            'iiis',
            [$this->id, $intentosRealizados + 1, $numero, $ahora]
        );

        // El tramo de juego en curso se cierra en este momento.
        $this->acumularTiempoHasta($ahora);
        $this->fechaUltimaActividad = $ahora;

        $acertaste = ($numero === $this->numeroSecreto);

        if ($acertaste) {
            $this->finalizar('acerto', $ahora);
        } elseif ($intentosRealizados + 1 >= self::MAX_INTENTOS) {
            // Se agotaron las 12 oportunidades.
            $this->finalizar('no_acerto', $ahora);
        } else {
            $this->guardar();
        }

        return $this->estadoJuego($acertaste);
    }

    /**
     * Interrumpe la partida: el reloj se pausa y se puede retomar más tarde.
     */
    public function interrumpir(): void
    {
        if (!$this->estaPendiente()) {
            return;
        }

        $ahora = date('Y-m-d H:i:s');

        $this->acumularTiempoHasta($ahora);
        $this->inicioTramo = null;
        $this->estado = self::ESTADO_INTERRUMPIDA;
        $this->fechaUltimaActividad = $ahora;

        $this->guardar();
    }

    /**
     * Retoma una partida interrumpida: el reloj vuelve a correr.
     */
    public function retomar(): void
    {
        if ($this->estado !== self::ESTADO_INTERRUMPIDA) {
            return;
        }

        $ahora = date('Y-m-d H:i:s');

        $this->estado = self::ESTADO_EN_CURSO;
        $this->inicioTramo = $ahora;
        $this->fechaUltimaActividad = $ahora;

        $this->guardar();
    }

    /**
     * Prepara la partida para mostrar la pantalla de juego.
     *
     * Si estaba interrumpida, la retoma. Si estaba en curso, cierra el tramo
     * anterior en el momento del último intento (el tiempo en que el jugador
     * estuvo ausente no se cuenta) y abre un tramo nuevo.
     */
    public function prepararParaJugar(): void
    {
        if ($this->estado === self::ESTADO_INTERRUMPIDA) {
            $this->retomar();

            return;
        }

        if ($this->estado !== self::ESTADO_EN_CURSO) {
            return;
        }

        if ($this->inicioTramo !== null) {
            $this->acumularTiempoHasta($this->fechaUltimaActividad);

            $ahora = date('Y-m-d H:i:s');
            $this->inicioTramo = $ahora;
            $this->fechaUltimaActividad = $ahora;

            $this->guardar();
        }
    }

    /**
     * Indica si la partida pasó el plazo de 10 días sin actividad.
     *
     * El plazo se cuenta desde la última actividad registrada: el último
     * intento, la interrupción o la reanudación.
     */
    public function estaVencida(): bool
    {
        if (!$this->estaPendiente()) {
            return false;
        }

        $limite = strtotime($this->fechaUltimaActividad . ' +' . self::DIAS_VENCIMIENTO . ' days');

        return time() > $limite;
    }

    /**
     * Da por perdida una partida vencida: no se puede continuar ni finalizar.
     *
     * El tiempo de juego queda congelado con el valor que tenía.
     */
    public function vencer(): void
    {
        if (!$this->estaPendiente()) {
            return;
        }

        $this->estado = self::ESTADO_PERDIDA;
        $this->resultado = 'vencida';
        $this->inicioTramo = null;
        // La partida terminó, en teoría, el día que venció el plazo.
        $this->fechaFin = date(
            'Y-m-d H:i:s',
            strtotime($this->fechaUltimaActividad . ' +' . self::DIAS_VENCIMIENTO . ' days')
        );

        $this->guardar();
    }

    /**
     * Da por perdidas las partidas del jugador que pasaron los 10 días sin actividad.
     *
     * Se usa al iniciar sesión y al cargar la página inicial: no hace falta
     * ninguna tarea programada.
     *
     * @return int Cantidad de partidas que se dieron por perdidas.
     */
    public static function vencerVencidas(int $idUsuario): int
    {
        $filas = Conexion::todas(
            "SELECT * FROM partidas
             WHERE id_usuario = ?
               AND estado IN ('en_curso', 'interrumpida')
               AND DATE_ADD(fecha_ultima_actividad, INTERVAL " . self::DIAS_VENCIMIENTO . " DAY) < NOW()",
            'i',
            [$idUsuario]
        );

        $vencidas = 0;

        foreach ($filas as $fila) {
            $partida = self::desdeFila($fila);
            $partida->vencer();
            $vencidas++;
        }

        return $vencidas;
    }

    /**
     * Termina la partida con el resultado indicado.
     */
    private function finalizar(string $resultado, string $momento): void
    {
        $this->estado = self::ESTADO_FINALIZADA;
        $this->resultado = $resultado;
        $this->fechaFin = $momento;
        $this->inicioTramo = null;

        $this->guardar();
    }

    /**
     * Cantidad de intentos que el jugador ya realizó.
     */
    public function getIntentosRealizados(): int
    {
        return Intento::contarPorPartida($this->id);
    }

    /**
     * Cantidad de intentos que le quedan al jugador.
     */
    public function getIntentosRestantes(): int
    {
        return max(0, self::MAX_INTENTOS - $this->getIntentosRealizados());
    }

    /**
     * Números arriesgados por el jugador, en orden.
     *
     * @return array<int, int>
     */
    public function getNumerosArriesgados(): array
    {
        return Intento::numerosArriesgados($this->id);
    }

    /**
     * Cantidad de intentos fallados (los intentos que no acertaron el número).
     *
     * De acá sale el momento en que se entregan las pistas: la segunda aparece
     * al fallar el 3.º intento, la tercera al fallar el 6.º y la cuarta al
     * fallar el 9.º.
     */
    private function getIntentosFallidos(): int
    {
        $total = $this->getIntentosRealizados();

        // Si la última jugada acertó el número, ese intento no cuenta como fallado.
        if ($this->resultado === 'acerto') {
            return max(0, $total - 1);
        }

        return $total;
    }

    /**
     * Devuelve la lista de pistas que el jugador ya recibió.
     *
     * Las pistas se derivan del número secreto y de la cantidad de intentos
     * fallados, por eso no hace falta guardarlas en la base.
     *
     * @return array<int, array{numero: int, titulo: string, texto: string}>
     */
    public function obtenerPistas(): array
    {
        $fallidos = $this->getIntentosFallidos();
        $pistas = [];

        // Primera pista: siempre está disponible, es el rango del número.
        $pistas[] = [
            'numero' => 1,
            'titulo' => 'Rango del número',
            'texto'  => 'El número X está entre ' . ($this->numeroSecreto - $this->rangoMenos)
                . ' y ' . ($this->numeroSecreto + $this->rangoMas) . '.',
        ];

        // Segunda pista: divisibilidad por 2, 3, 5 y 7 (al fallar el 3.º intento).
        if ($fallidos >= 3) {
            $divisibilidad = [];

            foreach ([2, 3, 5, 7] as $divisor) {
                $divisibilidad[] = $divisor . ' → ' . ($this->numeroSecreto % $divisor === 0 ? 'sí' : 'no');
            }

            $pistas[] = [
                'numero' => 2,
                'titulo' => '¿Es divisible por 2, 3, 5 y 7?',
                'texto'  => 'Divisibilidad del número X: ' . implode(', ', $divisibilidad) . '.',
            ];
        }

        // Tercera pista: paridad de la cifra de las centenas y de las decenas.
        if ($fallidos >= 6) {
            $centenas = intdiv($this->numeroSecreto, 100) % 10;
            $decenas = intdiv($this->numeroSecreto, 10) % 10;

            $pistas[] = [
                'numero' => 3,
                'titulo' => 'Paridad de las cifras',
                'texto'  => 'La cifra de las centenas es ' . $this->paridad($centenas)
                    . ' y la de las decenas es ' . $this->paridad($decenas) . '.',
            ];
        }

        // Cuarta pista: sumatoria de las cifras del número.
        if ($fallidos >= 9) {
            $suma = array_sum(str_split((string) $this->numeroSecreto));

            $pistas[] = [
                'numero' => 4,
                'titulo' => 'Sumatoria de las cifras',
                'texto'  => 'La suma de las cifras del número X es ' . $suma . '.',
            ];
        }

        return $pistas;
    }

    /**
     * Indica si una cifra es par o impar.
     */
    private function paridad(int $cifra): string
    {
        return $cifra % 2 === 0 ? 'par' : 'impar';
    }

    /**
     * Estado de la partida tal como se lo muestra al jugador.
     *
     * @return array<string, mixed>
     */
    public function estadoJuego(bool $acertaste = false): array
    {
        $finalizada = ($this->estado === self::ESTADO_FINALIZADA);

        return [
            'nivel'               => $this->getTextoNivel(),
            'intentos_realizados' => $this->getIntentosRealizados(),
            'intentos_restantes'  => $this->getIntentosRestantes(),
            'numeros_arriesgados' => $this->getNumerosArriesgados(),
            'pistas'              => $this->obtenerPistas(),
            'acertaste'           => $acertaste,
            'finalizada'          => $finalizada,
            'resultado'           => $this->resultado,
            // El número secreto solo se revela cuando la partida terminó.
            'numero_secreto'      => $finalizada ? $this->numeroSecreto : null,
            'tiempo_segundos'     => $this->tiempoSegundos,
        ];
    }
}
