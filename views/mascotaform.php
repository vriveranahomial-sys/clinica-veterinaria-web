<?php
$titulo = 'Registrar mascota'; $seccion = $propias ? 'mascotas' : 'clientes';
include __DIR__ . '/header.php';
?>
<div class="page-head">
    <div>
        <h1>Registrar mascota</h1>
        <p><?php echo $propias ? 'Completa los datos de tu mascota' : 'Dueño: ' . e($cliente['nombre'] . ' ' . $cliente['apellido']) . ' (DNI ' . e($cliente['dni']) . ')'; ?></p>
    </div>
</div>

<?php if ($mensajeError != ''): ?>
    <div class="alert alert-danger rounded-4"><?php echo e($mensajeError); ?></div>
<?php endif; ?>

<div class="card-soft">
    <div class="card-body-pad">
        <form action="index.php?controller=mascota&action=create" method="POST" autocomplete="off">
            <?php echo Seguridad::campoToken(); ?>
            <?php if (!$propias): ?>
                <input type="hidden" name="cliente_id" value="<?php echo (int)$cliente['id']; ?>">
            <?php endif; ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" maxlength="80" required
                           value="<?php echo e($mascota['nombre']); ?>">
                </div>
                <div class="col-md-4">
                    <label for="especie" class="form-label">Especie</label>
                    <select class="form-select" id="especie" name="especie" required>
                        <option value="">Selecciona...</option>
                        <?php foreach ($especies as $esp): ?>
                            <option value="<?php echo e($esp); ?>" <?php echo $mascota['especie'] == $esp ? 'selected' : ''; ?>><?php echo e($esp); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="raza" class="form-label">Raza (opcional)</label>
                    <input type="text" class="form-control" id="raza" name="raza" maxlength="80"
                           value="<?php echo e($mascota['raza']); ?>">
                </div>
                <div class="col-md-4">
                    <label for="sexo" class="form-label">Sexo</label>
                    <select class="form-select" id="sexo" name="sexo" required>
                        <option value="">Selecciona...</option>
                        <option value="Macho" <?php echo $mascota['sexo'] == 'Macho' ? 'selected' : ''; ?>>Macho</option>
                        <option value="Hembra" <?php echo $mascota['sexo'] == 'Hembra' ? 'selected' : ''; ?>>Hembra</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="fecha_nacimiento" class="form-label">Fecha de nacimiento (opcional)</label>
                    <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento"
                           max="<?php echo date('Y-m-d'); ?>" value="<?php echo e($mascota['fecha_nacimiento']); ?>">
                </div>
                <div class="col-md-4">
                    <label for="peso_kg" class="form-label">Peso en kg (opcional)</label>
                    <input type="number" step="0.01" min="0.01" max="999.99" class="form-control" id="peso_kg" name="peso_kg"
                           value="<?php echo e($mascota['peso_kg']); ?>">
                </div>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-accent"><i class="bi bi-check-lg"></i> Guardar</button>
                <a href="<?php echo e($volver); ?>" class="btn btn-soft">Cancelar</a>
            </div>
        </form>
    </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
