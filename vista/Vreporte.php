<?php
require_once __DIR__ . '/../controlador/CReporte.php';

$mensaje = '';
$datos = [
    ['nombre' => 'Juan', 'monto' => 100],
    ['nombre' => 'Ana', 'monto' => 200]
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo = $_POST['tipo_reporte'] ?? 'pdf';
    $reporte = new CReporte();
    try {
        $mensaje = $reporte->generarReporte($tipo, $datos);
    } catch (Exception $e) {
        $mensaje = $e->getMessage();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Generar Reporte</title>
</head>
<body>
    <h1>Generar Reporte de Contribuciones</h1>
    <form method="post">
        <label for="tipo_reporte">Tipo de reporte:</label>
        <select name="tipo_reporte" id="tipo_reporte">
            <option value="pdf">PDF</option>
            <option value="excel">Excel</option>
        </select>
        <button type="submit">Generar</button>
    </form>
    <?php if ($mensaje): ?>
        <p><strong>Resultado:</strong> <?= htmlspecialchars($mensaje) ?></p>
    <?php endif; ?>
</body>
</html>
