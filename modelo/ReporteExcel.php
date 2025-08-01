<?php
require_once 'ReporteStrategy.php';

class ReporteExcel implements ReporteStrategy {
    public function generarReporte($datos) {
        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="reporte_contribuciones.csv"');
        $output = fopen('php://output', 'w');
        // Encabezados
        fputcsv($output, ['ID', 'Miembro', 'Evento', 'Tipo', 'Monto', 'Fecha']);
        foreach ($datos as $row) {
            fputcsv($output, [
                $row['id'],
                $row['miembro_nombre'],
                $row['evento_nombre'],
                $row['tipo'],
                $row['monto'],
                $row['fecha_registro']
            ]);
        }
        fclose($output);
        exit;
    }
}
