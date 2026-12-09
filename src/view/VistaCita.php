<?php

namespace view;
use model\Cita;

class VistaCita {

/**
 * @param Cita $cita
 */
public function mostrarInformacion(Cita $cita) {
    echo $cita->mostrarInformacion() . PHP_EOL;
}
}