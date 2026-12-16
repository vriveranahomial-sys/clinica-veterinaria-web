<?php
// Cabecera común: <head> + menú lateral. Antes de incluirla define $titulo y $seccion.
$u = Seguridad::usuario();
$titulo = isset($titulo) ? $titulo : 'Clínica Veterinaria';
$seccion = isset($seccion) ? $seccion : '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(Seguridad::token()); ?>">
    <title><?php echo e($titulo); ?> · Clínica Vet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="css/estilos.css" rel="stylesheet">
</head>
<body>
<div class="app">
    <aside class="sidebar">
        <div class="brand">
            <img src="css/marca.png" alt="" width="40" height="40">
            <span>Clínica Vet<b>.</b></span>
        </div>
        <nav class="nav flex-column" aria-label="Menú principal">
            <?php foreach (menuItems($u['rol']) as $item): ?>
            <a class="nav-link <?php echo $seccion == $item['seccion'] ? 'active' : ''; ?>"
               href="index.php?controller=<?php echo e($item['controller']); ?>&action=<?php echo e($item['action']); ?>">
                <i class="bi <?php echo e($item['icono']); ?>"></i> <?php echo e($item['texto']); ?>
            </a>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar-foot">
            <span class="initial"><?= e(mb_substr($u['nombre'], 0, 1)) ?></span>
            <div><strong><?= e($u['nombre']) ?></strong><small><?= e($u['rol']) ?></small></div>
            <button id="btnLogout" type="button" class="btn logout" title="Salir" aria-label="Cerrar sesión"><i class="bi bi-box-arrow-right"></i></button>
        </div>
    </aside>
    <main class="content">
