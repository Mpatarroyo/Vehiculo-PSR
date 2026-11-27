<?php

use View\VistaVehiculo;
use App\Controller\VehiculoController;

spl_autoload_register(function (string $class) {
    $path = str_replace("\\", "/", $class) . '.php';
    $path = 'src/' . $path;
    require $path;
});

$vista = new VistaVehiculo();
$controller = new VehiculoController($vista);

$controller->demostrar();
