<?php

namespace App\Controller;

use DataBase\Models\Vehiculo;
use DataBase\Models\Auto;
use DataBase\Models\Moto;
use View\VistaVehiculo;


class VehiculoController
{
    private $vista;

    public function __construct(VistaVehiculo $vista)
    {
        $this->vista = $vista;
    }

    public function demostrar()
    {
        $this->vista->mostrarTitulo("Demostración de POO - Vehículos MVC ADSO 3314171");
        $vehiculos = array(
            new Vehiculo("Genérica", "vehiculo", "Disponible"),
            new Auto("Ford", "Nuevesitico", 2),
            new Auto("Volkswagen", "Usado", 5),
            new Moto("Yamaha", "Nuevo", 150),
            new Moto("Suzuki", "En reparación", 250),
        );

        $this->vista->mostrarSeparador();

        foreach ($vehiculos as $vehiculo) {
            $this->vista->mostrarVehiculo($vehiculo);
        }

        $this->vista->mostrarSeparador();
    }
}
