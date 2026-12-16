<?php
$titulo = 'Ventas'; $seccion = 'ventas';
include __DIR__ . '/header.php';
?>
<div class="page-head">
    <div>
        <h1>Ventas</h1>
        <p>Historial de ventas registradas</p>
    </div>
    <a class="btn btn-accent" href="index.php?controller=venta&action=create"><i class="bi bi-plus-lg"></i> Nueva venta</a>
</div>

<form method="GET" action="index.php" class="d-flex gap-2 mb-3">
    <input type="hidden" name="controller" value="venta">
    <input type="hidden" name="action" value="list">
    <input type="date" name="fecha" class="form-control" style="max-width:220px" value="<?php echo e($fecha); ?>">
    <button type="submit" class="btn btn-accent"><i class="bi bi-search"></i> Filtrar</button>
    <?php if ($fecha != ''): ?><a href="index.php?controller=venta&action=list" class="btn btn-soft">Ver todas</a><?php endif; ?>
</form>

<div class="card-soft">
    <table class="table table-hover align-middle mb-0">
        <thead><tr><th>N°</th><th>Fecha</th><th>Cliente</th><th>Vendedor</th><th>Unidades</th><th>Total</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>
            <?php foreach ($ventas as $v): ?>
                <tr>
                    <td><span class="badge-id">#<?php echo (int)$v['id']; ?></span></td>
                    <td><?php echo e(date('d/m/Y H:i', strtotime($v['fecha']))); ?></td>
                    <td><?php echo e($v['cliente']); ?></td>
                    <td><?php echo e($v['vendedor']); ?></td>
                    <td><?php echo (int)$v['unidades']; ?></td>
                    <td class="fw-semibold">S/ <?php echo e(number_format($v['total'], 2)); ?></td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-primary rounded-3" href="index.php?controller=venta&action=ver&id=<?php echo (int)$v['id']; ?>">
                            <i class="bi bi-eye"></i> Detalle</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$ventas): ?>
                <tr><td colspan="7" class="text-center text-muted py-4">No hay ventas registradas.</td></tr>
            <?php endif; ?>
        </tbody>
        <?php if ($ventas): ?>
        <tfoot><tr><td colspan="5" class="text-end fw-bold">Total mostrado</td><td class="fw-bold">S/ <?php echo e(number_format($totalDia, 2)); ?></td><td></td></tr></tfoot>
        <?php endif; ?>
    </table>
</div>
<?php include __DIR__ . '/footer.php'; ?>
