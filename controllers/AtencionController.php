<?php
require_once __DIR__ . '/../models/AtencionModel.php';
require_once __DIR__ . '/../models/VacunacionModel.php';

class AtencionController {
    private $model;
    private $vacModel;

    public function __construct() {
        $this->model = new AtencionModel();
        $this->vacModel = new VacunacionModel();
    }

    private function fechaValida($f) {
        if (!is_string($f) || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $f)) return false;
        $p = explode('-', $f);
        return checkdate((int)$p[1], (int)$p[2], (int)$p[0]);
    }

    public function agenda() {
        $usuario = Seguridad::usuario();
        $hoy = date('Y-m-d');
        $atrasadas = [];
        $citasHoy = [];
        $proximas = [];
        foreach ($this->model->getCitasVeterinario($usuario['id'], $hoy) as $c) {
            if ($c['fecha'] < $hoy) $atrasadas[] = $c;
            elseif ($c['fecha'] == $hoy) $citasHoy[] = $c;
            else $proximas[] = $c;
        }
        $ok = isset($_GET['ok']) ? $_GET['ok'] : '';
        $error = isset($_GET['error']) ? $_GET['error'] : '';
        include __DIR__ . '/../views/agenda.php';
    }

    public function atender() {
        $usuario = Seguridad::usuario();
        $id = isset($_POST['id']) ? (int)$_POST['id'] : (isset($_GET['id']) ? (int)$_GET['id'] : 0);
        $cita = $this->model->getCitaVeterinario($id, $usuario['id']);
        if (!$cita) { echo "Cita no encontrada."; return; }
        if (!in_array($cita['estado'], ['Pendiente', 'Confirmada']) || $cita['fecha'] > date('Y-m-d')) {
            header("Location: index.php?controller=atencion&action=agenda&error=noatendible");
            exit;
        }

        $mensajeError = '';
        $a = ['sintomas' => '', 'diagnostico' => '', 'tratamiento' => '', 'observaciones' => ''];
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            foreach ($a as $k => $v) $a[$k] = trim(isset($_POST[$k]) ? $_POST[$k] : '');
            if ($a['sintomas'] == '' || $a['diagnostico'] == '' || $a['tratamiento'] == '') {
                $mensajeError = 'Síntomas, diagnóstico y tratamiento son obligatorios.';
            } elseif (mb_strlen($a['sintomas']) > 5000 || mb_strlen($a['diagnostico']) > 5000
                      || mb_strlen($a['tratamiento']) > 5000 || mb_strlen($a['observaciones']) > 5000) {
                $mensajeError = 'Los textos no pueden superar 5000 caracteres.';
            } else {
                try {
                    if ($this->model->registrarAtencion($id, $a['sintomas'], $a['diagnostico'], $a['tratamiento'], $a['observaciones'])) {
                        header("Location: index.php?controller=atencion&action=agenda&ok=atendida");
                        exit;
                    }
                    header("Location: index.php?controller=atencion&action=agenda&error=noatendible");
                    exit;
                } catch (PDOException $ex) {
                    $mensajeError = ($ex->getCode() == 23000) ? 'Esta cita ya tiene una atención registrada.' : 'No se pudo registrar la atención.';
                }
            }
        }
        include __DIR__ . '/../views/atencionform.php';
    }

    public function historial() {
        $mascota_id = isset($_GET['mascota_id']) ? (int)$_GET['mascota_id'] : 0;
        $mascota = $this->model->getMascotaInfo($mascota_id);
        if (!$mascota) { echo "Mascota no encontrada."; return; }
        $atenciones = $this->model->getHistorial($mascota_id);
        $vacunaciones = $this->vacModel->getCarnet($mascota_id);
        $puedeVacunar = true;
        $seccionActual = 'buscar';
        $volver = 'index.php?controller=mascota&action=buscar';
        $ok = isset($_GET['ok']) ? $_GET['ok'] : '';
        include __DIR__ . '/../views/historialmascota.php';
    }

    public function vacunar() {
        $usuario = Seguridad::usuario();
        $mascota_id = isset($_POST['mascota_id']) ? (int)$_POST['mascota_id'] : (isset($_GET['mascota_id']) ? (int)$_GET['mascota_id'] : 0);
        $mascota = $this->model->getMascotaInfo($mascota_id);
        if (!$mascota) { echo "Mascota no encontrada."; return; }

        $vacunas = $this->vacModel->getVacunas();
        $mensajeError = '';
        $v = ['vacuna_id' => '', 'fecha_aplicacion' => date('Y-m-d'), 'proxima_dosis' => '', 'lote' => ''];
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $v = [
                'vacuna_id'        => isset($_POST['vacuna_id']) ? (int)$_POST['vacuna_id'] : 0,
                'fecha_aplicacion' => trim(isset($_POST['fecha_aplicacion']) ? $_POST['fecha_aplicacion'] : ''),
                'proxima_dosis'    => trim(isset($_POST['proxima_dosis']) ? $_POST['proxima_dosis'] : ''),
                'lote'             => trim(isset($_POST['lote']) ? $_POST['lote'] : '')
            ];
            $errores = [];
            if (!$this->vacModel->vacunaExiste($v['vacuna_id'])) $errores[] = 'Selecciona una vacuna.';
            if (!$this->fechaValida($v['fecha_aplicacion'])) $errores[] = 'La fecha de aplicación no es válida.';
            elseif ($v['fecha_aplicacion'] > date('Y-m-d')) $errores[] = 'La fecha de aplicación no puede ser futura.';
            if ($v['proxima_dosis'] != '') {
                if (!$this->fechaValida($v['proxima_dosis'])) $errores[] = 'La fecha de próxima dosis no es válida.';
                elseif ($this->fechaValida($v['fecha_aplicacion']) && $v['proxima_dosis'] <= $v['fecha_aplicacion']) $errores[] = 'La próxima dosis debe ser posterior a la aplicación.';
            }
            if (mb_strlen($v['lote']) > 50) $errores[] = 'El lote no puede superar 50 caracteres.';
            $mensajeError = implode(' ', $errores);
            if ($mensajeError == '') {
                $this->vacModel->createVacunacion($mascota_id, $v['vacuna_id'], $usuario['id'], $v['fecha_aplicacion'], $v['proxima_dosis'], $v['lote']);
                header("Location: index.php?controller=atencion&action=historial&mascota_id=$mascota_id&ok=vacuna");
                exit;
            }
        }
        include __DIR__ . '/../views/vacunaform.php';
    }
}
?>
