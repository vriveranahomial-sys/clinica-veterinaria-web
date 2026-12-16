<?php
$titulo = 'Horarios'; $seccion = 'horarios';
include __DIR__ . '/header.php';
?>
<div class="page-head">
    <div>
        <h1>Horarios de veterinarios</h1>
        <p>Define los días y horas de atención (las citas son en bloques de 30 min)</p>
    </div>
</div>

<?php if ($ok == 'agregado'): ?><div class="alert alert-success rounded-4">Horario agregado.</div>
<?php elseif ($ok == 'eliminado'): ?><div class="alert alert-success rounded-4">Horario eliminado.</div><?php endif; ?>
<?php if ($error != ''): ?><div class="alert alert-danger rounded-4"><?php echo e($error); ?></div><?php endif; ?>

<?php if (!$veterinarios): ?>
    <div class="alert alert-warning rounded-4">Aún no hay veterinarios activos. Crea uno en Usuarios.</div>
<?php else: ?>
<form method="GET" action="index.php" class="mb-3">
    <input type="hidden" name="controller" value="horario">
    <input type="hidden" name="action" value="admin">
    <label for="id" class="form-label">Veterinario</label>
    <select class="form-select" id="id" name="id" onchange="this.form.submit()">
        <?php foreach ($veterinarios as $v): ?>
            <option value="<?php echo (int)$v['veterinario_id']; ?>" <?php echo $vetId == $v['veterinario_id'] ? 'selected' : ''; ?>>
                <?php echo e($v['veterinario'] . ($v['especialidad'] ? ' — ' . $v['especialidad'] : '')); ?>
            </option>
        <?php endforeach; ?>
    </select>
</form>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card-soft">
            <table class="table table-hover align-middle mb-0">
                <thead><tr><th>Día</th><th>Desde</th><th>Hasta</th><th class="text-end">Acciones</th></tr></thead>
                <tbody>
                <?php foreach ($horarios as $h): ?>
                    <tr>
                        <td class="fw-semibold"><?php echo e($dias[$h['dia_semana']]); ?></td>
                        <td><?php echo e(substr($h['hora_inicio'], 0, 5)); ?></td>
                        <td><?php echo e(substr($h['hora_fin'], 0, 5)); ?></td>
                        <td class="text-end">
                            <form method="POST" action="index.php?controller=horario&action=eliminar" class="d-inline"
                                  onsubmit="return confirm('¿Eliminar este horario?');">
                                <?php echo Seguridad::campoToken(); ?>
                                <input type="hidden" name="id" value="<?php echo (int)$h['id']; ?>">
                                <input type="hidden" name="veterinario_id" value="<?php echo (int)$vetId; ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-3"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if (!$horarios): ?>
                    <tr><td colspan="4" class="text-center text-muted py-4">Sin horarios definidos.</td></tr>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card-soft"><div class="card-body-pad">
            <h5 class="mb-3">Agregar horario</h5>
            <form method="POST" action="index.php?controller=horario&action=guardar">
                <?php echo Seguridad::campoToken(); ?>
                <input type="hidden" name="veterinario_id" value="<?php echo (int)$vetId; ?>">
                <label class="form-label">Días</label>
                <div class="mb-3">
                    <?php foreach ($dias as $n => $nombre): ?>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="checkbox" name="dias[]" id="dia<?php echo $n; ?>" value="<?php echo $n; ?>"
                                   <?php echo $n <= 5 ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="dia<?php echo $n; ?>"><?php echo e(mb_substr($nombre, 0, 3)); ?></label>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label for="hora_inicio" class="form-label">Desde</label>
                        <input type="time" class="form-control" id="hora_inicio" name="hora_inicio" value="09:00" required>
                    </div>
                    <div class="col-6">
                        <label for="hora_fin" class="form-label">Hasta</label>
                        <input type="time" class="form-control" id="hora_fin" name="hora_fin" value="13:00" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-accent mt-3"><i class="bi bi-plus-lg"></i> Agregar</button>
            </form>
        </div></div>
    </div>
</div>
<?php endif; ?>
<?php include __DIR__ . '/footer.php'; ?>
