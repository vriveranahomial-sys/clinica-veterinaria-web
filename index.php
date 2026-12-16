<?php
date_default_timezone_set('America/Lima');

require_once __DIR__ . '/core/seguridad.php';
require_once __DIR__ . '/core/menu.php';
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/InicioController.php';
require_once __DIR__ . '/controllers/UsuarioController.php';
require_once __DIR__ . '/controllers/ClienteController.php';
require_once __DIR__ . '/controllers/MascotaController.php';
require_once __DIR__ . '/controllers/HorarioController.php';
require_once __DIR__ . '/controllers/CitaController.php';
require_once __DIR__ . '/controllers/AtencionController.php';
require_once __DIR__ . '/controllers/ProductoController.php';
require_once __DIR__ . '/controllers/VentaController.php';
require_once __DIR__ . '/controllers/HistorialController.php';

Seguridad::iniciarSesion();

$controllerName = isset($_GET['controller']) ? $_GET['controller'] : 'auth';
$action = isset($_GET['action']) ? $_GET['action'] : 'login';

// Roles permitidos según la funcionalidad
$todos = ['Administrador', 'Veterinario', 'Recepcionista', 'Vendedor', 'Cliente'];
$admin = ['Administrador'];
$recep = ['Recepcionista'];

if ($_SERVER['REQUEST_METHOD'] == 'POST' && !Seguridad::validarToken()) {
    if (Seguridad::esAjax()) Seguridad::json(['ok' => false, 'mensaje' => 'Token CSRF inválido. Recarga la página.'], 419);
    http_response_code(419);
    exit('Token CSRF inválido.');
}

switch ($controllerName) {
    case 'auth':
        $controller = new AuthController();
        switch ($action) {
            case 'login':        $controller->login();        break;
            case 'authenticate': $controller->authenticate(); break;
            case 'register':     $controller->register();     break; 
            case 'logout':       $controller->logout();       break;
            default: echo "Acción no válida"; break;
        }
        break;

    case 'inicio':
        Seguridad::exigirRol($todos);
        $controller = new InicioController();
        switch ($action) {
            case 'panel': $controller->panel(); break;
            default: echo "Acción no válida"; break;
        }
        break;

    case 'usuario':
        Seguridad::exigirRol($admin);
        $controller = new UsuarioController();
        switch ($action) {
            case 'list':   $controller->listUsuarios();  break;
            case 'create': $controller->createUsuario(); break;
            case 'edit':   $controller->editUsuario();   break;
            default: echo "Acción no válida"; break;
        }
        break;

    case 'cliente':
        Seguridad::exigirRol($recep);
        $controller = new ClienteController();
        switch ($action) {
            case 'list':   $controller->listClientes();  break;
            case 'create': $controller->createCliente(); break;
            case 'edit':   $controller->editCliente();   break;
            default: echo "Acción no válida"; break;
        }
        break;

    case 'mascota':
        $controller = new MascotaController();
        switch ($action) {
            case 'list':   Seguridad::exigirRol(['Cliente']);                    $controller->listMascotas();    break;
            case 'create': Seguridad::exigirRol(['Cliente', 'Recepcionista']);   $controller->createMascota();   break;
            case 'cliente': Seguridad::exigirRol(['Recepcionista']);             $controller->mascotasCliente(); break;
            case 'buscar': Seguridad::exigirRol(['Veterinario']);                $controller->buscarMascotas();  break;
            default: Seguridad::exigirLogin(); echo "Acción no válida"; break;
        }
        break;

    case 'horario':
        $controller = new HorarioController();
        switch ($action) {
            case 'admin':        Seguridad::exigirRol($admin);                          $controller->adminHorarios();   break;
            case 'guardar':      Seguridad::exigirRol($admin);                          $controller->guardarHorario();  break;
            case 'eliminar':     Seguridad::exigirRol($admin);                          $controller->eliminarHorario(); break;
            case 'veterinarios': Seguridad::exigirRol(['Cliente', 'Recepcionista']);    $controller->veterinarios();    break;
            default: Seguridad::exigirLogin(); echo "Acción no válida"; break;
        }
        break;

    case 'cita':
        $controller = new CitaController();
        switch ($action) {
            case 'mias':      Seguridad::exigirRol(['Cliente']);                      $controller->misCitas();      break;
            case 'list':      Seguridad::exigirRol($recep);                           $controller->listCitas();     break;
            case 'create':    Seguridad::exigirRol(['Cliente', 'Recepcionista']);     $controller->createCita();    break;
            case 'horas':     Seguridad::exigirRol(['Cliente', 'Recepcionista']);     $controller->horasLibres();   break;
            case 'cancelar':  Seguridad::exigirRol(['Cliente', 'Recepcionista']);     $controller->cancelarCita();  break;
            case 'confirmar': Seguridad::exigirRol($recep);                           $controller->confirmarCita(); break;
            default: Seguridad::exigirLogin(); echo "Acción no válida"; break;
        }
        break;

    case 'atencion':
        Seguridad::exigirRol(['Veterinario']);
        $controller = new AtencionController();
        switch ($action) {
            case 'agenda':    $controller->agenda();    break;
            case 'atender':   $controller->atender();   break;
            case 'historial': $controller->historial(); break;
            case 'vacunar':   $controller->vacunar();   break;
            default: echo "Acción no válida"; break;
        }
        break;

    case 'producto':
        Seguridad::exigirRol(['Vendedor']);
        $controller = new ProductoController();
        switch ($action) {
            case 'list':   $controller->listProductos();   break;
            case 'create': $controller->createProducto();  break;
            case 'edit':   $controller->editProducto();    break;
            case 'stock':  $controller->actualizarStock(); break;
            default: echo "Acción no válida"; break;
        }
        break;

    case 'venta':
        Seguridad::exigirRol(['Vendedor']);
        $controller = new VentaController();
        switch ($action) {
            case 'create': $controller->createVenta(); break;
            case 'list':   $controller->listVentas();  break;
            case 'ver':    $controller->verVenta();    break;
            default: echo "Acción no válida"; break;
        }
        break;

    case 'historial':
        Seguridad::exigirRol(['Cliente']);
        $controller = new HistorialController();
        switch ($action) {
            case 'cliente': $controller->listaMascotas(); break;
            case 'ver':     $controller->ver();           break;
            default: echo "Acción no válida"; break;
        }
        break;

    default:
        echo "Controlador no válido";
        break;
}
?>
