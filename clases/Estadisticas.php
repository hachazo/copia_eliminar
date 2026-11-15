<?php

/**
 * Estadísticas personales de un jugador.
 *
 * Para cada nivel de dificultad se muestra:
 *   - cuántas partidas jugadas terminó (ganadas, perdidas o vencidas),
 *   - el tiempo mínimo y el máximo que tardó en adivinar el número.
 *
 * Los tiempos mínimo y máximo se calculan SOLO con las partidas ganadas:
 * si el jugador no adivinó ninguna, no hay tiempo de adivinación que mostrar.
 */
class Estadisticas
{
    /** Niveles que siempre se muestran, aunque el jugador no haya jugado. */
    public const NIVELES = ['bajo', 'medio', 'alto'];

    /**
     * Devuelve las estadísticas del jugador, indexadas por nivel.
     *
     * @return array<string, array{
     *     nivel: string,
     *     texto: string,
     *     rango: string,
     *     partidas_jugadas: int,
     *     partidas_ganadas: int,
     *     tiempo_minimo: int|null,
     *     tiempo_maximo: int|null
     * }>
     */
    public static function porUsuario(int $idUsuario): array
    {
        $filas = Conexion::todas(
            "SELECT nivel,
                    COUNT(*) AS partidas_jugadas,
                    SUM(CASE WHEN resultado = 'acerto' THEN 1 ELSE 0 END) AS partidas_ganadas,
                    MIN(CASE WHEN resultado = 'acerto' THEN tiempo_segundos END) AS tiempo_minimo,
                    MAX(CASE WHEN resultado = 'acerto' THEN tiempo_segundos END) AS tiempo_maximo
             FROM partidas
             WHERE id_usuario = ? AND estado IN ('finalizada', 'perdida')
             GROUP BY nivel",
            'i',
            [$idUsuario]
        );

        // Se indexan los resultados por nivel para poder completarlos después.
        $porNivel = [];
        foreach ($filas as $fila) {
            $porNivel[(string) $fila['nivel']] = $fila;
        }

        $estadisticas = [];

        foreach (self::NIVELES as $nivel) {
            $nivelDatos = Partida::NIVELES[$nivel];
            $datos = $porNivel[$nivel] ?? null;

            $estadisticas[$nivel] = [
                'nivel'            => $nivel,
                'texto'            => $nivelDatos['texto'],
                'rango'            => $nivelDatos['minimo'] . ' - ' . $nivelDatos['maximo'],
                'partidas_jugadas' => $datos !== null ? (int) $datos['partidas_jugadas'] : 0,
                'partidas_ganadas' => $datos !== null ? (int) $datos['partidas_ganadas'] : 0,
                'tiempo_minimo'    => ($datos !== null && $datos['tiempo_minimo'] !== null)
                    ? (int) $datos['tiempo_minimo']
                    : null,
                'tiempo_maximo'    => ($datos !== null && $datos['tiempo_maximo'] !== null)
                    ? (int) $datos['tiempo_maximo']
                    : null,
            ];
        }

        return $estadisticas;
    }
}
