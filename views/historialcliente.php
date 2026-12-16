<?php
$titulo = 'Historial y vacunas'; $seccion = 'historial';
$error = isset($_GET['error']) ? $_GET['error'] : '';
include __DIR__ . '/header.php';
?>
<div class="page-head">
    <div>
        <h1>Historial y vacunas</h1>
        <p>Elige una mascota para ver su historial médico y su carnet de vacunación</p>
    </div>
</div>

<?php if ($error == 'mascota'): ?>
    <div class="alert alert-danger rounded-4">Mascota no encontrada.</div>
<?php endif; ?>

<div class="card-soft">
    <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Nombre</th><th>Especie</th><th>Raza</th><th>Sexo</th><th>Edad</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>
            <?php foreach ($mascotas as $m): ?>
                <tr>
                    <td class="fw-semibold"><?php echo e($m['nombre']); ?></td>
                    <td><span class="badge-fecha"><?php echo e($m['especie']); ?></span></td>
                    <td><?php echo $m['raza'] ? e($m['raza']) : '<span class="text-muted">—</span>'; ?></td>
                    <td><?php echo e($m['sexo']); ?></td>
                    <td><?php echo $m['edad'] ? e($m['edad']) : '<span class="text-muted">—</span>'; ?></td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-primary rounded-3"
                           href="index.php?controller=historial&action=ver&mascota_id=<?php echo (int)$m['id']; ?>">
                            <i class="bi bi-journal-medical"></i> Ver historial y carnet</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$mascotas): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">Aún no tienes mascotas registradas.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/footer.php'; ?>
