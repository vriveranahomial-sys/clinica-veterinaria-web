<?php
// Opciones del menú lateral y del panel de inicio, filtradas por rol.
// Cuando termines un módulo, descomenta (o agrega) su línea correspondiente.
function menuItems($rol) {
    $todos = ['Administrador', 'Veterinario', 'Recepcionista', 'Vendedor', 'Cliente'];

    $items = [
        ['texto' => 'Inicio',   'icono' => 'bi-house-door', 'controller' => 'inicio',  'action' => 'panel',
         'seccion' => 'inicio', 'roles' => $todos, 'desc' => ''],

        // ADMINISTRADOR
        ['texto' => 'Usuarios', 'icono' => 'bi-people-fill', 'controller' => 'usuario', 'action' => 'list',
         'seccion' => 'usuarios', 'roles' => ['Administrador'],
         'desc' => 'Registrar personal, modificar datos y asignar roles'],
        ['texto' => 'Horarios', 'icono' => 'bi-clock-fill', 'controller' => 'horario', 'action' => 'admin',
         'seccion' => 'horarios', 'roles' => ['Administrador'],
         'desc' => 'Definir los horarios de atención de los veterinarios'],

        // CLIENTE
        ['texto' => 'Mis mascotas',  'icono' => 'bi-heart-fill',          'controller' => 'mascota',  'action' => 'list',  'seccion' => 'mascotas',  'roles' => ['Cliente'], 'desc' => 'Registra y consulta tus mascotas'],
        ['texto' => 'Mis citas',     'icono' => 'bi-calendar-check-fill', 'controller' => 'cita',     'action' => 'mias',  'seccion' => 'citas',     'roles' => ['Cliente'], 'desc' => 'Reserva, cancela y consulta tus citas'],
        ['texto' => 'Veterinarios',  'icono' => 'bi-person-badge-fill',   'controller' => 'horario','action' => 'veterinarios','seccion' => 'veterinarios','roles' => ['Cliente'], 'desc' => 'Especialidades y horarios'],
        ['texto' => 'Historial y vacunas', 'icono' => 'bi-journal-medical', 'controller' => 'historial','action' => 'cliente','seccion' => 'historial','roles' => ['Cliente'], 'desc' => 'Historial médico y carnet de vacunación'],

        // VETERINARIO
        ['texto' => 'Agenda',        'icono' => 'bi-calendar-week-fill',  'controller' => 'atencion', 'action' => 'agenda', 'seccion' => 'agenda', 'roles' => ['Veterinario'], 'desc' => 'Tus citas del día y próximas'],
        ['texto' => 'Mascotas',      'icono' => 'bi-search-heart-fill',   'controller' => 'mascota',  'action' => 'buscar','seccion' => 'buscar',   'roles' => ['Veterinario'], 'desc' => 'Buscar mascotas y ver su historial'],

        // RECEPCIONISTA
        ['texto' => 'Clientes',      'icono' => 'bi-person-lines-fill',   'controller' => 'cliente',  'action' => 'list',  'seccion' => 'clientes', 'roles' => ['Recepcionista'], 'desc' => 'Registrar y buscar clientes'],
        ['texto' => 'Citas',         'icono' => 'bi-calendar-plus-fill',  'controller' => 'cita',     'action' => 'list',  'seccion' => 'citas',    'roles' => ['Recepcionista'], 'desc' => 'Registrar, confirmar y cancelar citas'],

        // VENDEDOR
        ['texto' => 'Productos',     'icono' => 'bi-box-seam',       'controller' => 'producto', 'action' => 'list',  'seccion' => 'productos','roles' => ['Vendedor'], 'desc' => 'Registrar productos y actualizar stock'],
        ['texto' => 'Ventas',        'icono' => 'bi-cart3',           'controller' => 'venta',    'action' => 'create','seccion' => 'ventas',   'roles' => ['Vendedor'], 'desc' => 'Registrar ventas'],
    ];

    $resultado = [];
    foreach ($items as $item) {
        if (in_array($rol, $item['roles'])) $resultado[] = $item;
    }
    return $resultado;
}
?>
