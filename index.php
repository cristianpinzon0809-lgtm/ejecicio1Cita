<?php

use controller\citaController;
use view\vistaCita;

spl_autoload_register(function (string $class) {
    $path = str_replace("\\","/", $class).".php";
    $path = 'src/'.$path;
    require $path;
});


$vista = new vistaCita();
$controlador = new citaController($vista);

$controller->demostrar();