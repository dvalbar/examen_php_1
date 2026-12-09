<?php

class Detalles implements Iterator
{
    // Propiedades
    private float $_importePresupuesto; // Propiedad para el presupuesto
    private array $_arrayNombres; // Array con los nombre de las propiedades
    private array $_arrayValores; // Array con los valores de las propiedades

    private int $_claveActual; // Clave para Iterator

    // Constructor
    public function __construct(float $presupuesto, array $nombre, array $valores)
    {
        $this->setImporte($presupuesto);

        $this->_arrayNombres[] = "presu";
        $this->_arrayValores[] = $this->_importePresupuesto;

        if (count($nombre) === count($valores)) {
            // Recorrer valores y añadirlos a $_arrayNombres
            foreach ($nombre as $value) {
                $this->_arrayNombres[] = $value;
            }

            // Recorrer valores y añadirlos a $_arrayValores
            foreach ($valores as $value) {
                $this->_arrayValores[] = $value;
            }
        }
    }

    // Setter's
    public function setImporte(float $importe)
    {
        $this->_importePresupuesto = $importe;
    }

    // __toString
    public function __toString()
    {
        return "DETALLES";
    }

    // ================
    // MÉTODOS ITERATOR
    // ================

    /**
     * rewind()
     *
     * @return void
     */
    public function rewind(): void
    {
        $this->_claveActual = 0; // Posición a 0
    }

    /**
     * valid()
     *
     * @return boolean
     */
    public function valid(): bool
    {
        // Valido siempre que la posición sea menor que la longitud
        return $this->_claveActual < (count($this->_arrayNombres));
    }

    /**
     * current()
     *
     * @return mixed
     */
    public function current(): mixed
    {
        // Devuelve el valor de la posición actual
        // Miramos el valor en el array de valores
        return array_values($this->_arrayValores)[$this->_claveActual];
    }

    /**
     * key()
     *
     * @return mixed
     */
    public function key(): mixed
    {
        // Devuelve la clave de la posición actual
        // Miramos la clave en el array de nombres
        return mb_strtoupper(array_values($this->_arrayNombres)[$this->_claveActual]);
    }

    /**
     * next()
     *
     * @return void
     */
    public function next(): void
    {
        // Avanza hacia adelante la iteración
        $this->_claveActual++;
    }

    // =====================
    // SOBRECARGA DINÁMICA
    // =====================

    public function __set(string $name, mixed $value): void
    {
        $nombreFormateado = mb_strtolower($name); // Propiedad a minusculas

        $this->_arrayNombres[] = $nombreFormateado;
        $this->_arrayValores[] = $value;
    }

    /**
     * @throws Exception Si el elemento no existe
     */
    public function __get(string $name): mixed
    {
        $nombreFormateado = mb_strtolower($name); // Propiedad a minusculas

        if (array_search($nombreFormateado, $this->_arrayNombres)) {
            $clave = array_search($nombreFormateado, $this->_arrayNombres);
            return $this->_arrayNombres[$clave];
        }

        throw new Exception("El elemento '$name' no existe");
    }

    /**
     * __isset()
     *
     * @param string $name
     * @return boolean
     */
    public function __isset(string $name): bool
    {
        $nombreFormateado = mb_strtolower($name); // Propiedad a minusculas

        return isset($this->_otras[$nombreFormateado]);
    }

    /**
     * __unset()
     *
     * @param string $name
     * @return void
     */
    public function __unset(string $name): void
    {
        $nombreFormateado = mb_strtolower($name); // Propiedad a minusculas

        unset($this->_otras[$nombreFormateado]);
    }
}
