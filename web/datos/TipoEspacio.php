<?php

/**
 * Enum Calidad
 */
enum TipoEspacio: int
{
    case SALON = 12;
    case DORMITORIO = 14;
    case TERRAZA = 16;
    case COCINA = 18;
    case BAÑO = 20;
    case SOTANO = 22;

    /**
     * Devuelve el nombre del caso concreto (por ejemplo: "SALON").
     *
     * @return string Devuelve el nombre del caso concreto
     */
    function descripcion(): string
    {
        return $this->name;
    }

    /**
     * Devuelve el valor numérico del caso concreto (por ejemplo: 12).
     *
     * @return int Devuelve el valor numérico del caso concreto
     */
    function valor(): int
    {
        return $this->value;
    }

    /**
     * Devuelve un array con todos los casos del enumerado.
     *
     * @return array Devuelve un array con todos los casos del enumerado.
     */
    static function casos(): array
    {
        // Devuelve todos los casos del enumerado
        return self::cases();
    }
}
