<?php
require_once __DIR__ . '/../models/VentaModel.php';
require_once __DIR__ . '/../models/ProductoModel.php';
require_once __DIR__ . '/../models/ClienteModel.php';

class VentaController {
    private $model;
    private $productoModel;
    private $clienteModel;

    public function __construct() {
        $this->model = new VentaModel();
        $this->productoModel = new ProductoModel();
        $this->clienteModel = new ClienteModel();
    }

    private function fechaValida($f) {
        if (!is_string($f) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $f)) return false;
        $p = explode('-', $f);
        return checkdate((int)$p[1], (int)$p[2], (int)$p[0]);
    }

    // Registrar venta (varios productos, cliente opcional)
    public function createVenta() {
        $usuario = Seguridad::usuario();
        $mensajeError = '';
        $cliente_id = 0;
        $filas = []; // para volver a pintar el formulario si hay error

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $cliente_id = isset($_POST['cliente_id']) ? (int)$_POST['cliente_id'] : 0;
            $ids = (isset($_POST['producto_id']) && is_array($_POST['producto_id'])) ? $_POST['producto_id'] : [];
            $cants = (isset($_POST['cantidad']) && is_array($_POST['cantidad'])) ? $_POST['cantidad'] : [];

            $items = []; // producto_id => cantidad (si se repite el producto, se suman)
            $errores = [];
            foreach ($ids as $i => $pid) {
                $cant = isset($cants[$i]) ? trim($cants[$i]) : '';
                if ($pid === '' && $cant === '') continue;
                if (!ctype_digit((string)$pid) || (int)$pid <= 0) { $errores[] = 'Selecciona un producto en cada fila.'; continue; }
                if (!ctype_digit($cant) || (int)$cant <= 0 || (int)$cant > 100000) { $errores[] = 'La cantidad debe ser un entero mayor a 0.'; continue; }
                $pid = (int)$pid;
                $items[$pid] = (isset($items[$pid]) ? $items[$pid] : 0) + (int)$cant;
                $filas[] = ['producto_id' => $pid, 'cantidad' => (int)$cant];
            }
            if (!$items) $errores[] = 'Agrega al menos un producto a la venta.';
            if ($cliente_id > 0 && !$this->clienteModel->getClienteById($cliente_id)) $errores[] = 'El cliente seleccionado no es válido.';

            if (!$errores) {
                try {
                    $r = $this->model->crearVenta($cliente_id, $usuario['id'], $items);
                    if ($r['ok']) {
                        header("Location: index.php?controller=venta&action=ver&id=" . $r['id'] . "&ok=creada");
                        exit;
                    }
                    $mensajeError = $r['error'];
                } catch (PDOException $ex) {
                    $mensajeError = 'No se pudo registrar la venta.';
                }
            } else {
                $mensajeError = implode(' ', array_unique($errores));
            }
        }

        $productos = $this->productoModel->getVendibles();
        $clientes = $this->clienteModel->getClientes('');
        include __DIR__ . '/../views/ventaform.php';
    }

    public function listVentas() {
        $fecha = isset($_GET['fecha']) ? $_GET['fecha'] : '';
        if ($fecha != '' && !$this->fechaValida($fecha)) $fecha = '';
        $ventas = $this->model->getVentas($fecha);
        $totalDia = 0;
        foreach ($ventas as $v) $totalDia += $v['total'];
        include __DIR__ . '/../views/ventalist.php';
    }

    public function verVenta() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $venta = $this->model->getVenta($id);
        if (!$venta) { echo "Venta no encontrada."; return; }
        $detalle = $this->model->getDetalle($id);
        $ok = isset($_GET['ok']) ? $_GET['ok'] : '';
        include __DIR__ . '/../views/ventadetalle.php';
    }
}
?>
