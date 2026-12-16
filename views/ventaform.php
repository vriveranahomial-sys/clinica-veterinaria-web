<?php
$titulo = 'Registrar venta'; $seccion = 'ventas';
include __DIR__ . '/header.php';
?>
<div class="page-head">
    <div>
        <h1>Registrar venta</h1>
        <p>Agrega uno o varios productos. El cliente es opcional.</p>
    </div>
    <a class="btn btn-soft" href="index.php?controller=venta&action=list"><i class="bi bi-receipt"></i> Ver ventas</a>
</div>

<?php if ($mensajeError != ''): ?>
    <div class="alert alert-danger rounded-4"><?php echo e($mensajeError); ?></div>
<?php endif; ?>

<div class="sale-layout">
    <section class="catalog" aria-label="Productos para la venta">
        <?php foreach ($productos as $p): ?>
        <article class="product-card">
            <div class="product-top"><i class="bi bi-box-seam"></i><span class="<?= $p['stock'] ? 'badge-activo' : 'badge-inactivo' ?>"><?= $p['stock'] ? 'Stock ' . (int)$p['stock'] : 'Agotado' ?></span></div>
            <h2><?= e($p['nombre']) ?></h2>
            <div class="product-bottom"><strong>S/ <?= e(number_format($p['precio'], 2)) ?></strong>
            <button type="button" class="catalog-add" data-producto="<?= (int)$p['id'] ?>" aria-label="Agregar <?= e($p['nombre']) ?>" <?= $p['stock'] < 1 ? 'disabled' : '' ?>>+</button></div>
        </article>
        <?php endforeach; ?>
        <?php if (!$productos): ?><p class="empty">Sin productos disponibles.</p><?php endif; ?>
    </section>
    <div class="card-soft cart">
    <div class="card-body-pad">
        <h2>Resumen</h2>
        <form action="index.php?controller=venta&action=create" method="POST" id="formVenta"
              data-filas="<?php echo e(json_encode($filas)); ?>">
            <?php echo Seguridad::campoToken(); ?>
            <div class="row g-3 mb-3">
                <div class="col-12">
                    <label for="cliente_id" class="form-label">Cliente (opcional)</label>
                    <select class="form-select" id="cliente_id" name="cliente_id">
                        <option value="0">Sin cliente (venta al paso)</option>
                        <?php foreach ($clientes as $c): ?>
                            <option value="<?php echo (int)$c['id']; ?>" <?php echo $cliente_id == $c['id'] ? 'selected' : ''; ?>>
                                <?php echo e($c['apellido'] . ', ' . $c['nombre'] . ' (' . $c['dni'] . ')'); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div id="carritoVacio" class="cart-empty"><i class="bi bi-cart3"></i><strong>Tu carrito está vacío</strong><small>Agrega productos para empezar</small></div><table class="table align-middle" id="tablaVenta">
                <thead><tr><th>Producto</th><th style="width:120px">Cantidad</th><th style="width:130px">P. unitario</th><th style="width:130px">Subtotal</th><th style="width:50px"></th></tr></thead>
                <tbody></tbody>
                <tfoot>
                    <tr><td colspan="3" class="text-end fw-bold">TOTAL</td><td class="fw-bold" id="totalVenta">S/ 0.00</td><td></td></tr>
                </tfoot>
            </table>
            <button type="button" class="btn btn-soft" id="btnAgregarFila"><i class="bi bi-plus-lg"></i> Agregar producto</button>

            <template id="plantillaFila">
                <tr>
                    <td>
                        <select class="form-select sel-producto" name="producto_id[]" required>
                            <option value="" data-precio="0" data-stock="0">Selecciona...</option>
                            <?php foreach ($productos as $p): ?>
                                <option value="<?php echo (int)$p['id']; ?>" data-precio="<?php echo e($p['precio']); ?>" data-stock="<?php echo (int)$p['stock']; ?>">
                                    <?php echo e($p['nombre'] . ' (' . $p['codigo'] . ') — stock ' . $p['stock']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                    <td><input type="number" min="1" step="1" class="form-control inp-cantidad" name="cantidad[]" value="1" required></td>
                    <td class="celda-precio">S/ 0.00</td>
                    <td class="celda-subtotal">S/ 0.00</td>
                    <td><button type="button" class="btn btn-sm btn-outline-danger btn-quitar"><i class="bi bi-trash"></i></button></td>
                </tr>
            </template>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-accent"><i class="bi bi-check-lg"></i> Registrar venta</button>
                <a href="index.php?controller=inicio&action=panel" class="btn btn-soft">Cancelar</a>
            </div>
        </form>
    </div>
</div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
