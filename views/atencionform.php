<?php
$titulo = 'Registrar atención'; $seccion = 'agenda';
include __DIR__ . '/header.php';
?>
<div class="page-head">
    <div>
        <h1>Registrar atención</h1>
        <p><?php echo e($cita['mascota']); ?> (<?php echo e($cita['especie']); ?>) · Dueño: <?php echo e($cita['cliente']); ?> ·
           <?php echo e(date('d/m/Y', strtotime($cita['fecha'])) . ' ' . substr($cita['hora'], 0, 5)); ?></p>
    </div>
    <a class="btn btn-soft" target="_blank" href="index.php?controller=atencion&action=historial&mascota_id=<?php echo (int)$cita['mascota_id']; ?>">
        <i class="bi bi-journal-medical"></i> Ver historial</a>
</div>

<div class="alert alert-light border rounded-4"><b>Motivo de la cita:</b> <?php echo e($cita['motivo']); ?></div>
<?php if ($mensajeError != ''): ?><div class="alert alert-danger rounded-4"><?php echo e($mensajeError); ?></div><?php endif; ?>

<div class="card-soft"><div class="card-body-pad">
    <form action="index.php?controller=atencion&action=atender" method="POST">
        <?php echo Seguridad::campoToken(); ?>
        <input type="hidden" name="id" value="<?php echo (int)$cita['cita_id']; ?>">
        <div class="row g-3">
            <div class="col-md-6">
                <label for="sintomas" class="form-label">Síntomas</label>
                <textarea class="form-control" id="sintomas" name="sintomas" rows="3" required><?php echo e($a['sintomas']); ?></textarea>
            </div>
            <div class="col-md-6">
                <label for="diagnostico" class="form-label">Diagnóstico</label>
                <textarea class="form-control" id="diagnostico" name="diagnostico" rows="3" required><?php echo e($a['diagnostico']); ?></textarea>
            </div>
            <div class="col-md-6">
                <label for="tratamiento" class="form-label">Tratamiento</label>
                <textarea class="form-control" id="tratamiento" name="tratamiento" rows="3" required><?php echo e($a['tratamiento']); ?></textarea>
            </div>
            <div class="col-md-6">
                <label for="observaciones" class="form-label">Observaciones (opcional)</label>
                <textarea class="form-control" id="observaciones" name="observaciones" rows="3"><?php echo e($a['observaciones']); ?></textarea>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-accent"><i class="bi bi-check-lg"></i> Guardar atención</button>
            <a href="index.php?controller=atencion&action=agenda" class="btn btn-soft">Cancelar</a>
        </div>
    </form>
</div></div>
<?php include __DIR__ . '/footer.php'; ?>
