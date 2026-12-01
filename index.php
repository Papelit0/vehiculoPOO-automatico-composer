<?php
require __DIR__ . "/vendor/autoload.php";
use Controllers\VehiculoController;
use Views\VistaVehiculo;


$vista = new VistaVehiculo;
$controlador = new VehiculoController($vista);
$controlador->demostrar();