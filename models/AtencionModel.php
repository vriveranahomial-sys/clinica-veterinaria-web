<?php
require_once __DIR__ . '/../core/database.php';

class AtencionModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Citas del veterinario: de hoy en adelante + pendientes/confirmadas de días anteriores (sin canceladas)
    public function getCitasVeterinario($veterinario_id, $hoy) {
        $query = "SELECT cita_id, fecha, hora, estado, motivo, mascota_id, mascota, especie, cliente, cliente_telefono
                  FROM v_agenda
                  WHERE veterinario_id = :v AND estado <> 'Cancelada'
                    AND (fecha >= :hoy OR estado IN ('Pendiente','Confirmada'))
                  ORDER BY fecha, hora";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':v', $veterinario_id, PDO::PARAM_INT);
        $stmt->bindParam(':hoy', $hoy);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Una cita, solo si pertenece a ese veterinario
    public function getCitaVeterinario($cita_id, $veterinario_id) {
        $query = "SELECT cita_id, fecha, hora, estado, motivo, mascota_id, mascota, especie, cliente, cliente_telefono
                  FROM v_agenda WHERE cita_id = :id AND veterinario_id = :v";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $cita_id, PDO::PARAM_INT);
        $stmt->bindParam(':v', $veterinario_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Registra la atención y pasa la cita a 'Atendida' en una transacción.
    // Devuelve false si la cita ya no es atendible; lanza PDOException en otros errores.
    public function registrarAtencion($cita_id, $sintomas, $diagnostico, $tratamiento, $observaciones) {
        $observaciones = ($observaciones == '') ? null : $observaciones;
        $this->conn->beginTransaction();
        try {
            $stmt = $this->conn->prepare("UPDATE citas SET estado = 'Atendida' WHERE id = :id AND estado IN ('Pendiente','Confirmada')");
            $stmt->bindParam(':id', $cita_id, PDO::PARAM_INT);
            $stmt->execute();
            if ($stmt->rowCount() == 0) { $this->conn->rollBack(); return false; }

            $query = "INSERT INTO atenciones (cita_id, sintomas, diagnostico, tratamiento, observaciones)
                      VALUES (:cita_id, :sintomas, :diagnostico, :tratamiento, :observaciones)";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':cita_id', $cita_id, PDO::PARAM_INT);
            $stmt->bindParam(':sintomas', $sintomas);
            $stmt->bindParam(':diagnostico', $diagnostico);
            $stmt->bindParam(':tratamiento', $tratamiento);
            $stmt->bindParam(':observaciones', $observaciones);
            $stmt->execute();
            $this->conn->commit();
            return true;
        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) $this->conn->rollBack();
            throw $e;
        }
    }

    // ---- Lectura compartida (Veterinario ahora; Cliente en el módulo 6) ----

    public function getMascotaInfo($mascota_id) {
        $query = "SELECT m.id, m.cliente_id, m.nombre, m.especie, m.raza, m.sexo, m.fecha_nacimiento, m.peso_kg,
                         CONCAT(u.nombre, ' ', u.apellido) AS cliente, u.telefono AS cliente_telefono
                  FROM mascotas m INNER JOIN usuarios u ON u.id = m.cliente_id
                  WHERE m.id = :id AND m.activo = 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $mascota_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getHistorial($mascota_id) {
        $query = "SELECT atencion_id, fecha_atencion, motivo, sintomas, diagnostico, tratamiento, observaciones, veterinario
                  FROM v_historial_medico WHERE mascota_id = :id ORDER BY fecha_atencion DESC, atencion_id DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $mascota_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
