<?php
require_once __DIR__ . '/../models/CitaModel.php';
require_once __DIR__ . '/../models/ClienteModel.php';
require_once __DIR__ . '/../models/MascotaModel.php';

class CitaController {
    private $model;
    private $clienteModel;
    private $mascotaModel;

    public function __construct() {
        $this->model = new CitaModel();
        $this->clienteModel = new ClienteModel();
        $this->mascotaModel = new MascotaModel();
    }

    private function fechaValida($f) {
        if (!is_string($f) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $f)) return false;
        $p = explode('-', $f);
        return checkdate((int)$p[1], (int)$p[2], (int)$p[0]);
    }

    public function misCitas() {
        $usuario = Seguridad::usuario();
        $proximas = [];
        $historial = [];
        $ahora = date('Y-m-d H:i:s');
        foreach ($this->model->getCitasCliente($usuario['id']) as $c) {
            $activa = in_array($c['estado'], ['Pendiente', 'Confirmada']);
            if ($activa && ($c['fecha'] . ' ' . $c['hora']) >= $ahora) $proximas[] = $c;
            else $historial[] = $c;
        }
        $historial = array_reverse($historial);
        $ok = isset($_GET['ok']) ? $_GET['ok'] : '';
        include __DIR__ . '/../views/citamias.php';
    }

    public function listCitas() {
        $fecha = isset($_GET['fecha']) ? $_GET['fecha'] : date('Y-m-d');
        if (!$this->fechaValida($fecha)) $fecha = date('Y-m-d');
        $vetId = isset($_GET['veterinario_id']) ? (int)$_GET['veterinario_id'] : 0;
        $veterinarios = $this->model->getVeterinarios();
        $citas = $this->model->getAgenda($fecha, $vetId);
        $ok = isset($_GET['ok']) ? $_GET['ok'] : '';
        include __DIR__ . '/../views/citalist.php';
    }

    public function createCita() {
        $usuario = Seguridad::usuario();
        $esCliente = ($usuario['rol'] == 'Cliente');
        $cliente = null;
        $clientes = [];
        $q = '';

        if ($esCliente) {
            $cliente = $this->clienteModel->getClienteById($usuario['id']);
        } else {
            $cid = isset($_POST['cliente_id']) ? (int)$_POST['cliente_id'] : (isset($_GET['cliente_id']) ? (int)$_GET['cliente_id'] : 0);
            if ($cid) {
                $cliente = $this->clienteModel->getClienteById($cid);
                if (!$cliente) { echo "Cliente no encontrado."; return; }
            } else {
                // Paso 1: buscar al cliente
                $q = trim(isset($_GET['q']) ? $_GET['q'] : '');
                if ($q != '') $clientes = $this->clienteModel->getClientes($q);
            }
        }

        $veterinarios = $this->model->getVeterinarios();
        $mascotas = $cliente ? $this->mascotaModel->getByCliente($cliente['id']) : [];
        $mensajeError = '';
        $cita = ['mascota_id' => '', 'veterinario_id' => isset($_GET['veterinario_id']) ? (int)$_GET['veterinario_id'] : '',
                 'fecha' => '', 'hora' => '', 'motivo' => ''];

        if ($cliente && $_SERVER['REQUEST_METHOD'] == 'POST') {
            $d = [
                'mascota_id'     => isset($_POST['mascota_id']) ? (int)$_POST['mascota_id'] : 0,
                'veterinario_id' => isset($_POST['veterinario_id']) ? (int)$_POST['veterinario_id'] : 0,
                'fecha'          => trim(isset($_POST['fecha']) ? $_POST['fecha'] : ''),
                'hora'           => trim(isset($_POST['hora']) ? $_POST['hora'] : ''),
                'motivo'         => trim(isset($_POST['motivo']) ? $_POST['motivo'] : '')
            ];
            $mensajeError = $this->validar($d, $mascotas);
            if ($mensajeError == '') {
                try {
                    $this->model->createCita($d['mascota_id'], $d['veterinario_id'], $d['fecha'], $d['hora'], $d['motivo'], $usuario['id']);
                    $destino = $esCliente ? 'index.php?controller=cita&action=mias'
                                          : 'index.php?controller=cita&action=list&fecha=' . $d['fecha'];
                    header("Location: " . $destino . "&ok=creada");
                    exit;
                } catch (PDOException $ex) {
                    $mensajeError = ($ex->getCode() == 23000) ? 'Ese horario ya está ocupado. Elige otra hora.' : 'No se pudo registrar la cita.';
                }
            }
            $cita = $d;
        }
        include __DIR__ . '/../views/citaform.php';
    }

    private function validar($d, $mascotas) {
        $errores = [];
        $propia = false;
        foreach ($mascotas as $m) if ($m['id'] == $d['mascota_id']) $propia = true;
        if (!$propia) $errores[] = 'Selecciona una mascota válida.';
        if (!$this->model->veterinarioExiste($d['veterinario_id'])) $errores[] = 'Selecciona un veterinario válido.';
        if (!$this->fechaValida($d['fecha'])) $errores[] = 'La fecha no es válida.';
        elseif ($d['fecha'] < date('Y-m-d')) $errores[] = 'La fecha no puede ser anterior a hoy.';
        elseif (!preg_match('/^\d{2}:\d{2}$/', $d['hora']) ||
                !in_array($d['hora'], $this->model->getHorasLibres($d['veterinario_id'], $d['fecha']))) {
            $errores[] = 'Selecciona una hora disponible.';
        }
        if ($d['motivo'] == '' || mb_strlen($d['motivo']) > 255) $errores[] = 'El motivo es obligatorio (máx. 255 caracteres).';
        return implode(' ', $errores);
    }

    public function horasLibres() {
        $vet = isset($_GET['veterinario_id']) ? (int)$_GET['veterinario_id'] : 0;
        $fecha = isset($_GET['fecha']) ? $_GET['fecha'] : '';
        $horas = [];
        if ($vet > 0 && $this->fechaValida($fecha) && $fecha >= date('Y-m-d')) {
            $horas = $this->model->getHorasLibres($vet, $fecha);
        }
        Seguridad::json(['ok' => true, 'horas' => $horas]);
    }

    public function cancelarCita() {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') Seguridad::json(['ok' => false, 'mensaje' => 'Método no permitido.'], 405);
        $usuario = Seguridad::usuario();
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $c = $this->model->getCita($id);
        if (!$c) Seguridad::json(['ok' => false, 'mensaje' => 'Cita no encontrada.'], 404);
        if ($usuario['rol'] == 'Cliente' && $c['cliente_id'] != $usuario['id']) {
            Seguridad::json(['ok' => false, 'mensaje' => 'No tienes permiso sobre esta cita.'], 403);
        }
        if (!$this->model->cancelar($id)) Seguridad::json(['ok' => false, 'mensaje' => 'La cita ya no se puede cancelar.'], 422);
        Seguridad::json(['ok' => true, 'mensaje' => 'Cita cancelada.']);
    }

    public function confirmarCita() {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') Seguridad::json(['ok' => false, 'mensaje' => 'Método no permitido.'], 405);
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        if (!$this->model->confirmar($id)) Seguridad::json(['ok' => false, 'mensaje' => 'La cita no está pendiente.'], 422);
        Seguridad::json(['ok' => true, 'mensaje' => 'Cita confirmada.']);
    }
}
?>
