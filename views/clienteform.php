<?php
$titulo = 'Formulario de cliente'; $seccion = 'clientes';
$editando = $clienteEditado['id'] > 0;
include __DIR__ . '/header.php';
?>
<div class="page-head">
    <div>
        <h1><?php echo $editando ? 'Editar cliente' : 'Registrar cliente'; ?></h1>
        <p>Datos del cliente y acceso al sistema</p>
    </div>
</div>

<?php if ($mensajeError != ''): ?>
    <div class="alert alert-danger rounded-4"><?php echo e($mensajeError); ?></div>
<?php endif; ?>

<div class="card-soft">
    <div class="card-body-pad">
        <form action="index.php?controller=cliente&action=<?php echo $editando ? 'edit' : 'create'; ?>" method="POST" autocomplete="off">
            <?php echo Seguridad::campoToken(); ?>
            <?php if ($editando): ?>
                <input type="hidden" name="id" value="<?php echo (int)$clienteEditado['id']; ?>">
            <?php endif; ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="dni" class="form-label">DNI</label>
                    <input type="text" class="form-control" id="dni" name="dni" maxlength="8" pattern="\d{8}" required
                           value="<?php echo e($clienteEditado['dni']); ?>">
                </div>
                <div class="col-md-4">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" maxlength="100" required
                           value="<?php echo e($clienteEditado['nombre']); ?>">
                </div>
                <div class="col-md-4">
                    <label for="apellido" class="form-label">Apellido</label>
                    <input type="text" class="form-control" id="apellido" name="apellido" maxlength="100" required
                           value="<?php echo e($clienteEditado['apellido']); ?>">
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Email (será su usuario)</label>
                    <input type="email" class="form-control" id="email" name="email" maxlength="120" required
                           value="<?php echo e($clienteEditado['email']); ?>">
                </div>
                <div class="col-md-6">
                    <label for="password" class="form-label"><?php echo $editando ? 'Nueva contraseña' : 'Contraseña inicial'; ?></label>
                    <input type="password" class="form-control" id="password" name="password" autocomplete="new-password"
                           <?php echo $editando ? '' : 'required'; ?>
                           placeholder="<?php echo $editando ? 'Dejar vacío para no cambiarla' : 'Mínimo 6 caracteres'; ?>">
                </div>
                <div class="col-md-4">
                    <label for="telefono" class="form-label">Teléfono (opcional)</label>
                    <input type="text" class="form-control" id="telefono" name="telefono" maxlength="9" pattern="\d{9}"
                           value="<?php echo e($clienteEditado['telefono']); ?>">
                </div>
                <div class="col-md-8">
                    <label for="direccion" class="form-label">Dirección (opcional)</label>
                    <input type="text" class="form-control" id="direccion" name="direccion" maxlength="200"
                           value="<?php echo e($clienteEditado['direccion']); ?>">
                </div>
                <?php if ($editando): ?>
                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="activo" name="activo" value="1"
                               <?php echo $clienteEditado['activo'] ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="activo">Cuenta activa (si la desactivas, no podrá iniciar sesión)</label>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-accent">
                    <i class="bi bi-check-lg"></i> <?php echo $editando ? 'Actualizar' : 'Guardar'; ?>
                </button>
                <a href="index.php?controller=cliente&action=list" class="btn btn-soft">Volver a la lista</a>
            </div>
        </form>
    </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
