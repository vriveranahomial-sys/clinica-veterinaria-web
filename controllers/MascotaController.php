<?php
require_once __DIR__ . '/../models/MascotaModel.php';
require_once __DIR__ . '/../models/ClienteModel.php';

class MascotaController {
    private $model;
    private $clienteModel;
    private $especies = ['Perro', 'Gato', 'Ave', 'Conejo', 'Otro'];
    private $sexos = ['Macho', 'Hembra'];

    public function __construct() {
        $this->model = new MascotaModel();
        $this->clienteModel = new ClienteModel();
    }

    private function datosFormulario() {
        return [
            'nombre'           => trim(isset($_POST['nombre']) ? $_POST['nombre'] : ''),
            'especie'          => isset($_POST['especie']) ? $_POST['especie'] : '',
            'raza'             => trim(isset($_POST['raza']) ? $_POST['raza'] : ''),
            'sexo'             => isset($_POST['sexo']) ? $_POST['sexo'] : '',
            'fecha_nacimiento' => trim(isset($_POST['fecha_nacimiento']) ? $_POST['fecha_nacimiento'] : ''),
            'peso_kg'          => str_replace(',', '.', trim(isset($_POST['peso_kg']) ? $_POST['peso_kg'] : ''))
        ];
    }

    private function validar($d) {
        $errores = [];
        if ($d['nombre'] == '' || mb_strlen($d['nombre']) > 80) $errores[] = 'El nombre es obligatorio (máx. 80 caracteres).';
        if (!in_array($d['especie'], $this->especies)) $errores[] = 'Selecciona una especie válida.';
        if (!in_array($d['sexo'], $this->sexos)) $errores[] = 'Selecciona el sexo.';
        if (mb_strlen($d['raza']) > 80) $errores[] = 'La raza no puede superar 80 caracteres.';
        if ($d['fecha_nacimiento'] != '') {
            $p = explode('-', $d['fecha_nacimiento']);
            if (count($p) != 3 || !checkdate((int)$p[1], (int)$p[2], (int)$p[0])) $errores[] = 'La fecha de nacimiento no es válida.';
            elseif ($d['fecha_nacimiento'] > date('Y-m-d')) $errores[] = 'La fecha de nacimiento no puede ser futura.';
        }
        if ($d['peso_kg'] != '' && (!is_numeric($d['peso_kg']) || $d['peso_kg'] <= 0 || $d['peso_kg'] > 999.99)) {
            $errores[] = 'El peso debe ser un número mayor a 0 (máx. 999.99 kg).';
        }
        return implode(' ', $errores);
    }

    // CLIENTE: sus propias mascotas
    public function listMascotas() {
        $usuario = Seguridad::usuario();
        $cliente = null;
        $propias = true;
        $mascotas = $this->model->getByCliente($usuario['id']);
        $ok = isset($_GET['ok']) ? $_GET['ok'] : '';
        include __DIR__ . '/../views/mascotalist.php';
    }

    // RECEPCIONISTA: mascotas de un cliente
    public function mascotasCliente() {
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        $cliente = $this->clienteModel->getClienteById($id);
        if (!$cliente) { echo "Cliente no encontrado."; return; }
        $propias = false;
        $mascotas = $this->model->getByCliente($id);
        $ok = isset($_GET['ok']) ? $_GET['ok'] : '';
        include __DIR__ . '/../views/mascotalist.php';
    }

    // CLIENTE (para sí mismo) o RECEPCIONISTA (para el cliente indicado)
    public function createMascota() {
        $usuario = Seguridad::usuario();
        $propias = ($usuario['rol'] == 'Cliente');
        if ($propias) {
            $cliente_id = $usuario['id'];
        } else {
            $cliente_id = isset($_POST['cliente_id']) ? (int)$_POST['cliente_id'] : (isset($_GET['cliente_id']) ? (int)$_GET['cliente_id'] : 0);
        }
        $cliente = $this->clienteModel->getClienteById($cliente_id);
        if (!$cliente) { echo "Cliente no encontrado."; return; }

        $volver = $propias ? 'index.php?controller=mascota&action=list'
                           : 'index.php?controller=mascota&action=cliente&id=' . $cliente_id;
        $mensajeError = '';
        $mascota = ['nombre' => '', 'especie' => '', 'raza' => '', 'sexo' => '', 'fecha_nacimiento' => '', 'peso_kg' => ''];

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $d = $this->datosFormulario();
            $mensajeError = $this->validar($d);
            if ($mensajeError == '') {
                $this->model->createMascota($cliente_id, $d['nombre'], $d['especie'], $d['raza'], $d['sexo'],
                                            $d['fecha_nacimiento'], $d['peso_kg']);
                header("Location: " . $volver . "&ok=creada");
                exit;
            }
            $mascota = $d;
        }
        $especies = $this->especies;
        include __DIR__ . '/../views/mascotaform.php';
    }

    // VETERINARIO: buscar mascotas
    public function buscarMascotas() {
        $q = trim(isset($_GET['q']) ? $_GET['q'] : '');
        $mascotas = $this->model->buscar($q);
        include __DIR__ . '/../views/mascotabuscar.php';
    }
}
?>
