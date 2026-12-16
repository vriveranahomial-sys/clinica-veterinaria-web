<?php
require_once __DIR__ . '/../models/ProductoModel.php';

class ProductoController {
    private $model;
    private $categorias = ['Alimentos', 'Medicamentos', 'Antiparasitarios', 'Higiene', 'Accesorios', 'Otros'];

    public function __construct() {
        $this->model = new ProductoModel();
    }

    private function datosFormulario() {
        return [
            'codigo'       => strtoupper(trim(isset($_POST['codigo']) ? $_POST['codigo'] : '')),
            'nombre'       => trim(isset($_POST['nombre']) ? $_POST['nombre'] : ''),
            'descripcion'  => trim(isset($_POST['descripcion']) ? $_POST['descripcion'] : ''),
            'categoria'    => isset($_POST['categoria']) ? $_POST['categoria'] : '',
            'precio'       => str_replace(',', '.', trim(isset($_POST['precio']) ? $_POST['precio'] : '')),
            'stock'        => trim(isset($_POST['stock']) ? $_POST['stock'] : ''),
            'stock_minimo' => trim(isset($_POST['stock_minimo']) ? $_POST['stock_minimo'] : ''),
            'activo'       => isset($_POST['activo']) ? 1 : 0
        ];
    }

    private function validar($d) {
        $errores = [];
        if (!preg_match('/^[A-Z0-9\-]{1,30}$/', $d['codigo'])) $errores[] = 'El código es obligatorio (letras, números y guion, máx. 30).';
        if ($d['nombre'] == '' || mb_strlen($d['nombre']) > 120) $errores[] = 'El nombre es obligatorio (máx. 120 caracteres).';
        if (mb_strlen($d['descripcion']) > 255) $errores[] = 'La descripción no puede superar 255 caracteres.';
        if (!in_array($d['categoria'], $this->categorias)) $errores[] = 'Selecciona una categoría válida.';
        if (!is_numeric($d['precio']) || $d['precio'] < 0 || $d['precio'] > 99999999.99) $errores[] = 'El precio debe ser un número mayor o igual a 0.';
        if (!ctype_digit($d['stock']) || (int)$d['stock'] > 1000000) $errores[] = 'El stock debe ser un entero mayor o igual a 0.';
        if (!ctype_digit($d['stock_minimo']) || (int)$d['stock_minimo'] > 1000000) $errores[] = 'El stock mínimo debe ser un entero mayor o igual a 0.';
        return implode(' ', $errores);
    }

    // Consultar / buscar / alerta de stock bajo
    public function listProductos() {
        $q = trim(isset($_GET['q']) ? $_GET['q'] : '');
        $soloAlerta = isset($_GET['alerta']) && $_GET['alerta'] == '1';
        $productos = $this->model->getProductos($q, $soloAlerta);
        $totalAlertas = $this->model->contarAlertas();
        $ok = isset($_GET['ok']) ? $_GET['ok'] : '';
        include __DIR__ . '/../views/productolist.php';
    }

    public function createProducto() {
        $mensajeError = '';
        $producto = ['id' => 0, 'codigo' => '', 'nombre' => '', 'descripcion' => '', 'categoria' => '',
                     'precio' => '', 'stock' => '0', 'stock_minimo' => '5', 'activo' => 1];
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $d = $this->datosFormulario();
            $mensajeError = $this->validar($d);
            if ($mensajeError == '') {
                try {
                    $this->model->createProducto($d['codigo'], $d['nombre'], $d['descripcion'], $d['categoria'],
                                                 $d['precio'], (int)$d['stock'], (int)$d['stock_minimo']);
                    header("Location: index.php?controller=producto&action=list&ok=creado");
                    exit;
                } catch (PDOException $ex) {
                    $mensajeError = ($ex->getCode() == 23000) ? 'Ya existe un producto con ese código.' : 'No se pudo registrar el producto.';
                }
            }
            $producto = array_merge($producto, $d);
        }
        $categorias = $this->categorias;
        include __DIR__ . '/../views/productoform.php';
    }

    public function editProducto() {
        $mensajeError = '';
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            $actual = $this->model->getById($id);
            if (!$actual) { echo "Producto no encontrado."; return; }
            $d = $this->datosFormulario();
            $mensajeError = $this->validar($d);
            if ($mensajeError == '') {
                try {
                    $this->model->updateProducto($id, $d['codigo'], $d['nombre'], $d['descripcion'], $d['categoria'],
                                                 $d['precio'], (int)$d['stock'], (int)$d['stock_minimo'], $d['activo']);
                    header("Location: index.php?controller=producto&action=list&ok=actualizado");
                    exit;
                } catch (PDOException $ex) {
                    $mensajeError = ($ex->getCode() == 23000) ? 'Ya existe un producto con ese código.' : 'No se pudo actualizar el producto.';
                }
            }
            $producto = array_merge($actual, $d);
            $producto['id'] = $id;
        } else {
            $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            $producto = $this->model->getById($id);
            if (!$producto) { echo "Producto no encontrado."; return; }
        }
        $categorias = $this->categorias;
        include __DIR__ . '/../views/productoform.php';
    }

    // AJAX: actualizar solo el stock desde la lista
    public function actualizarStock() {
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $stock = isset($_POST['stock']) ? trim($_POST['stock']) : '';
        if (!ctype_digit($stock) || (int)$stock > 1000000) {
            Seguridad::json(['ok' => false, 'mensaje' => 'El stock debe ser un entero mayor o igual a 0.'], 422);
        }
        if (!$this->model->getById($id)) Seguridad::json(['ok' => false, 'mensaje' => 'Producto no encontrado.'], 404);
        $r = $this->model->setStock($id, (int)$stock);
        Seguridad::json(['ok' => true, 'mensaje' => 'Stock actualizado.', 'stock' => (int)$r['stock'],
                         'alerta' => ((int)$r['stock'] <= (int)$r['stock_minimo'])]);
    }
}
?>
