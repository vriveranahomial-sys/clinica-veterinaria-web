<?php
$titulo = 'Buscar mascotas'; $seccion = 'buscar';
include __DIR__ . '/header.php';
?>
<div class="page-head">
    <div>
        <h1>Buscar mascotas</h1>
        <p>Por nombre de la mascota, nombre o DNI del dueño</p>
    </div>
</div>

<form method="GET" action="index.php" class="d-flex gap-2 mb-3">
    <input type="hidden" name="controller" value="mascota">
    <input type="hidden" name="action" value="buscar">
    <input type="text" name="q" class="form-control" placeholder="Ej.: Firulais, Pérez o 12345678"
           value="<?php echo e($q); ?>">
    <button type="submit" class="btn btn-accent"><i class="bi bi-search"></i> Buscar</button>
    <?php if ($q != ''): ?><a href="index.php?controller=mascota&action=buscar" class="btn btn-soft">Limpiar</a><?php endif; ?>
</form>

<div class="card-soft">
    <table class="table table-hover align-middle mb-0" id="tabla">
        <thead>
            <tr><th>Mascota</th><th>Especie</th><th>Raza</th><th>Sexo</th><th>Edad</th><th>Peso</th><th>Dueño</th><th>Teléfono</th><th class="text-end">Acciones</th></tr>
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
                    <td><?php echo e($m['cliente']); ?><br><small class="text-muted">DNI <?php echo e($m['cliente_dni']); ?></small></td>
                    <td><?php echo $m['cliente_telefono'] ? e($m['cliente_telefono']) : '<span class="text-muted">—</span>'; ?></td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-primary rounded-3" href="index.php?controller=atencion&action=historial&mascota_id=<?php echo (int)$m['id']; ?>">
                            <i class="bi bi-journal-medical"></i> Historial</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$mascotas): ?>
                <tr><td colspan="9" class="text-center text-muted py-4">No se encontraron mascotas.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/footer.php'; ?>
