<?php
namespace model;
class cita {
    private int $numero;
    private int $tipo;
    private float $tarifa;
    private float $calcularValorFinal;
    

    public function __construct(int $numero, int $tipo, float $tarifa, float $calcularValorFinal) {
        $this ->numero = $numero;
        $this ->tipo = $tipo;
        $this ->tarifa = $tarifa;
        $this ->calcularValorFinal = $calcularValorFinal;
    }

    public function getNumero(){
        return $this->numero;
    }

    public function getTipo() {
        if ($this->tipo >= 1 && $this->tipo <= 3) {
            return $this->tipo;
        } else if ($this->tipo >= 4 && $this->tipo <= 5) {
            return $this->tipo;
        } 
        else {
            return "Tipo de cita inválido";
        }
    }
    public function getTarifa() {
        return $this -> tarifa;
    }

    public function getValorFinal() {
        return $this->calcularValorFinal;
    }


    public function mostrarInformacion() {
        return "Numero: {$this->numero} | Tipo: {$this->tipo} | tarifa: {$this->tarifa} | valorTotal: {$this->calcularValorFinal}";
    }

    public function setNumero($numero) {
        $this->numero = $numero;
    }

    public function setTipo($tipo) {
        $this->tipo = $tipo;
    }

    public function setTarifa($tarifa) {
        $this->tarifa = $tarifa;
    }

    public function calcularValorFinal($valorFinal) {
        switch ($this->tipo) {
        case 1:
            $this->calcularValorFinal = $this->tarifa * 0.5;
            break;
        case 2: 
            $this->calcularValorFinal = $this->tarifa * 1.50;
            break;
        }
    return $this->calcularValorFinal;
}

public function mostrarInfo(): string {
    return "Numero de cita: {$this->numero} | La Cita es de Tipo: {$this->tipo} |La Tarifa es de: {$this->tarifa} |Dependiendo del Tipo su Valor Final: {$this->calcularValorFinal}";
}
}