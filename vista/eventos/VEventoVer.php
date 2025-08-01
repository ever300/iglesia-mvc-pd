<?php
// Vista para mostrar los detalles de un evento
require_once __DIR__ . '/../../vista/componentes/header.php';
require_once __DIR__ . '/../../vista/componentes/navbar.php';
?>
<div class="container mt-4">
    <h1>Detalles del Evento</h1>
    <a href="index.php?controller=evento&action=listarEvento" class="btn btn-secondary mb-3">Volver al listado</a>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title"><?php echo htmlspecialchars($evento['nombre']); ?></h5>
            <p class="card-text"><strong>Categoría:</strong> <?php 
                foreach ($categorias as $cat) {
                    if ($cat['id'] == $evento['categoria_id']) {
                        echo htmlspecialchars($cat['nombre']);
                        break;
                    }
                }
            ?></p>
            <p class="card-text"><strong>Fecha Inicio:</strong> <?php echo htmlspecialchars($evento['fecha_inicio']); ?></p>
            <p class="card-text"><strong>Fecha Final:</strong> <?php echo htmlspecialchars($evento['fecha_final']); ?></p>
            <p class="card-text"><strong>Lugar:</strong> <?php echo htmlspecialchars($evento['lugar']); ?></p>
            <h6 class="mt-4">Asistentes</h6>
            <?php if (!empty($asistentes_evento)): ?>
                <ul>
                <?php foreach ($asistentes_evento as $asistente): ?>
                    <li><?php echo htmlspecialchars($asistente['miembro_nombre']) . ' (' . htmlspecialchars($asistente['cargo_nombre']) . ')'; ?></li>
                <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="text-muted">No hay asistentes registrados.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../../vista/componentes/footer.php'; ?>
