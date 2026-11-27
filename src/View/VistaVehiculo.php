<?php

namespace View;
use DataBase\Models\Vehiculo;

class VistaVehiculo {


    public function mostrarVehiculo(Vehiculo $vehiculo){
        echo $vehiculo->mostrarInfo() . PHP_EOL;
    }

    public function mostrarSeparador() {
        echo str_repeat('-', 60) . PHP_EOL;
    }

    public function mostrarTitulo($titulo){
        echo PHP_EOL . "=== {$titulo} ===" . PHP_EOL;
    }
}
