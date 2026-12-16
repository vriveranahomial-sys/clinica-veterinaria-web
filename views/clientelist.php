<?php
$titulo = 'Clientes'; $seccion = 'clientes';
include __DIR__ . '/header.php';
?>
<div class="page-head">
    <div>
        <h1>Clientes</h1>
        <p>Registrar y buscar clientes de la clínica</p>
    </div>
    <a class="btn btn-accent" href="index.php?controller=cliente&action=create">
        <i class="bi bi-plus-lg"></i> Registrar cliente
    </a>
</div>

<?php if ($ok == 'creado'): ?>
    <div class="alert alert-success rounded-4">Cliente registrado correctamente.</div>
<?php elseif ($ok == 'actualizado'): ?>
    <div class="alert alert-success rounded-4">Cliente actualizado correctamente.</div>
<?php endif; ?>

<form method="GET" action="index.php" class="d-flex gap-2 mb-3">
    <input type="hidden" name="controller" value="cliente">
    <input type="hidden" name="action" value="list">
    <input type="text" name="q" class="form-control" placeholder="Buscar por DNI, nombre, apellido o email..."
           value="<?php echo e($q); ?>">
    <button type="submit" class="btn btn-accent"><i class="bi bi-search"></i> Buscar</button>
    <?php if ($q != ''): ?><a href="index.php?controller=cliente&action=list" class="btn btn-soft">Limpiar</a><?php endif; ?>
</form>

<div class="card-soft">
    <table class="table table-hover align-middle mb-0" id="tabla">
        <thead>
            <tr><th>DNI</th><th>Nombre</th><th>Email</th><th>Teléfono</th><th>Mascotas</th><th>Estado</th><th class="text-end">Acciones</th></tr>
        </thead>
        <tbody>
            <?php foreach ($clientes as $c): ?>
                <tr>
                    <td><?php echo e($c['dni']); ?></td>
                    <td class="fw-semibold"><?php echo e($c['nombre'] . ' ' . $c['apellido']); ?></td>
                    <td><?php echo e($c['email']); ?></td>
                    <td><?php echo $c['telefono'] ? e($c['telefono']) : '<span class="text-muted">—</span>'; ?></td>
                    <td><span class="badge-fecha"><?php echo (int)$c['mascotas']; ?></span></td>
                    <td>
                        <?php if ($c['activo']): ?><span class="badge-activo">Activo</span>
                        <?php else: ?><span class="badge-inactivo">Inactivo</span><?php endif; ?>
                    </td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-success rounded-3"
                           href="index.php?controller=mascota&action=cliente&id=<?php echo (int)$c['id']; ?>">
                            <i class="bi bi-heart-fill"></i> Mascotas
                        </a>
                        <a class="btn btn-sm btn-outline-secondary rounded-3"
                           href="index.php?controller=cita&action=create&cliente_id=<?php echo (int)$c['id']; ?>">
                            <i class="bi bi-calendar-plus"></i> Cita
                        </a>
                        <a class="btn btn-sm btn-outline-primary rounded-3"
                           href="index.php?controller=cliente&action=edit&id=<?php echo (int)$c['id']; ?>">
                            <i class="bi bi-pencil-square"></i> Editar
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$clientes): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">No se encontraron clientes.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/footer.php'; ?>
