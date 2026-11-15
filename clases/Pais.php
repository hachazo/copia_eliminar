<?php

/**
 * País de residencia del jugador.
 *
 * Los países se cargan en la base de datos desde el script SQL y se muestran
 * en el <select> del formulario de registro.
 */
class Pais
{
    private int $id;
    private string $nombre;

    private function __construct(int $id, string $nombre)
    {
        $this->id = $id;
        $this->nombre = $nombre;
    }

    /**
     * Devuelve todos los países ordenados alfabéticamente.
     *
     * @return array<int, self>
     */
    public static function listar(): array
    {
        $filas = Conexion::todas('SELECT id, nombre FROM paises ORDER BY nombre');

        $paises = [];
        foreach ($filas as $fila) {
            $paises[] = new self((int) $fila['id'], (string) $fila['nombre']);
        }

        return $paises;
    }

    /**
     * Busca un país por su identificador.
     */
    public static function buscarPorId(int $id): ?self
    {
        $fila = Conexion::fila('SELECT id, nombre FROM paises WHERE id = ?', 'i', [$id]);

        if ($fila === null) {
            return null;
        }

        return new self((int) $fila['id'], (string) $fila['nombre']);
    }

    /**
     * Indica si el identificador corresponde a un país existente.
     */
    public static function existe(int $id): bool
    {
        return self::buscarPorId($id) !== null;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNombre(): string
    {
        return $this->nombre;
    }
}
