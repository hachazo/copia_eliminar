<?php

/**
 * Jugador registrado en la aplicación.
 *
 * La contraseña nunca se guarda en claro: se almacena el hash generado con
 * password_hash() y se compara con password_verify().
 */
class Usuario
{
    private int $id;
    private string $nombreUsuario;
    private string $email;
    private string $claveHash;
    private string $fechaNacimiento;
    private int $idPais;
    private string $fechaRegistro;

    private function __construct(
        int $id,
        string $nombreUsuario,
        string $email,
        string $claveHash,
        string $fechaNacimiento,
        int $idPais,
        string $fechaRegistro
    ) {
        $this->id = $id;
        $this->nombreUsuario = $nombreUsuario;
        $this->email = $email;
        $this->claveHash = $claveHash;
        $this->fechaNacimiento = $fechaNacimiento;
        $this->idPais = $idPais;
        $this->fechaRegistro = $fechaRegistro;
    }

    /**
     * Construye un usuario a partir de una fila de la tabla usuarios.
     *
     * @param array<string, mixed> $fila
     */
    public static function desdeFila(array $fila): self
    {
        return new self(
            (int) $fila['id'],
            (string) $fila['nombre_usuario'],
            (string) $fila['email'],
            (string) $fila['clave_hash'],
            (string) $fila['fecha_nacimiento'],
            (int) $fila['id_pais'],
            (string) $fila['fecha_registro']
        );
    }

    /**
     * Busca un usuario por su nombre de usuario.
     */
    public static function buscarPorNombre(string $nombreUsuario): ?self
    {
        $fila = Conexion::fila(
            'SELECT * FROM usuarios WHERE nombre_usuario = ?',
            's',
            [$nombreUsuario]
        );

        return $fila === null ? null : self::desdeFila($fila);
    }

    /**
     * Indica si el nombre de usuario ya está en uso.
     */
    public static function existeNombre(string $nombreUsuario): bool
    {
        $fila = Conexion::fila(
            'SELECT id FROM usuarios WHERE nombre_usuario = ?',
            's',
            [$nombreUsuario]
        );

        return $fila !== null;
    }

    /**
     * Registra un jugador nuevo y devuelve el identificador asignado.
     *
     * @throws RuntimeException si el nombre de usuario ya existe.
     */
    public static function registrar(
        string $nombreUsuario,
        string $email,
        string $clave,
        string $fechaNacimiento,
        int $idPais
    ): int {
        if (self::existeNombre($nombreUsuario)) {
            throw new RuntimeException('El nombre de usuario "' . $nombreUsuario . '" ya está en uso.');
        }

        // La contraseña se guarda encriptada, nunca en claro.
        $claveHash = password_hash($clave, PASSWORD_DEFAULT);

        if ($claveHash === false) {
            throw new RuntimeException('No se pudo encriptar la contraseña.');
        }

        try {
            Conexion::ejecutar(
                'INSERT INTO usuarios (nombre_usuario, email, clave_hash, fecha_nacimiento, id_pais, fecha_registro)
                 VALUES (?, ?, ?, ?, ?, ?)',
                'ssssis',
                [
                    $nombreUsuario,
                    $email,
                    $claveHash,
                    $fechaNacimiento,
                    $idPais,
                    date('Y-m-d H:i:s'),
                ]
            );
        } catch (RuntimeException $e) {
            // La base rejects duplicados: la restricción UNIQUE es la última línea de defensa.
            throw new RuntimeException('El nombre de usuario "' . $nombreUsuario . '" ya está en uso.');
        }

        return Conexion::ultimoId();
    }

    /**
     * Hash de relleno: sirve para que el tiempo de respuesta sea el mismo
     * exista el usuario o no (así no se puede adivinar qué nombres están
     * registrados mirando cuánto tarda el login).
     */
    private const HASH_RELLENO = '$2y$10$8ClQIFG1IuupdLc/8SFX0OnzEeiqYb2Q7oRpNLAUtas6ykxLZrpJC';

    /**
     * Autentica al jugador: devuelve el usuario si la contraseña es correcta.
     */
    public static function autenticar(string $nombreUsuario, string $clave): ?self
    {
        $usuario = self::buscarPorNombre($nombreUsuario);

        if ($usuario === null) {
            // Se verifica igual contra un hash para que el tiempo de respuesta
            // no revele si el nombre de usuario existe o no.
            password_verify($clave, self::HASH_RELLENO);

            return null;
        }

        if (!$usuario->verificarClave($clave)) {
            return null;
        }

        return $usuario;
    }

    /**
     * Comprueba la contraseña contra el hash guardado.
     */
    public function verificarClave(string $clave): bool
    {
        return password_verify($clave, $this->claveHash);
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getNombreUsuario(): string
    {
        return $this->nombreUsuario;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getFechaNacimiento(): string
    {
        return $this->fechaNacimiento;
    }

    public function getIdPais(): int
    {
        return $this->idPais;
    }

    public function getFechaRegistro(): string
    {
        return $this->fechaRegistro;
    }
}
