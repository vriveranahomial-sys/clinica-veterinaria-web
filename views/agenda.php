<?php
$titulo = 'Agenda'; $seccion = 'agenda';
include __DIR__ . '/header.php';
$bloques = [['Pendientes de días anteriores', $atrasadas], ['Hoy · ' . date('d/m/Y'), $citasHoy], ['Próximas citas', $proximas]];
?>
<div class="page-head">
    <div>
        <h1>Mi agenda</h1>
        <p>Tus citas del día y las próximas</p>
    </div>
</div>

<?php if ($ok == 'atendida'): ?><div class="alert alert-success rounded-4">Atención registrada correctamente.</div><?php endif; ?>
<?php if ($error == 'noatendible'): ?><div class="alert alert-warning rounded-4">Esa cita no se puede atender (ya fue atendida, está cancelada o es de una fecha futura).</div><?php endif; ?>

<?php foreach ($bloques as $i => $b): ?>
    <?php if ($i == 0 && !$b[1]) continue; ?>
    <h5 class="mt-4 mb-2"><?php echo e($b[0]); ?></h5>
    <div class="card-soft agenda">
        <table class="table table-hover align-middle mb-0">
            <thead><tr><th>Fecha</th><th>Hora</th><th>Mascota</th><th>Cliente</th><th>Motivo</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
            <tbody>
            <?php foreach ($b[1] as $c): ?>
                <tr>
                    <td><?php echo e(date('d/m/Y', strtotime($c['fecha']))); ?></td>
                    <td class="fw-semibold"><?php echo e(substr($c['hora'], 0, 5)); ?></td>
                    <td><?php echo e($c['mascota']); ?> <small class="text-muted">(<?php echo e($c['especie']); ?>)</small></td>
                    <td><?php echo e($c['cliente']); ?><br><small class="text-muted"><?php echo e($c['cliente_telefono']); ?></small></td>
                    <td><?php echo e($c['motivo']); ?></td>
                    <td><span class="badge-estado est-<?php echo e($c['estado']); ?>"><?php echo e($c['estado']); ?></span></td>
                    <td class="text-end">
                        <?php if (in_array($c['estado'], ['Pendiente', 'Confirmada']) && $c['fecha'] <= date('Y-m-d')): ?>
                            <a class="btn btn-sm btn-accent" href="index.php?controller=atencion&action=atender&id=<?php echo (int)$c['cita_id']; ?>">
                                <i class="bi bi-clipboard2-pulse"></i> Atender</a>
                        <?php endif; ?>
                        <a class="btn btn-sm btn-outline-primary rounded-3" href="index.php?controller=atencion&action=historial&mascota_id=<?php echo (int)$c['mascota_id']; ?>">
                            <i class="bi bi-journal-medical"></i> Historial</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$b[1]): ?><tr><td colspan="7" class="text-center text-muted py-4">Sin citas.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
<?php endforeach; ?>
<?php include __DIR__ . '/footer.php'; ?>
