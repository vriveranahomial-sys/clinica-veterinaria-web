<?php
$titulo = 'Inicio';
$seccion = 'inicio';
include __DIR__ . '/header.php';
$rol = $usuario['rol'];
$resumen = [
    'Administrador' => 'Administra el personal y los horarios de atención.',
    'Recepcionista' => 'Organiza las citas y mantén al día los datos de los clientes.',
    'Veterinario' => 'Consulta tu agenda y el historial médico de tus pacientes.',
    'Cliente' => 'Consulta las citas, el historial y las vacunas de tus mascotas.',
    'Vendedor' => 'Registra ventas y mantén el inventario de la clínica al día.'
];
$accesos = array_values(array_filter($items, fn($item) => $item['seccion'] !== 'inicio'));
$acciones = $rol === 'Vendedor' ? array_reverse($accesos) : $accesos;
?>
<?php if ($error === 'permiso'): ?>
<div class="alert alert-danger">No tienes permisos para acceder a esa sección.</div>
<?php endif; ?>
<section class="hero">
    <div>
        <span class="role-label">Panel de <?= e(mb_strtolower($rol)) ?></span>
        <h1>Hola, <?= e(explode(' ', $usuario['nombre'])[0]) ?></h1>
        <p><?= e($resumen[$rol] ?? '') ?></p>
        <div class="hero-actions">
        <?php foreach (array_slice($acciones, 0, 2) as $i => $item): ?>
            <a class="btn <?= $i ? 'btn-hero' : 'btn-accent' ?>" href="index.php?controller=<?= e($item['controller']) ?>&amp;action=<?= e($item['action']) ?>"><?= e($rol === 'Vendedor' ? ($i ? 'Ver inventario' : 'Nueva venta') : $item['texto']) ?></a>
        <?php endforeach; ?>
        </div>
    </div>
    <img src="css/mascotas.png" alt="">
</section>
<div class="dashboard">
<?php if ($rol === 'Vendedor'): ?>
    <section class="card-soft stock-summary">
        <h2>Stock bajo</h2><p>Productos en o por debajo de su stock mínimo.</p>
        <a class="pill" href="index.php?controller=producto&amp;action=list&amp;alerta=1"><?= (int)$alertasStock ?> por revisar <i class="bi bi-arrow-right"></i></a>
    </section>
<?php endif; ?>
    <div class="quick-links">
    <?php foreach ($accesos as $item): ?>
        <a class="modulo-card" href="index.php?controller=<?= e($item['controller']) ?>&amp;action=<?= e($item['action']) ?>">
            <i class="bi <?= e($item['icono']) ?>"></i><div><h2><?= e($item['texto']) ?></h2><p><?= e($item['desc']) ?></p></div><b aria-hidden="true">›</b>
        </a>
    <?php endforeach; ?>
    </div>
</div>
<?php include __DIR__ . '/footer.php'; ?>