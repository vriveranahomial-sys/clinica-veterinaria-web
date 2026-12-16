<?php
$titulo = 'Registrar vacuna'; $seccion = 'buscar';
include __DIR__ . '/header.php';
?>
<div class="page-head">
    <div>
        <h1>Registrar vacuna</h1>
        <p>Mascota: <?php echo e($mascota['nombre']); ?> (<?php echo e($mascota['especie']); ?>) · Dueño: <?php echo e($mascota['cliente']); ?></p>
    </div>
</div>

<?php if ($mensajeError != ''): ?><div class="alert alert-danger rounded-4"><?php echo e($mensajeError); ?></div><?php endif; ?>

<div class="card-soft"><div class="card-body-pad">
    <form action="index.php?controller=atencion&action=vacunar" method="POST" autocomplete="off">
        <?php echo Seguridad::campoToken(); ?>
        <input type="hidden" name="mascota_id" value="<?php echo (int)$mascota['id']; ?>">
        <div class="row g-3">
            <div class="col-md-6">
                <label for="vacuna_id" class="form-label">Vacuna</label>
                <select class="form-select" id="vacuna_id" name="vacuna_id" required>
                    <option value="">Selecciona...</option>
                    <?php foreach ($vacunas as $va): ?>
                        <option value="<?php echo (int)$va['id']; ?>" <?php echo $v['vacuna_id'] == $va['id'] ? 'selected' : ''; ?>><?php echo e($va['nombre']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6">
                <label for="lote" class="form-label">Lote (opcional)</label>
                <input type="text" class="form-control" id="lote" name="lote" maxlength="50" value="<?php echo e($v['lote']); ?>">
            </div>
            <div class="col-md-6">
                <label for="fecha_aplicacion" class="form-label">Fecha de aplicación</label>
                <input type="date" class="form-control" id="fecha_aplicacion" name="fecha_aplicacion" max="<?php echo date('Y-m-d'); ?>" required
                       value="<?php echo e($v['fecha_aplicacion']); ?>">
            </div>
            <div class="col-md-6">
                <label for="proxima_dosis" class="form-label">Próxima dosis (opcional)</label>
                <input type="date" class="form-control" id="proxima_dosis" name="proxima_dosis" value="<?php echo e($v['proxima_dosis']); ?>">
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn btn-accent"><i class="bi bi-check-lg"></i> Guardar</button>
            <a href="index.php?controller=atencion&action=historial&mascota_id=<?php echo (int)$mascota['id']; ?>" class="btn btn-soft">Cancelar</a>
        </div>
    </form>
</div></div>
<?php include __DIR__ . '/footer.php'; ?>
