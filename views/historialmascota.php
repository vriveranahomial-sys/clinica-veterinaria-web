<?php
// Vista compartida (Veterinario ahora, Cliente en el módulo 6).
// Variables: $mascota, $atenciones, $vacunaciones, $puedeVacunar, $seccionActual, $volver, $ok
$titulo = 'Historial médico'; $seccion = isset($seccionActual) ? $seccionActual : 'buscar';
include __DIR__ . '/header.php';
?>
<div class="page-head">
    <div>
        <h1><?php echo e($mascota['nombre']); ?></h1>
        <p><?php echo e($mascota['especie'] . ($mascota['raza'] ? ' · ' . $mascota['raza'] : '') . ' · ' . $mascota['sexo']); ?>
           · Dueño: <?php echo e($mascota['cliente']); ?></p>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-soft" href="<?php echo e($volver); ?>">Volver</a>
        <?php if ($puedeVacunar): ?>
            <a class="btn btn-accent" href="index.php?controller=atencion&action=vacunar&mascota_id=<?php echo (int)$mascota['id']; ?>">
                <i class="bi bi-capsule"></i> Registrar vacuna</a>
        <?php endif; ?>
    </div>
</div>

<?php if ($ok == 'vacuna'): ?><div class="alert alert-success rounded-4">Vacuna registrada correctamente.</div><?php endif; ?>

<h5 class="mt-3 mb-2">Historial médico</h5>
<?php foreach ($atenciones as $a): ?>
    <div class="card-soft timeline mb-3"><div class="card-body-pad">
        <div class="d-flex justify-content-between">
            <b><?php echo e(date('d/m/Y H:i', strtotime($a['fecha_atencion']))); ?></b>
            <span class="text-muted"><?php echo e($a['veterinario']); ?></span>
        </div>
        <p class="mb-1 text-muted">Motivo: <?php echo e($a['motivo']); ?></p>
        <div class="row g-2">
            <div class="col-md-6"><b>Síntomas:</b><br><?php echo nl2br(e($a['sintomas'])); ?></div>
            <div class="col-md-6"><b>Diagnóstico:</b><br><?php echo nl2br(e($a['diagnostico'])); ?></div>
            <div class="col-md-6"><b>Tratamiento:</b><br><?php echo nl2br(e($a['tratamiento'])); ?></div>
            <?php if ($a['observaciones']): ?><div class="col-md-6"><b>Observaciones:</b><br><?php echo nl2br(e($a['observaciones'])); ?></div><?php endif; ?>
        </div>
    </div></div>
<?php endforeach; ?>
<?php if (!$atenciones): ?><div class="card-soft mb-3"><div class="card-body-pad text-muted">Aún no hay atenciones registradas.</div></div><?php endif; ?>

<h5 class="mt-4 mb-2">Carnet de vacunación</h5>
<div class="card-soft">
    <table class="table table-hover align-middle mb-0">
        <thead><tr><th>Vacuna</th><th>Aplicada</th><th>Próxima dosis</th><th>Lote</th><th>Veterinario</th></tr></thead>
        <tbody>
        <?php foreach ($vacunaciones as $v): ?>
            <tr>
                <td class="fw-semibold"><?php echo e($v['vacuna']); ?></td>
                <td><?php echo e(date('d/m/Y', strtotime($v['fecha_aplicacion']))); ?></td>
                <td><?php echo $v['proxima_dosis'] ? e(date('d/m/Y', strtotime($v['proxima_dosis']))) : '<span class="text-muted">—</span>'; ?></td>
                <td><?php echo $v['lote'] ? e($v['lote']) : '<span class="text-muted">—</span>'; ?></td>
                <td><?php echo e($v['veterinario']); ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$vacunaciones): ?><tr><td colspan="5" class="text-center text-muted py-4">Sin vacunas registradas.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/footer.php'; ?>
