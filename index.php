<?php

require __DIR__ ."/vendor/autoload.php"; 

use Controller\PersonajeController;
use View\VistaPersonaje;

$vista = new VistaPersonaje();
$controller = new PersonajeController($vista);

$controller->datos();