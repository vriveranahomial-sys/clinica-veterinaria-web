<?php
$titulo = 'Reservar cita'; $seccion = 'citas';
include __DIR__ . '/header.php';
?>
<div class="page-head">
    <div>
        <h1><?php echo $esCliente ? 'Reservar cita' : 'Registrar cita'; ?></h1>
        <p><?php echo $cliente && !$esCliente ? 'Cliente: ' . e($cliente['nombre'] . ' ' . $cliente['apellido']) . ' (DNI ' . e($cliente['dni']) . ')' : 'Elige veterinario, fecha y una hora libre'; ?></p>
    </div>
</div>

<?php if (!$cliente): ?>
    <!-- Recepcionista, paso 1: buscar al cliente -->
    <form method="GET" action="index.php" class="d-flex gap-2 mb-3">
        <input type="hidden" name="controller" value="cita">
        <input type="hidden" name="action" value="create">
        <input type="text" name="q" class="form-control" placeholder="Buscar cliente por DNI, nombre o email..." value="<?php echo e($q); ?>" required>
        <button type="submit" class="btn btn-accent"><i class="bi bi-search"></i> Buscar</button>
    </form>
    <?php if ($q != ''): ?>
    <div class="card-soft">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>DNI</th><th>Nombre</th><th>Mascotas</th><th class="text-end"></th></tr></thead>
            <tbody>
            <?php foreach ($clientes as $c): ?>
                <tr>
                    <td><?php echo e($c['dni']); ?></td>
                    <td class="fw-semibold"><?php echo e($c['nombre'] . ' ' . $c['apellido']); ?></td>
                    <td><?php echo (int)$c['mascotas']; ?></td>
                    <td class="text-end"><a class="btn btn-sm btn-accent" href="index.php?controller=cita&action=create&cliente_id=<?php echo (int)$c['id']; ?>">Agendar</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$clientes): ?><tr><td colspan="4" class="text-center text-muted py-4">No se encontraron clientes.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>
<?php elseif (!$mascotas): ?>
    <div class="alert alert-warning rounded-4">
        <?php if ($esCliente): ?>
            Primero debes <a href="index.php?controller=mascota&action=create">registrar una mascota</a>.
        <?php else: ?>
            Este cliente no tiene mascotas. <a href="index.php?controller=mascota&action=create&cliente_id=<?php echo (int)$cliente['id']; ?>">Registrar una mascota</a>.
        <?php endif; ?>
    </div>
<?php else: ?>
    <?php if ($mensajeError != ''): ?><div class="alert alert-danger rounded-4"><?php echo e($mensajeError); ?></div><?php endif; ?>
    <div id="msg" class="alert d-none rounded-4"></div>
    <div class="card-soft"><div class="card-body-pad">
        <form action="index.php?controller=cita&action=create" method="POST" autocomplete="off">
            <?php echo Seguridad::campoToken(); ?>
            <?php if (!$esCliente): ?><input type="hidden" name="cliente_id" value="<?php echo (int)$cliente['id']; ?>"><?php endif; ?>
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="mascota_id" class="form-label">Mascota</label>
                    <select class="form-select" id="mascota_id" name="mascota_id" required>
                        <option value="">Selecciona...</option>
                        <?php foreach ($mascotas as $m): ?>
                            <option value="<?php echo (int)$m['id']; ?>" <?php echo $cita['mascota_id'] == $m['id'] ? 'selected' : ''; ?>>
                                <?php echo e($m['nombre'] . ' (' . $m['especie'] . ')'); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="veterinario_id" class="form-label">Veterinario</label>
                    <select class="form-select" id="veterinario_id" name="veterinario_id" required>
                        <option value="">Selecciona...</option>
                        <?php foreach ($veterinarios as $v): ?>
                            <option value="<?php echo (int)$v['veterinario_id']; ?>" <?php echo $cita['veterinario_id'] == $v['veterinario_id'] ? 'selected' : ''; ?>>
                                <?php echo e($v['veterinario'] . ($v['especialidad'] ? ' — ' . $v['especialidad'] : '')); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="fecha" class="form-label">Fecha</label>
                    <input type="date" class="form-control" id="fecha" name="fecha" min="<?php echo date('Y-m-d'); ?>" required
                           value="<?php echo e($cita['fecha']); ?>">
                </div>
                <div class="col-md-6">
                    <label for="hora" class="form-label">Hora disponible</label>
                    <select class="form-select" id="hora" name="hora" data-sel="<?php echo e($cita['hora']); ?>" required>
                        <option value="">Elige veterinario y fecha...</option>
                    </select>
                </div>
                <div class="col-12">
                    <label for="motivo" class="form-label">Motivo de la consulta</label>
                    <input type="text" class="form-control" id="motivo" name="motivo" maxlength="255" required
                           value="<?php echo e($cita['motivo']); ?>">
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-accent"><i class="bi bi-check-lg"></i> <?php echo $esCliente ? 'Reservar' : 'Registrar'; ?></button>
                <a href="index.php?controller=cita&action=<?php echo $esCliente ? 'mias' : 'list'; ?>" class="btn btn-soft">Cancelar</a>
            </div>
        </form>
    </div></div>
<?php endif; ?>
<?php include __DIR__ . '/footer.php'; ?>
