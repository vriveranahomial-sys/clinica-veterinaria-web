<?php
require_once __DIR__ . '/../models/ClienteModel.php';
require_once __DIR__ . '/../models/UsuarioModel.php';

class ClienteController {
    private $model;
    private $usuarioModel;

    public function __construct() {
        $this->model = new ClienteModel();
        $this->usuarioModel = new UsuarioModel();
    }

    private function datosFormulario() {
        return [
            'dni'       => trim(isset($_POST['dni']) ? $_POST['dni'] : ''),
            'nombre'    => trim(isset($_POST['nombre']) ? $_POST['nombre'] : ''),
            'apellido'  => trim(isset($_POST['apellido']) ? $_POST['apellido'] : ''),
            'email'     => trim(isset($_POST['email']) ? $_POST['email'] : ''),
            'telefono'  => trim(isset($_POST['telefono']) ? $_POST['telefono'] : ''),
            'direccion' => trim(isset($_POST['direccion']) ? $_POST['direccion'] : ''),
            'password'  => isset($_POST['password']) ? (string)$_POST['password'] : '',
            'activo'    => isset($_POST['activo']) ? 1 : 0
        ];
    }

    private function validar($id, $d) {
        $errores = [];
        if (!preg_match('/^\d{8}$/', $d['dni'])) $errores[] = 'El DNI debe tener 8 dígitos.';
        elseif ($this->usuarioModel->dniExiste($d['dni'], $id)) $errores[] = 'Ese DNI ya está registrado.';
        if ($d['nombre'] == '' || mb_strlen($d['nombre']) > 100) $errores[] = 'El nombre es obligatorio (máx. 100 caracteres).';
        if ($d['apellido'] == '' || mb_strlen($d['apellido']) > 100) $errores[] = 'El apellido es obligatorio (máx. 100 caracteres).';
        if (!filter_var($d['email'], FILTER_VALIDATE_EMAIL)) $errores[] = 'El email no es válido.';
        elseif ($this->usuarioModel->emailExiste($d['email'], $id)) $errores[] = 'Ese email ya está registrado.';
        if ($d['telefono'] != '' && !preg_match('/^\d{9}$/', $d['telefono'])) $errores[] = 'El teléfono debe tener 9 dígitos.';
        if (mb_strlen($d['direccion']) > 200) $errores[] = 'La dirección no puede superar 200 caracteres.';
        if ($id == 0 && strlen($d['password']) < 6) $errores[] = 'La contraseña inicial debe tener al menos 6 caracteres.';
        if ($id > 0 && $d['password'] != '' && strlen($d['password']) < 6) $errores[] = 'La nueva contraseña debe tener al menos 6 caracteres.';
        return implode(' ', $errores);
    }

    public function listClientes() {
        $q = trim(isset($_GET['q']) ? $_GET['q'] : '');
        $clientes = $this->model->getClientes($q);
        $ok = isset($_GET['ok']) ? $_GET['ok'] : '';
        include __DIR__ . '/../views/clientelist.php';
    }

    public function createCliente() {
        $mensajeError = '';
        $clienteEditado = ['id' => 0, 'dni' => '', 'nombre' => '', 'apellido' => '', 'email' => '',
                           'telefono' => '', 'direccion' => '', 'activo' => 1];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $d = $this->datosFormulario();
            $mensajeError = $this->validar(0, $d);
            if ($mensajeError == '') {
                try {
                    $this->model->createCliente($d['dni'], $d['nombre'], $d['apellido'], $d['email'],
                                                $d['password'], $d['telefono'], $d['direccion']);
                    header("Location: index.php?controller=cliente&action=list&ok=creado");
                    exit;
                } catch (PDOException $ex) {
                    $mensajeError = ($ex->getCode() == 23000) ? 'El DNI o el email ya están registrados.' : 'No se pudo registrar el cliente.';
                }
            }
            $clienteEditado = array_merge($clienteEditado, $d);
        }
        include __DIR__ . '/../views/clienteform.php';
    }

    public function editCliente() {
        $mensajeError = '';

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
            $actual = $this->model->getClienteById($id);
            if (!$actual) { echo "Cliente no encontrado."; return; }

            $d = $this->datosFormulario();
            $mensajeError = $this->validar($id, $d);
            if ($mensajeError == '') {
                try {
                    $this->model->updateCliente($id, $d['dni'], $d['nombre'], $d['apellido'], $d['email'],
                                                $d['password'], $d['telefono'], $d['direccion'], $d['activo']);
                    header("Location: index.php?controller=cliente&action=list&ok=actualizado");
                    exit;
                } catch (PDOException $ex) {
                    $mensajeError = ($ex->getCode() == 23000) ? 'El DNI o el email ya están registrados.' : 'No se pudo actualizar el cliente.';
                }
            }
            $clienteEditado = array_merge($actual, $d);
            $clienteEditado['id'] = $id;
        } else {
            $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
            $clienteEditado = $this->model->getClienteById($id);
            if (!$clienteEditado) { echo "Cliente no encontrado."; return; }
        }
        include __DIR__ . '/../views/clienteform.php';
    }
}
?>
