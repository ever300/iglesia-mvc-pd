<?php
require_once __DIR__ . '/../modulo/reportes/ReporteContribuciones.php';

$tipo = $_POST['tipo_reporte'] ?? '';
$datos = [];
$tablaHtml = '';
$mensaje = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reporte = new ReporteContribuciones();
    try {
        // Obtenemos los datos reales para la tabla HTML
        $datos = $reporte->getDatos();
        if ($tipo === 'pdf') {
            $reporte->generar('pdf'); // Esto termina el flujo con exit.
        }
        if ($tipo === 'excel') {
            $reporte->generar('excel'); // Esto termina el flujo con exit.
        }
        if ($tipo === 'html' || $tipo === '') {
            // Generar la tabla HTML de contribuciones
            if (count($datos) > 0) {
                $tablaHtml = '<div class="table-responsive mt-4"><table class="table table-bordered table-striped"><thead class="table-primary"><tr>';
                $tablaHtml .= '<th>ID</th><th>Miembro</th><th>Evento</th><th>Tipo</th><th>Monto</th><th>Fecha</th></tr></thead><tbody>';
                foreach ($datos as $row) {
                    $tablaHtml .= '<tr>';
                    $tablaHtml .= '<td>' . htmlspecialchars($row['id']) . '</td>';
                    $tablaHtml .= '<td>' . htmlspecialchars($row['miembro_nombre']) . '</td>';
                    $tablaHtml .= '<td>' . htmlspecialchars($row['evento_nombre']) . '</td>';
                    $tablaHtml .= '<td>' . htmlspecialchars($row['tipo']) . '</td>';
                    $tablaHtml .= '<td>' . htmlspecialchars($row['monto']) . '</td>';
                    $tablaHtml .= '<td>' . htmlspecialchars($row['fecha_registro']) . '</td>';
                    $tablaHtml .= '</tr>';
                }
                $tablaHtml .= '</tbody></table></div>';
            } else {
                $tablaHtml = '<div class="alert alert-warning mt-4">No hay contribuciones registradas.</div>';
            }
        } else {
            // Simulación de descarga para PDF/Excel
            $mensaje = "Simulación: Se generaría un archivo $tipo con " . count($datos) . " registros.";
        }
    } catch (Exception $e) {
        $mensaje = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Contribuciones</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="../recursos/estilos.css">
</head>
<body>
<?php require_once __DIR__ . '/componentes/navbar.php'; ?>

<div class="container mt-4">
    <h2 class="mb-4"><i class="bi bi-bar-chart-fill"></i> Reporte de Contribuciones</h2>
    <form method="post" class="row g-3 align-items-end">
        <div class="col-auto">
            <label for="tipo_reporte" class="form-label">Tipo de reporte:</label>
            <select name="tipo_reporte" id="tipo_reporte" class="form-select">
                <option value="html"<?= ($tipo === 'html' || $tipo === '') ? ' selected' : '' ?>>Vista en pantalla</option>
                <option value="pdf"<?= ($tipo === 'pdf') ? ' selected' : '' ?>>PDF</option>
                <option value="excel"<?= ($tipo === 'excel') ? ' selected' : '' ?>>Excel</option>
            </select>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary"><i class="bi bi-file-earmark-bar-graph"></i> Generar</button>
        </div>
    </form>
    <?php if ($mensaje): ?>
        <div class="alert alert-info mt-4"> <?= htmlspecialchars($mensaje) ?> </div>
    <?php endif; ?>
    <?= $tablaHtml ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
