<?php
$titulo = 'Formulario de producto'; $seccion = 'productos';
$editando = $producto['id'] > 0;
include __DIR__ . '/header.php';
?>
<div class="page-head">
    <div>
        <h1><?php echo $editando ? 'Editar producto' : 'Registrar producto'; ?></h1>
        <p>Datos del producto e inventario</p>
    </div>
</div>

<?php if ($mensajeError != ''): ?>
    <div class="alert alert-danger rounded-4"><?php echo e($mensajeError); ?></div>
<?php endif; ?>

<div class="card-soft">
    <div class="card-body-pad">
        <form action="index.php?controller=producto&action=<?php echo $editando ? 'edit' : 'create'; ?>" method="POST" autocomplete="off">
            <?php echo Seguridad::campoToken(); ?>
            <?php if ($editando): ?><input type="hidden" name="id" value="<?php echo (int)$producto['id']; ?>"><?php endif; ?>
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="codigo" class="form-label">Código</label>
                    <input type="text" class="form-control" id="codigo" name="codigo" maxlength="30" required
                           value="<?php echo e($producto['codigo']); ?>">
                </div>
                <div class="col-md-8">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" id="nombre" name="nombre" maxlength="120" required
                           value="<?php echo e($producto['nombre']); ?>">
                </div>
                <div class="col-md-8">
                    <label for="descripcion" class="form-label">Descripción (opcional)</label>
                    <input type="text" class="form-control" id="descripcion" name="descripcion" maxlength="255"
                           value="<?php echo e($producto['descripcion']); ?>">
                </div>
                <div class="col-md-4">
                    <label for="categoria" class="form-label">Categoría</label>
                    <select class="form-select" id="categoria" name="categoria" required>
                        <option value="">Selecciona...</option>
                        <?php foreach ($categorias as $c): ?>
                            <option value="<?php echo e($c); ?>" <?php echo $producto['categoria'] == $c ? 'selected' : ''; ?>><?php echo e($c); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="precio" class="form-label">Precio (S/)</label>
                    <input type="number" step="0.01" min="0" class="form-control" id="precio" name="precio" required
                           value="<?php echo e($producto['precio']); ?>">
                </div>
                <div class="col-md-4">
                    <label for="stock" class="form-label">Stock</label>
                    <input type="number" step="1" min="0" class="form-control" id="stock" name="stock" required
                           value="<?php echo e($producto['stock']); ?>">
                </div>
                <div class="col-md-4">
                    <label for="stock_minimo" class="form-label">Stock mínimo (alerta)</label>
                    <input type="number" step="1" min="0" class="form-control" id="stock_minimo" name="stock_minimo" required
                           value="<?php echo e($producto['stock_minimo']); ?>">
                </div>
                <?php if ($editando): ?>
                <div class="col-12">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="activo" name="activo" value="1"
                               <?php echo $producto['activo'] ? 'checked' : ''; ?>>
                        <label class="form-check-label" for="activo">Producto activo (si lo desactivas, no se podrá vender)</label>
                    </div>
                </div>
                <?php endif; ?>
            </div>
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-accent"><i class="bi bi-check-lg"></i> <?php echo $editando ? 'Actualizar' : 'Guardar'; ?></button>
                <a href="index.php?controller=producto&action=list" class="btn btn-soft">Volver a la lista</a>
            </div>
        </form>
    </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>
