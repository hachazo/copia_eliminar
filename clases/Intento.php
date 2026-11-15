<?php

/**
 * Intento realizado por el jugador en una partida.
 *
 * Cada intento queda registrado en la base con su número de orden, el número
 * arriesgado y el momento en que se hizo. Sirve para mostrar la lista de
 * números arriesgados y para saber cuántos intentos lleva el jugador.
 */
class Intento
{
    private int $id;
    private int $idPartida;
    private int $nroIntento;
    private int $numero;
    private string $fechaHora;

    private function __construct(int $id, int $idPartida, int $nroIntento, int $numero, string $fechaHora)
    {
        $this->id = $id;
        $this->idPartida = $idPartida;
        $this->nroIntento = $nroIntento;
        $this->numero = $numero;
        $this->fechaHora = $fechaHora;
    }

    /**
     * Lista los intentos de una partida, en orden.
     *
     * @return array<int, self>
     */
    public static function listarPorPartida(int $idPartida): array
    {
        $filas = Conexion::todas(
            'SELECT * FROM intentos WHERE id_partida = ? ORDER BY nro_intento',
            'i',
            [$idPartida]
        );

        $intentos = [];
        foreach ($filas as $fila) {
            $intentos[] = new self(
                (int) $fila['id'],
                (int) $fila['id_partida'],
                (int) $fila['nro_intento'],
                (int) $fila['numero'],
                (string) $fila['fecha_hora']
            );
        }

        return $intentos;
    }

    /**
     * Cantidad de intentos registrados en una partida.
     */
    public static function contarPorPartida(int $idPartida): int
    {
        return (int) Conexion::valor(
            'SELECT COUNT(*) FROM intentos WHERE id_partida = ?',
            'i',
            [$idPartida]
        );
    }

    /**
     * Números arriesgados, en el orden en que se jugaron.
     *
     * @return array<int, int>
     */
    public static function numerosArriesgados(int $idPartida): array
    {
        $numeros = [];

        foreach (self::listarPorPartida($idPartida) as $intento) {
            $numeros[] = $intento->getNumero();
        }

        return $numeros;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getIdPartida(): int
    {
        return $this->idPartida;
    }

    public function getNroIntento(): int
    {
        return $this->nroIntento;
    }

    public function getNumero(): int
    {
        return $this->numero;
    }

    public function getFechaHora(): string
    {
        return $this->fechaHora;
    }
}
