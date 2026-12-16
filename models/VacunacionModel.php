<?php
require_once __DIR__ . '/../core/database.php';

class VacunacionModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getVacunas() {
        $stmt = $this->conn->prepare("SELECT id, nombre, descripcion FROM vacunas ORDER BY nombre");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function vacunaExiste($id) {
        $stmt = $this->conn->prepare("SELECT id FROM vacunas WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return (bool)$stmt->fetch();
    }

    public function getCarnet($mascota_id) {
        $query = "SELECT id, vacuna, fecha_aplicacion, proxima_dosis, lote, veterinario
                  FROM v_carnet_vacunacion WHERE mascota_id = :id ORDER BY fecha_aplicacion DESC, id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $mascota_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createVacunacion($mascota_id, $vacuna_id, $veterinario_id, $fecha_aplicacion, $proxima_dosis, $lote) {
        $proxima_dosis = ($proxima_dosis == '') ? null : $proxima_dosis;
        $lote = ($lote == '') ? null : $lote;
        $query = "INSERT INTO vacunaciones (mascota_id, vacuna_id, veterinario_id, fecha_aplicacion, proxima_dosis, lote)
                  VALUES (:mascota_id, :vacuna_id, :veterinario_id, :fecha_aplicacion, :proxima_dosis, :lote)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':mascota_id', $mascota_id, PDO::PARAM_INT);
        $stmt->bindParam(':vacuna_id', $vacuna_id, PDO::PARAM_INT);
        $stmt->bindParam(':veterinario_id', $veterinario_id, PDO::PARAM_INT);
        $stmt->bindParam(':fecha_aplicacion', $fecha_aplicacion);
        $stmt->bindParam(':proxima_dosis', $proxima_dosis);
        $stmt->bindParam(':lote', $lote);
        return $stmt->execute();
    }
}
?>
