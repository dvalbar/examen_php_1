<?php

class Espacio
{
    // Propiedades
    protected string $_identificacion = "";
    protected TipoEspacio $_tipo = TipoEspacio::SALON;
    protected float $_superficie = 7;
    protected string $_descripcion;

    private Detalles $_detalles; // Objeto de la clase detalles

    // Constructor
    public function __construct(Detalles $detalles, string $id = "", int $tipo = 12, float $superficie = 7)
    {
        if ($this->setIdentificacion($id) === "error") {
            throw new Exception("Espacio no creado");
        }
        if ($this->setTipo($tipo) === "error") {
            throw new Exception("Espacio no creado");
        }
        if ($this->setSuperficie($superficie) === "error") {
            throw new Exception("Espacio no creado");
        }

        $this->_descripcion = $this->_tipo->descripcion();

        $this->setDetalles($detalles);
    }

    // Getter's
    public function getIdentificacion(): string
    {
        return $this->_identificacion;
    }

    public function getTipo(): int
    {
        return $this->_tipo->valor();
    }

    public function getSuperficie(): float
    {
        return $this->_superficie;
    }

    public function getDescripcion(): string
    {
        return $this->_descripcion;
    }

    // Setter's
    public function setIdentificacion(string $id): true|string
    {
        if (!validaCadena($id, 20, "")) {
            return "error";
        }

        if ($id === "") {
            return "error";
        }

        $this->_identificacion = $id;
        return true;
    }

    public function setTipo(int $tipo): true|string
    {
        switch ($tipo) {
            case 12:
                $this->_tipo = TipoEspacio::SALON;
                $this->_descripcion = $this->_tipo->descripcion();
                return true;
            case 14:
                $this->_tipo = TipoEspacio::DORMITORIO;
                $this->_descripcion = $this->_tipo->descripcion();
                return true;
            case 16:
                $this->_tipo = TipoEspacio::TERRAZA;
                $this->_descripcion = $this->_tipo->descripcion();
                return true;
            case 18:
                $this->_tipo = TipoEspacio::COCINA;
                $this->_descripcion = $this->_tipo->descripcion();
                return true;
            case 20:
                $this->_tipo = TipoEspacio::BAÑO;
                $this->_descripcion = $this->_tipo->descripcion();
                return true;
            case 22:
                $this->_tipo = TipoEspacio::SOTANO;
                $this->_descripcion = $this->_tipo->descripcion();
                return true;
            default:
                return "error";
        }
    }

    public function setSuperficie(float $superficie): true|string
    {
        if (!validaReal($superficie, 5, PHP_FLOAT_MAX, 7)) {
            return "error";
        }

        $this->_superficie = $superficie;
        return true;
    }

    // MÉTODOS DEL OBJETO DE LA CLASE DETALLES
    /**
     * Método que asigna un objeto Detalles al espacio
     *
     */
    public function setDetalles(Detalles $detalles)
    {
        $this->_detalles = $detalles;
    }

    /**
     * Método que devuelve un array indexado con la clave de las propiedades permitidas
     *
     * @return array
     */
    public function getDetallesClave(): array
    {
        $arrayClaves = [];

        foreach ($this->_detalles as $key => $value) {
            $arrayClaves[] = $key;
        }

        return $arrayClaves;
    }

    /**
     * toString
     *
     * @return string
     */
    public function __toString()
    {
        return "ESPACIO";
    }

    // ===========================================================
    // Esta clase no permite la sobrecarga dinámica de propiedades
    // ===========================================================

    /**
     * Se ejecuta al escribir en una propiedad inaccesible o inexistente.
     * Lanza una excepción para evitar la sobrecarga de propiedades.
     *
     * @param string $name  Nombre de la propiedad.
     * @param mixed  $value Valor que se intentaba asignar.
     * @throws \Exception Siempre.
     * @return void No devuelve nada
     */
    public function __set(string $name, mixed $value): void
    {
        throw new \Exception("La propiedad $name no existe");
    }

    /**
     * Se ejecuta al leer una propiedad inaccesible o inexistente.
     * Lanza una excepción para evitar la sobrecarga de propiedades.
     *
     * @param string $name Nombre de la propiedad.
     * @throws \Exception Siempre.
     * @return mixed No devuelve nada
     */
    public function __get(string $name): mixed
    {
        throw new \Exception("La propiedad $name no existe");
    }

    /**
     * Se ejecuta al usar isset() o empty() sobre una propiedad inaccesible.
     * Siempre devuelve false porque no hay propiedades dinámicas.
     *
     * @param string $name Nombre de la propiedad.
     * @return bool Siempre devolverá falso
     */
    public function __isset(string $name): bool
    {
        // Ninguna propiedad inaccesible "existe"
        return false;
    }

    /**
     * Se ejecuta al usar unset() sobre una propiedad inaccesible.
     * No hace nada.
     *
     * @param string $name Nombre de la propiedad.
     * @return void No devuelve nada
     */
    public function __unset(string $name): void
    {;
        // throw new \Exception('Not implemented');
    }
}
