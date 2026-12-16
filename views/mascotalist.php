<?php
$titulo = 'Mascotas'; $seccion = $propias ? 'mascotas' : 'clientes';
include __DIR__ . '/header.php';
$urlNueva = 'index.php?controller=mascota&action=create' . ($propias ? '' : '&cliente_id=' . (int)$cliente['id']);
?>
<div class="page-head">
    <div>
        <h1><?php echo $propias ? 'Mis mascotas' : 'Mascotas de ' . e($cliente['nombre'] . ' ' . $cliente['apellido']); ?></h1>
        <p><?php echo $propias ? 'Registra y consulta a tus mascotas' : 'DNI ' . e($cliente['dni']); ?></p>
    </div>
    <div class="d-flex gap-2">
        <?php if (!$propias): ?><a class="btn btn-soft" href="index.php?controller=cliente&action=list">Volver a clientes</a><?php endif; ?>
        <a class="btn btn-accent" href="<?php echo e($urlNueva); ?>"><i class="bi bi-plus-lg"></i> Registrar mascota</a>
    </div>
</div>

<?php if ($ok == 'creada'): ?>
    <div class="alert alert-success rounded-4">Mascota registrada correctamente.</div>
<?php endif; ?>

<div class="card-soft">
    <table class="table table-hover align-middle mb-0" id="tabla">
        <thead>
            <tr><th>Nombre</th><th>Especie</th><th>Raza</th><th>Sexo</th><th>Edad</th><th>Peso</th></tr>
        </thead>
        <tbody>
            <?php foreach ($mascotas as $m): ?>
                <tr>
                    <td class="fw-semibold"><?php echo e($m['nombre']); ?></td>
                    <td><span class="badge-fecha"><?php echo e($m['especie']); ?></span></td>
                    <td><?php echo $m['raza'] ? e($m['raza']) : '<span class="text-muted">—</span>'; ?></td>
                    <td><?php echo e($m['sexo']); ?></td>
                    <td><?php echo $m['edad'] ? e($m['edad']) : '<span class="text-muted">—</span>'; ?></td>
                    <td><?php echo $m['peso_kg'] ? e($m['peso_kg']) . ' kg' : '<span class="text-muted">—</span>'; ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$mascotas): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">Aún no hay mascotas registradas.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/footer.php'; ?>
