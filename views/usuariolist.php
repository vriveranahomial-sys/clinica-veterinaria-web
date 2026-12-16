<?php
$titulo = 'Usuarios'; $seccion = 'usuarios';
include __DIR__ . '/header.php';
?>
<div class="page-head">
    <div>
        <h1>Usuarios del personal</h1>
        <p>Gestión de cuentas y roles</p>
    </div>
    <a class="btn btn-accent" href="index.php?controller=usuario&action=create">
        <i class="bi bi-plus-lg"></i> Agregar usuario
    </a>
</div>

<?php if ($ok == 'creado'): ?>
    <div class="alert alert-success rounded-4">Usuario registrado correctamente.</div>
<?php elseif ($ok == 'actualizado'): ?>
    <div class="alert alert-success rounded-4">Usuario actualizado correctamente.</div>
<?php endif; ?>
<div id="msg" class="alert d-none rounded-4"></div>

<input type="text" id="filtro" class="form-control mb-3" placeholder="Buscar por nombre, DNI, email o rol...">

<div class="card-soft">
    <table class="table table-hover align-middle mb-0" id="tabla">
        <thead>
            <tr><th>ID</th><th>DNI</th><th>Nombre</th><th>Email</th><th>Rol</th><th>Especialidad</th><th>Estado</th><th class="text-end">Acciones</th></tr>
        </thead>
        <tbody>
            <?php foreach ($usuarios as $u): ?>
                <tr>
                    <td><span class="badge-id">#<?php echo (int)$u['id']; ?></span></td>
                    <td><?php echo e($u['dni']); ?></td>
                    <td class="fw-semibold"><?php echo e($u['nombre'] . ' ' . $u['apellido']); ?></td>
                    <td><?php echo e($u['email']); ?></td>
                    <td><span class="badge-fecha"><?php echo e($u['rol']); ?></span></td>
                    <td><?php echo $u['especialidad'] ? e($u['especialidad']) : '<span class="text-muted">—</span>'; ?></td>
                    <td>
                        <?php if ($u['activo']): ?><span class="badge-activo">Activo</span>
                        <?php else: ?><span class="badge-inactivo">Inactivo</span><?php endif; ?>
                    </td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-primary rounded-3"
                           href="index.php?controller=usuario&action=edit&id=<?php echo (int)$u['id']; ?>">
                            <i class="bi bi-pencil-square"></i> Editar
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/footer.php'; ?>
