<?php

/**
 * Validador de datos de entrada.
 *
 * Cada método devuelve null cuando el dato es correcto, o un string con el
 * motivo del error cuando no lo es. Así el mensaje que ve el jugador explica
 * exactamente qué está mal.
 */
class Validador
{
    /** Longitud mínima y máxima del nombre de usuario. */
    public const NOMBRE_MIN = 8;
    public const NOMBRE_MAX = 30;

    /** Longitud mínima y máxima de la contraseña. */
    public const CLAVE_MIN = 8;
    public const CLAVE_MAX = 72;

    /**
     * Nombre de usuario: entre 8 y 30 caracteres alfanuméricos, sin especiales.
     */
    public static function nombreUsuario(string $valor): ?string
    {
        $valor = trim($valor);

        if ($valor === '') {
            return 'Ingresá un nombre de usuario.';
        }

        if (strlen($valor) < self::NOMBRE_MIN) {
            return 'El nombre de usuario debe tener al menos ' . self::NOMBRE_MIN . ' caracteres.';
        }

        if (strlen($valor) > self::NOMBRE_MAX) {
            return 'El nombre de usuario no puede tener más de ' . self::NOMBRE_MAX . ' caracteres.';
        }

        if (!preg_match('/^[A-Za-z0-9]+$/', $valor)) {
            return 'El nombre de usuario solo puede tener letras y números, sin espacios ni caracteres especiales.';
        }

        return null;
    }

    /**
     * Contraseña: entre 8 y 72 caracteres alfanuméricos.
     */
    public static function clave(string $valor): ?string
    {
        if ($valor === '') {
            return 'Ingresá una contraseña.';
        }

        if (strlen($valor) < self::CLAVE_MIN) {
            return 'La contraseña debe tener al menos ' . self::CLAVE_MIN . ' caracteres.';
        }

        if (strlen($valor) > self::CLAVE_MAX) {
            return 'La contraseña no puede tener más de ' . self::CLAVE_MAX . ' caracteres.';
        }

        if (!preg_match('/^[A-Za-z0-9]+$/', $valor)) {
            return 'La contraseña solo puede tener letras y números.';
        }

        return null;
    }

    /**
     * Correo electrónico con formato válido.
     */
    public static function email(string $valor): ?string
    {
        $valor = trim($valor);

        if ($valor === '') {
            return 'Ingresá un correo electrónico.';
        }

        if (strlen($valor) > 120) {
            return 'El correo electrónico es demasiado largo.';
        }

        if (!filter_var($valor, FILTER_VALIDATE_EMAIL)) {
            return 'El correo electrónico no tiene un formato válido.';
        }

        return null;
    }

    /**
     * Fecha de nacimiento válida y no futura.
     */
    public static function fechaNacimiento(string $valor): ?string
    {
        if ($valor === '') {
            return 'Ingresá tu fecha de nacimiento.';
        }

        $fecha = DateTime::createFromFormat('Y-m-d', $valor);

        // createFromFormat devuelve false si el formato no coincide con el valor.
        if ($fecha === false || $fecha->format('Y-m-d') !== $valor) {
            return 'La fecha de nacimiento no es válida.';
        }

        if ($fecha > new DateTime('today')) {
            return 'La fecha de nacimiento no puede ser una fecha futura.';
        }

        if ($fecha < new DateTime('1900-01-01')) {
            return 'La fecha de nacimiento no es válida.';
        }

        return null;
    }

    /**
     * País de residencia: debe ser un número de la lista de países.
     */
    public static function pais(mixed $valor): ?string
    {
        if ($valor === null || $valor === '') {
            return 'Elegí tu país de residencia.';
        }

        if (!is_numeric($valor) || (int) $valor != $valor || (int) $valor <= 0) {
            return 'El país de residencia no es válido.';
        }

        return null;
    }

    /**
     * Número entero positivo (por ejemplo, el número que se arriesga en un intento).
     */
    public static function enteroPositivo(mixed $valor): ?string
    {
        if ($valor === null || $valor === '' || !is_scalar($valor)) {
            return 'Tenés que escribir un número entero.';
        }

        $texto = trim((string) $valor);

        if (!preg_match('/^-?\d+$/', $texto)) {
            return 'Tenés que escribir un número entero.';
        }

        // filter_var se encarga también de detectar los números fuera de rango.
        $numero = filter_var($texto, FILTER_VALIDATE_INT);

        if ($numero === false) {
            return 'El número es demasiado grande.';
        }

        if ($numero <= 0) {
            return 'El número debe ser mayor que cero.';
        }

        return null;
    }
}
