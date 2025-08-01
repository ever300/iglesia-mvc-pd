<?php
require_once 'ReporteStrategy.php';

class ReportePDF implements ReporteStrategy {
    public function generarReporte($datos) {
        require_once __DIR__ . '/../libs/tcpdf/tcpdf.php';

        $pdf = new TCPDF('P', 'mm', 'A4', true, 'UTF-8', false);
        $pdf->SetCreator('Iglesia MVC');
        $pdf->SetAuthor('Sistema de Gestión Iglesia');
        $pdf->SetTitle('Reporte de Contribuciones');
        $pdf->SetSubject('Contribuciones');
        $pdf->SetMargins(10, 20, 10);
        $pdf->AddPage();

        $html = '<h2 style="text-align:center;">Reporte de Contribuciones</h2>';
        $html .= '<table border="1" cellpadding="4" cellspacing="0"><thead><tr>';
        $html .= '<th>ID</th><th>Miembro</th><th>Evento</th><th>Tipo</th><th>Monto</th><th>Fecha</th>';
        $html .= '</tr></thead><tbody>';
        foreach ($datos as $row) {
            $html .= '<tr>';
            $html .= '<td>' . htmlspecialchars($row['id']) . '</td>';
            $html .= '<td>' . htmlspecialchars($row['miembro_nombre']) . '</td>';
            $html .= '<td>' . htmlspecialchars($row['evento_nombre']) . '</td>';
            $html .= '<td>' . htmlspecialchars($row['tipo']) . '</td>';
            $html .= '<td>' . htmlspecialchars($row['monto']) . '</td>';
            $html .= '<td>' . htmlspecialchars($row['fecha_registro']) . '</td>';
            $html .= '</tr>';
        }
        $html .= '</tbody></table>';

        $pdf->writeHTML($html, true, false, true, false, '');

        // Descargar el PDF directamente
        $pdf->Output('reporte_contribuciones.pdf', 'D'); // 'D' fuerza descarga
        exit;
    }
}
