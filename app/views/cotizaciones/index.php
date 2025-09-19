<h1 class="mt-4">Gestión de Cotizaciones</h1>
<ol class="breadcrumb mb-4">
    <li class="breadcrumb-item"><a href="<?= BASE_URL ?>panel">Panel de Control</a></li>
    <li class="breadcrumb-item active">Cotizaciones</li>
</ol>

<div class="card mb-4">
    <div class="card-header">
        <i class="fas fa-file-alt me-1"></i>
        Lista de Cotizaciones
        <a href="<?= BASE_URL ?>cotizaciones/crear" class="btn btn-primary btn-sm float-end">Crear Cotización</a>
    </div>
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Cliente</th>
                    <th>Fecha</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($cotizaciones)): ?>
                    <tr>
                        <td colspan="6" class="text-center">No hay cotizaciones registradas.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($cotizaciones as $cotizacion): ?>
                    <tr>
                        <td><?= htmlspecialchars($cotizacion['id_cotizacion']) ?></td>
                        <td><?= htmlspecialchars($cotizacion['cliente_nombre'] ?? 'N/A') ?></td>
                        <td><?= htmlspecialchars(date('d/m/Y', strtotime($cotizacion['fecha_creacion']))) ?></td>
                        <td>$<?= number_format($cotizacion['total'], 2) ?></td>
                        <td><?= htmlspecialchars($cotizacion['estado']) ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>cotizaciones/editar/<?= $cotizacion['id_cotizacion'] ?>" class="btn btn-warning btn-sm">Editar</a>
                            <?php if ($cotizacion['estado'] !== 'Facturada'): ?>
                                <a href="<?= BASE_URL ?>cotizaciones/generar-factura/<?= $cotizacion['id_cotizacion'] ?>" class="btn btn-success btn-sm">Generar Factura</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
// Es seguro iniciar la sesión aquí si no está iniciada
if (session_status() === PHP_SESSION_NONE) { session_start(); }

$error = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_error']); // Limpiar para que no se muestre de nuevo

$success = $_SESSION['flash_success'] ?? '';
unset($_SESSION['flash_success']);
?>

<?php if (!empty($error)): ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: <?= json_encode($error) ?>,
        });
    });
</script>
<?php endif; ?>

<?php if (!empty($success)): ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'success',
            title: 'Éxito',
            text: <?= json_encode($success) ?>,
        });
    });
</script>
<?php endif; ?>