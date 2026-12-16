<?php
$titulo = 'Productos'; $seccion = 'productos';
include __DIR__ . '/header.php';
?>
<div class="page-head">
    <div>
        <h1>Productos</h1>
        <p><?= count($productos) ?> productos en la lista</p>
    </div>
    <a class="btn btn-accent" href="index.php?controller=producto&action=create">
        <i class="bi bi-plus-lg"></i> Registrar producto
    </a>
</div>

<?php if ($ok == 'creado'): ?>
    <div class="alert alert-success rounded-4">Producto registrado correctamente.</div>
<?php elseif ($ok == 'actualizado'): ?>
    <div class="alert alert-success rounded-4">Producto actualizado correctamente.</div>
<?php endif; ?>
<div id="msg" class="alert d-none rounded-4"></div>

<form method="GET" action="index.php" class="d-flex gap-2 mb-3">
    <input type="hidden" name="controller" value="producto">
    <input type="hidden" name="action" value="list">
    <input type="text" name="q" class="form-control" placeholder="Buscar por código, nombre o categoría..."
           value="<?php echo e($q); ?>">
    <div class="form-check form-switch align-self-center text-nowrap mb-0">
        <input class="form-check-input" type="checkbox" id="alerta" name="alerta" value="1" <?php echo $soloAlerta ? 'checked' : ''; ?>>
        <label class="form-check-label" for="alerta">Solo stock bajo · <?= (int)$totalAlertas ?></label>
    </div>
    <button type="submit" class="btn btn-accent"><i class="bi bi-search"></i> Buscar</button>
    <?php if ($q != '' || $soloAlerta): ?><a href="index.php?controller=producto&action=list" class="btn btn-soft">Limpiar</a><?php endif; ?>
</form>

<div class="chips" aria-label="Filtrar por categoría">
    <button type="button" class="pill selected" data-cat="" aria-pressed="true">Todos</button>
    <?php foreach (array_unique(array_column($productos, 'categoria')) as $categoria): ?>
    <button type="button" class="pill" data-cat="<?= e($categoria) ?>" aria-pressed="false"><?= e($categoria) ?></button>
    <?php endforeach; ?>
</div>
<div class="card-soft inventory">
    <table class="table table-hover align-middle mb-0" id="tabla">
        <thead>
            <tr><th>Producto</th><th>Categoría</th><th>Precio</th><th>Stock</th><th>Estado</th><th class="text-end">Ajustar</th></tr>
        </thead>
        <tbody>
            <?php foreach ($productos as $p): ?>
                <tr data-category="<?= e($p['categoria']) ?>">
                    
                    <td class="fw-semibold"><?php echo e($p['nombre']); ?>
                        <small class="sku"><?= e($p['codigo']) ?></small><?php if ($p['descripcion']): ?><br><small class="text-muted"><?php echo e($p['descripcion']); ?></small><?php endif; ?></td>
                    <td><span class="badge-fecha"><?php echo e($p['categoria']); ?></span></td>
                    <td>S/ <?php echo e(number_format($p['precio'], 2)); ?></td>
                    <td>
                        <strong class="stock-count"><?= (int)$p['stock'] ?> u.</strong>
                        <small class="sku">Mín. <?= (int)$p['stock_minimo'] ?></small>
                        <meter class="stock-meter" min="0" max="<?= max(1, (int)$p['stock'], (int)$p['stock_minimo'] * 2) ?>" value="<?= (int)$p['stock'] ?>" aria-label="Nivel de stock"></meter>
                        <span class="stock-ok badge-activo <?= $p['alerta'] || !$p['activo'] ? 'd-none' : '' ?>">Disponible</span>
                        <span class="alerta-stock badge-inactivo mt-1 <?php echo ($p['alerta'] && $p['activo']) ? '' : 'd-none'; ?>">
                            <?php echo $p['stock'] == 0 ? 'Agotado' : 'Stock bajo'; ?></span>
                    </td>
                    
                    <td>
                        <?php if ($p['activo']): ?><span class="badge-activo">Activo</span>
                        <?php else: ?><span class="badge-inactivo">Inactivo</span><?php endif; ?>
                    </td>
                    <td class="text-end"><div class="d-flex align-items-center gap-1">
                            <button type="button" class="step" data-step="-1" aria-label="Reducir stock">−</button>
                            <input aria-label="Stock" type="number" min="0" class="form-control form-control-sm stock-input" style="width:80px"
                                   value="<?php echo (int)$p['stock']; ?>" data-id="<?php echo (int)$p['id']; ?>">
                            <button type="button" class="step" data-step="1" aria-label="Aumentar stock">+</button><button type="button" class="btn btn-sm btn-outline-success btn-stock" title="Guardar stock"><i class="bi bi-check-lg"></i></button>
                        </div>
                        <a class="btn btn-sm btn-outline-primary rounded-3"
                           href="index.php?controller=producto&action=edit&id=<?php echo (int)$p['id']; ?>">
                            <i class="bi bi-pencil-square"></i> Editar
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$productos): ?>
                <tr><td colspan="6" class="text-center text-muted py-4">No se encontraron productos.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/footer.php'; ?>
