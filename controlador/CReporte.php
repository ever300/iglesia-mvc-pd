<?php
require_once __DIR__ . '/../modelo/ReporteContext.php';
require_once __DIR__ . '/../modelo/ReportePDF.php';
require_once __DIR__ . '/../modelo/ReporteExcel.php';

class CReporte {
    public function generarReporte($tipo, $datos) {
        $context = new ReporteContext();

        if ($tipo === 'pdf') {
            $context->setStrategy(new ReportePDF());
        } elseif ($tipo === 'excel') {
            $context->setStrategy(new ReporteExcel());
        } else {
            throw new Exception("Tipo de reporte no soportado");
        }

        return $context->generar($datos);
    }
}
