<?php
$titulo = 'Mis citas'; $seccion = 'citas';
include __DIR__ . '/header.php';
$bloques = [['Próximas citas', $proximas, true], ['Historial de citas', $historial, false]];
?>
<div class="page-head">
    <div>
        <h1>Mis citas</h1>
        <p>Reserva, cancela y consulta tus citas</p>
    </div>
    <a class="btn btn-accent" href="index.php?controller=cita&action=create"><i class="bi bi-calendar-plus"></i> Reservar cita</a>
</div>

<?php if ($ok == 'creada'): ?><div class="alert alert-success rounded-4">Cita reservada correctamente.</div><?php endif; ?>
<div id="msg" class="alert d-none rounded-4"></div>

<?php foreach ($bloques as $b): ?>
<h5 class="mt-4 mb-2"><?php echo e($b[0]); ?></h5>
<div class="card-soft">
    <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Fecha</th><th>Hora</th><th>Mascota</th><th>Veterinario</th><th>Motivo</th><th>Estado</th><?php if ($b[2]): ?><th class="text-end">Acciones</th><?php endif; ?></tr></thead>
        <tbody>
        <?php foreach ($b[1] as $c): ?>
            <tr>
                <td><?php echo e(date('d/m/Y', strtotime($c['fecha']))); ?></td>
                <td><?php echo e(substr($c['hora'], 0, 5)); ?></td>
                <td class="fw-semibold"><?php echo e($c['mascota']); ?></td>
                <td><?php echo e($c['veterinario']); ?></td>
                <td><?php echo e($c['motivo']); ?></td>
                <td><span class="badge-estado est-<?php echo e($c['estado']); ?>"><?php echo e($c['estado']); ?></span></td>
                <?php if ($b[2]): ?>
                <td class="text-end">
                    <button type="button" class="btn btn-sm btn-outline-danger rounded-3 btn-cita"
                            data-url="index.php?controller=cita&action=cancelar" data-id="<?php echo (int)$c['cita_id']; ?>"
                            data-confirmar="¿Cancelar esta cita?"><i class="bi bi-x-circle"></i> Cancelar</button>
                </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
        <?php if (!$b[1]): ?><tr><td colspan="7" class="text-center text-muted py-4">Sin citas.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
<?php endforeach; ?>
<?php include __DIR__ . '/footer.php'; ?>
