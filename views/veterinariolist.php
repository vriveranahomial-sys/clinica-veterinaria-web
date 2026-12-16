<?php
$titulo = 'Veterinarios'; $seccion = 'veterinarios';
include __DIR__ . '/header.php';
?>
<div class="page-head">
    <div>
        <h1>Veterinarios disponibles</h1>
        <p>Especialidad y horarios de atención</p>
    </div>
</div>

<div class="row g-3">
<?php foreach ($veterinarios as $v): $hs = isset($horarios[$v['veterinario_id']]) ? $horarios[$v['veterinario_id']] : []; ?>
    <div class="col-lg-6">
        <div class="card-soft"><div class="card-body-pad">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h5 class="mb-0"><?php echo e($v['veterinario']); ?></h5>
                    <small class="text-muted"><?php echo $v['especialidad'] ? e($v['especialidad']) : 'Medicina general'; ?></small>
                </div>
                <a class="btn btn-sm btn-accent" href="index.php?controller=cita&action=create&veterinario_id=<?php echo (int)$v['veterinario_id']; ?>">
                    <i class="bi bi-calendar-plus"></i> Reservar
                </a>
            </div>
            <table class="table table-sm mt-3 mb-0">
                <?php foreach ($hs as $h): ?>
                    <tr><td><?php echo e($dias[$h['dia_semana']]); ?></td>
                        <td><?php echo e(substr($h['hora_inicio'], 0, 5) . ' – ' . substr($h['hora_fin'], 0, 5)); ?></td></tr>
                <?php endforeach; ?>
                <?php if (!$hs): ?><tr><td class="text-muted">Sin horarios publicados.</td></tr><?php endif; ?>
            </table>
        </div></div>
    </div>
<?php endforeach; ?>
<?php if (!$veterinarios): ?>
    <div class="col-12"><div class="alert alert-warning rounded-4">No hay veterinarios disponibles por ahora.</div></div>
<?php endif; ?>
</div>
<?php include __DIR__ . '/footer.php'; ?>
