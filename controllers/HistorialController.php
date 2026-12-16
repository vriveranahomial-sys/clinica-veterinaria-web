<?php
require_once __DIR__ . '/../models/MascotaModel.php';
require_once __DIR__ . '/../models/AtencionModel.php';
require_once __DIR__ . '/../models/VacunacionModel.php';

// CLIENTE: historial médico y carnet de SUS mascotas (solo lectura)
class HistorialController {
    private $mascotaModel;
    private $atencionModel;
    private $vacModel;

    public function __construct() {
        $this->mascotaModel = new MascotaModel();
        $this->atencionModel = new AtencionModel();
        $this->vacModel = new VacunacionModel();
    }

    public function listaMascotas() {
        $usuario = Seguridad::usuario();
        $mascotas = $this->mascotaModel->getByCliente($usuario['id']);
        include __DIR__ . '/../views/historialcliente.php';
    }

    public function ver() {
        $usuario = Seguridad::usuario();
        $mascota_id = isset($_GET['mascota_id']) ? (int)$_GET['mascota_id'] : 0;
        $mascota = $this->atencionModel->getMascotaInfo($mascota_id);
        // Si no existe o NO es del cliente logueado, se responde igual (no revela que existe)
        if (!$mascota || (int)$mascota['cliente_id'] !== (int)$usuario['id']) {
            header("Location: index.php?controller=historial&action=cliente&error=mascota");
            exit;
        }
        $atenciones = $this->atencionModel->getHistorial($mascota_id);
        $vacunaciones = $this->vacModel->getCarnet($mascota_id);
        $puedeVacunar = false;
        $seccionActual = 'historial';
        $volver = 'index.php?controller=historial&action=cliente';
        $ok = '';
        include __DIR__ . '/../views/historialmascota.php';
    }
}
?>
