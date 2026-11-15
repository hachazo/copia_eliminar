<?php

/**
 * Ranking de jugadores por nivel de dificultad.
 *
 * Muestra los jugadores que acertaron el número en un nivel, ordenados de
 * menor a mayor tiempo (el más rápido primero). Cada jugador aparece una sola
 * vez, con su mejor tiempo en ese nivel.
 */
class Ranking
{
    /**
     * Devuelve el ranking del nivel indicado.
     *
     * @param string $nivel          Nivel de dificultad (bajo, medio o alto).
     * @param int    $idUsuarioActual Id del jugador con la sesión abierta, para
     *                               poder resaltar su fila en la tabla.
     *
     * @return array<int, array{
     *     puesto: int,
     *     id_usuario: int,
     *     nombre_usuario: string,
     *     mejor_tiempo: int,
     *     partidas_ganadas: int,
     *     es_el_jugador: bool
     * }>
     */
    public static function porNivel(string $nivel, int $idUsuarioActual = 0): array
    {
        $filas = Conexion::todas(
            "SELECT u.id, u.nombre_usuario, t.mejor_tiempo, t.partidas_ganadas
             FROM (
                 SELECT id_usuario,
                        MIN(tiempo_segundos) AS mejor_tiempo,
                        COUNT(*) AS partidas_ganadas,
                        MIN(fecha_fin) AS primera_fecha
                 FROM partidas
                 WHERE nivel = ? AND resultado = 'acerto'
                 GROUP BY id_usuario
             ) t
             INNER JOIN usuarios u ON u.id = t.id_usuario
             ORDER BY t.mejor_tiempo ASC, t.primera_fecha ASC, u.nombre_usuario ASC",
            's',
            [$nivel]
        );

        $ranking = [];
        $puesto = 1;

        foreach ($filas as $fila) {
            $ranking[] = [
                'puesto'           => $puesto,
                'id_usuario'       => (int) $fila['id'],
                'nombre_usuario'   => (string) $fila['nombre_usuario'],
                'mejor_tiempo'     => (int) $fila['mejor_tiempo'],
                'partidas_ganadas' => (int) $fila['partidas_ganadas'],
                'es_el_jugador'    => ((int) $fila['id'] === $idUsuarioActual),
            ];
            $puesto++;
        }

        return $ranking;
    }

    /**
     * Devuelve el puesto que ocupa un jugador en el ranking de un nivel.
     */
    public static function puestoDe(int $idUsuario, string $nivel): ?int
    {
        foreach (self::porNivel($nivel, $idUsuario) as $fila) {
            if ($fila['id_usuario'] === $idUsuario) {
                return $fila['puesto'];
            }
        }

        return null;
    }
}
