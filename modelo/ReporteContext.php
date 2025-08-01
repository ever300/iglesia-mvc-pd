<?php
class ReporteContext {
    private $strategy;

    public function setStrategy(ReporteStrategy $strategy) {
        $this->strategy = $strategy;
    }

    public function generar($datos) {
        return $this->strategy->generarReporte($datos);
    }
}
