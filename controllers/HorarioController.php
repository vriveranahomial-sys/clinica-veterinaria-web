<?php
require_once __DIR__ . '/../models/HorarioModel.php';

class HorarioController {
    private $model;
    private $dias = [1 => 'Lunes', 2 => 'Martes', 3 => 'Miércoles', 4 => 'Jueves', 5 => 'Viernes', 6 => 'Sábado', 7 => 'Domingo'];

    public function __construct() {
        $this->model = new HorarioModel();
    }

    private function horaValida($h) {
        return is_string($h) && preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $h);
    }

    // ADMINISTRADOR: pantalla de horarios
    public function adminHorarios() {
        $dias = $this->dias;
        $veterinarios = $this->model->getVeterinarios();
        $vetId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if (!$vetId && $veterinarios) $vetId = (int)$veterinarios[0]['veterinario_id'];
        $horarios = $vetId ? $this->model->getHorarios($vetId) : [];
        $ok = isset($_GET['ok']) ? $_GET['ok'] : '';
        $error = isset($_GET['error']) ? $_GET['error'] : '';
        include __DIR__ . '/../views/horarioadmin.php';
    }

    public function guardarHorario() {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') { echo "Método no permitido."; return; }
        $vetId = isset($_POST['veterinario_id']) ? (int)$_POST['veterinario_id'] : 0;
        $inicio = isset($_POST['hora_inicio']) ? $_POST['hora_inicio'] : '';
        $fin = isset($_POST['hora_fin']) ? $_POST['hora_fin'] : '';
        $diasSel = (isset($_POST['dias']) && is_array($_POST['dias'])) ? $_POST['dias'] : [];
        $base = 'index.php?controller=horario&action=admin&id=' . $vetId;

        $error = '';
        if (!$this->model->veterinarioExiste($vetId)) $error = 'Veterinario no válido.';
        elseif (!$this->horaValida($inicio) || !$this->horaValida($fin)) $error = 'Ingresa horas válidas.';
        elseif ($fin <= $inicio) $error = 'La hora de fin debe ser mayor que la de inicio.';
        elseif (!$diasSel) $error = 'Selecciona al menos un día.';
        if ($error != '') { header("Location: $base&error=" . urlencode($error)); exit; }

        $inicio .= ':00';
        $fin .= ':00';
        $omitidos = [];
        foreach ($diasSel as $d) {
            $d = (int)$d;
            if ($d < 1 || $d > 7) continue;
            if ($this->model->haySolape($vetId, $d, $inicio, $fin)) { $omitidos[] = $this->dias[$d]; continue; }
            try {
                $this->model->createHorario($vetId, $d, $inicio, $fin);
            } catch (PDOException $ex) {
                $omitidos[] = $this->dias[$d];
            }
        }
        if ($omitidos) {
            header("Location: $base&error=" . urlencode('Se omitieron por cruce de horario: ' . implode(', ', $omitidos) . '.'));
        } else {
            header("Location: $base&ok=agregado");
        }
        exit;
    }

    public function eliminarHorario() {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') { echo "Método no permitido."; return; }
        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $vetId = isset($_POST['veterinario_id']) ? (int)$_POST['veterinario_id'] : 0;
        $this->model->deleteHorario($id, $vetId);
        header("Location: index.php?controller=horario&action=admin&id=$vetId&ok=eliminado");
        exit;
    }

    // CLIENTE / RECEPCIONISTA: veterinarios y sus horarios
    public function veterinarios() {
        $dias = $this->dias;
        $veterinarios = $this->model->getVeterinarios();
        $horarios = [];
        foreach ($this->model->getTodosHorarios() as $h) {
            $horarios[$h['veterinario_id']][] = $h;
        }
        $usuario = Seguridad::usuario();
        include __DIR__ . '/../views/veterinariolist.php';
    }
}
?>
