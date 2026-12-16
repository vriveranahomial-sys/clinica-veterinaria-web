<?php
$titulo = 'Citas'; $seccion = 'citas';
include __DIR__ . '/header.php';
?>
<div class="page-head">
    <div>
        <h1>Agenda de citas</h1>
        <p><?php echo $fecha == date('Y-m-d') ? 'Hoy, ' : ''; ?><?php echo e(date('d/m/Y', strtotime($fecha))); ?></p>
    </div>
    <a class="btn btn-accent" href="index.php?controller=cita&action=create"><i class="bi bi-calendar-plus"></i> Registrar cita</a>
</div>

<?php if ($ok == 'creada'): ?><div class="alert alert-success rounded-4">Cita registrada correctamente.</div><?php endif; ?>
<div id="msg" class="alert d-none rounded-4"></div>

<form method="GET" action="index.php" class="row g-2 mb-3">
    <input type="hidden" name="controller" value="cita">
    <input type="hidden" name="action" value="list">
    <div class="col-md-3"><input type="date" name="fecha" class="form-control" value="<?php echo e($fecha); ?>"></div>
    <div class="col-md-5">
        <select name="veterinario_id" class="form-select">
            <option value="0">Todos los veterinarios</option>
            <?php foreach ($veterinarios as $v): ?>
                <option value="<?php echo (int)$v['veterinario_id']; ?>" <?php echo $vetId == $v['veterinario_id'] ? 'selected' : ''; ?>><?php echo e($v['veterinario']); ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col-md-4 d-flex gap-2">
        <button type="submit" class="btn btn-accent"><i class="bi bi-search"></i> Ver</button>
        <a href="index.php?controller=cita&action=list" class="btn btn-soft">Hoy</a>
    </div>
</form>

<div class="card-soft">
    <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Hora</th><th>Mascota</th><th>Cliente</th><th>Veterinario</th><th>Motivo</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>
        <?php foreach ($citas as $c): ?>
            <tr>
                <td class="fw-semibold"><?php echo e(substr($c['hora'], 0, 5)); ?></td>
                <td><?php echo e($c['mascota']); ?> <small class="text-muted">(<?php echo e($c['especie']); ?>)</small></td>
                <td><?php echo e($c['cliente']); ?><br><small class="text-muted"><?php echo e($c['cliente_telefono']); ?></small></td>
                <td><?php echo e($c['veterinario']); ?></td>
                <td><?php echo e($c['motivo']); ?></td>
                <td><span class="badge-estado est-<?php echo e($c['estado']); ?>"><?php echo e($c['estado']); ?></span></td>
                <td class="text-end">
                    <?php if ($c['estado'] == 'Pendiente'): ?>
                        <button type="button" class="btn btn-sm btn-outline-success rounded-3 btn-cita"
                                data-url="index.php?controller=cita&action=confirmar" data-id="<?php echo (int)$c['cita_id']; ?>"
                                data-confirmar="¿Confirmar esta cita?"><i class="bi bi-check-circle"></i> Confirmar</button>
                    <?php endif; ?>
                    <?php if (in_array($c['estado'], ['Pendiente', 'Confirmada'])): ?>
                        <button type="button" class="btn btn-sm btn-outline-danger rounded-3 btn-cita"
                                data-url="index.php?controller=cita&action=cancelar" data-id="<?php echo (int)$c['cita_id']; ?>"
                                data-confirmar="¿Cancelar esta cita?"><i class="bi bi-x-circle"></i> Cancelar</button>
                    <?php endif; ?>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$citas): ?><tr><td colspan="7" class="text-center text-muted py-4">No hay citas para esta fecha.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/footer.php'; ?>
