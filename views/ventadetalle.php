<?php
$titulo = 'Detalle de venta'; $seccion = 'ventas';
include __DIR__ . '/header.php';
?>
<div class="page-head">
    <div>
        <h1>Venta #<?php echo (int)$venta['id']; ?></h1>
        <p><?php echo e(date('d/m/Y H:i', strtotime($venta['fecha']))); ?> · Cliente: <?php echo e($venta['cliente']); ?> · Vendedor: <?php echo e($venta['vendedor']); ?></p>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-soft" href="index.php?controller=venta&action=list">Ver ventas</a>
        <a class="btn btn-accent" href="index.php?controller=venta&action=create"><i class="bi bi-plus-lg"></i> Nueva venta</a>
    </div>
</div>

<?php if ($ok == 'creada'): ?><div class="alert alert-success rounded-4">Venta registrada y stock descontado correctamente.</div><?php endif; ?>

<div class="card-soft">
    <table class="table align-middle mb-0">
        <thead><tr><th>Código</th><th>Producto</th><th>Cantidad</th><th>P. unitario</th><th>Subtotal</th></tr></thead>
        <tbody>
            <?php foreach ($detalle as $d): ?>
                <tr>
                    <td><?php echo e($d['codigo']); ?></td>
                    <td class="fw-semibold"><?php echo e($d['nombre']); ?></td>
                    <td><?php echo (int)$d['cantidad']; ?></td>
                    <td>S/ <?php echo e(number_format($d['precio_unitario'], 2)); ?></td>
                    <td>S/ <?php echo e(number_format($d['subtotal'], 2)); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot><tr><td colspan="4" class="text-end fw-bold">TOTAL</td><td class="fw-bold">S/ <?php echo e(number_format($venta['total'], 2)); ?></td></tr></tfoot>
    </table>
</div>
<?php include __DIR__ . '/footer.php'; ?>
