<?php

namespace DataBase\Models;

class Moto extends Vehiculo
{
    private $cilindrada;

    public function __construct(string $marca, string $estado, int $cilindrada)
    {
        parent::__construct($marca, "Moto", $estado);
        $this->cilindrada = $cilindrada;
    }

    public function getCilindrada()
    {
        return $this->cilindrada;
    }

    public function setCilindrada(int $cilindrada)
    {
        $this->cilindrada = $cilindrada;
    }

    public function mostrarInfo()
    {
        return parent::mostrarInfo() . " | Cilindrada: {$this->cilindrada}";
    }
}
