<?php
/*require_once __DIR__ . '/../../modelo/ReporteStrategy.php';*/
require_once __DIR__ . '/../../modelo/ReportePDF.php';
require_once __DIR__ . '/../../modelo/ReporteExcel.php';
require_once __DIR__ . '/../../modelo/ReporteContext.php';
require_once __DIR__ . '/../../modelo/MContribucion.php';

class ReporteContribuciones {
    private $context;
    private $modelo;

    public function __construct() {
        $this->context = new ReporteContext();
        $this->modelo = new MContribucion();
    }

    public function getDatos() {
        return $this->modelo->listarContribucion();
    }

    public function generar($tipo) {
        $datos = $this->getDatos();
        if ($tipo === 'pdf') {
            $this->context->setStrategy(new ReportePDF());
        } elseif ($tipo === 'excel') {
            $this->context->setStrategy(new ReporteExcel());
        } else {
            throw new Exception("Tipo de reporte no soportado");
        }
        return $this->context->generar($datos);
    }
}
