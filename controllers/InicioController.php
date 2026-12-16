<?php
class InicioController {

    public function panel() {
        $usuario = Seguridad::usuario();
        $error = isset($_GET['error']) ? $_GET['error'] : '';
        $items = menuItems($usuario['rol']);
        $alertasStock = 0;
        if ($usuario['rol'] == 'Vendedor') {
            require_once __DIR__ . '/../models/ProductoModel.php';
            $pm = new ProductoModel();
            $alertasStock = $pm->contarAlertas();
        }
        include __DIR__ . '/../views/panel.php';
    }
}
?>
