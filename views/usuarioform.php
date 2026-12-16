<?php
$titulo = 'Formulario de usuario'; $seccion = 'usuarios';
$editando = $usuarioEditado['id'] > 0;
include __DIR__ . '/header.php';
?>
<div class="page-head">
    <div>
        <h1><?php echo $editando ? 'Editar usuario' : 'Nuevo usuario'; ?></h1>
        <p>Completa los datos del personal</p>
    </div>
</div>

<?php if ($mensajeError != ''): ?>
    <div class="alert alert-danger rounded-4"><?php echo e($mensajeError); ?></div>
<?php endif; ?>

<div class="card-soft">
    <div class="card-body-pad">
        <form action="index.php?controller=usuario&action=<?php echo $editando ? 'edit' : 'create'; ?>" method="POST" autocomplete="off">
            <?php echo Seguridad::campoToken(); ?>
            <?php if ($editando): ?>
                <input type="hidden" name="id" value="<?php echo (int)$usuarioEditado['id']; ?>">
            <?php endif; ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="dni" class="form-label">DNI</label>
                    <input type="text" class="form-control" id="dni" name="dni" maxlength="8" pattern="\d{8}" required
                           value="<?php echo e($usuarioEditado['dni']); ?>">
                </div>
                <div class="col-md-4">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" maxlength="100" required
                           value="<?php echo e($usuarioEditado['nombre']); ?>">
                </div>
                <div class="col-md-4">
                    <label for="apellido" class="form-label">Apellido</label>
                    <input type="text" class="form-control" id="apellido" name="apellido" maxlength="100" required
                           value="<?php echo e($usuarioEditado['apellido']); ?>">
                </div>
                <div class="col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" maxlength="120" required
                           value="<?php echo e($usuarioEditado['email']); ?>">
                </div>
                <div class="col-md-6">
                    <label for="telefono" class="form-label">Teléfono (opcional)</label>
                    <input type="text" class="form-control" id="telefono" name="telefono" maxlength="9" pattern="\d{9}"
                           value="<?php echo e($usuarioEditado['telefono']); ?>">
                </div>
                <div class="col-md-6">
                    <label for="password" class="form-label">Contraseña</label>
                    <input type="password" class="form-control" id="password" name="password" autocomplete="new-password"
                           <?php echo $editando ? '' : 'required'; ?>
                           placeholder="<?php echo $editando ? 'Dejar vacío para no cambiarla' : 'Mínimo 6 caracteres'; ?>">
                </div>
                <div class="col-md-6">
                    <label for="rol_id" class="form-label">Rol</label>
                    <?php if ($esAdminEditado): ?>
                        <input type="text" class="form-control" value="Administrador" disabled>
                    <?php else: ?>
                        <select class="form-select" id="rol_id" name="rol_id" required>
                            <option value="">Selecciona un rol...</option>
                            <?php foreach ($roles as $r): ?>
                                <option value="<?php echo (int)$r['id']; ?>" data-nombre="<?php echo e($r['rol_nombre']); ?>"
                                    <?php echo ($usuarioEditado['rol_id'] == $r['id']) ? 'selected' : ''; ?>>
                                    <?php echo e($r['rol_nombre']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    <?php endif; ?>
                </div>
                <?php if (!$esAdminEditado): ?>
                <div class="col-md-6" id="bloqueEspecialidad" style="display:none">
                    <label for="especialidad_id" class="form-label">Especialidad</label>
                    <select class="form-select" id="especialidad_id" name="especialidad_id">
                        <option value="">Selecciona una especialidad...</option>
                        <?php foreach ($especialidades as $esp): ?>
                            <option value="<?php echo (int)$esp['id']; ?>"
                                <?php echo ($usuarioEditado['especialidad_id'] == $esp['id']) ? 'selected' : ''; ?>>
                                <?php echo e($esp['nombre']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php endif; ?>
                <?php if ($editando && $usuarioEditado['id'] != Seguridad::usuario()['id']): ?>
                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="activo" name="activo" value="1"
                               <?php echo $usuarioEditado['activo'] ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="activo">Cuenta activa (si la desactivas, no podrá iniciar sesión)</label>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-accent">
                    <i class="bi bi-check-lg"></i> <?php echo $editando ? 'Actualizar' : 'Guardar'; ?>
                </button>
                <a href="index.php?controller=usuario&action=list" class="btn btn-soft">Volver a la lista</a>
            </div>
        </form>
    </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
