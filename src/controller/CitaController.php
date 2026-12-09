<?php

namespace controller;

use model\cita;
use view\vistaCita;

class CitaController {
    private vistaCita $vista;
    /**
     * @param vistaCita $vista
     */
    public function __construct(vistaCita $vista) {
        $this->vista = $vista;
    }

    public function demostrar() {}
}