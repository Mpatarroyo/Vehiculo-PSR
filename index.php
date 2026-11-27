<?php

use Views\VistaVehiculo;
use Controllers\VehiculoController;

spl_autoload_register(function (string $class) {
    $path = str_replace("\\", "/", $class) . '.php';
    $path = __DIR__ . '/src/' . $path;
    require $path;
});

$vista = new VistaVehiculo();
$controller = new VehiculoController($vista);

$controller->demostrar();
