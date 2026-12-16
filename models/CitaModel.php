<?php
require_once __DIR__ . '/../core/database.php';

class CitaModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getVeterinarios() {
        $query = "SELECT veterinario_id, veterinario, especialidad FROM v_veterinarios ORDER BY veterinario";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function veterinarioExiste($id) {
        $query = "SELECT veterinario_id FROM v_veterinarios WHERE veterinario_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return (bool)$stmt->fetch();
    }

    // Horas libres ('HH:MM') de un veterinario en una fecha: bloques de 30 min del horario menos citas activas
    public function getHorasLibres($veterinario_id, $fecha) {
        $dia = (int)date('N', strtotime($fecha));
        $query = "SELECT hora_inicio, hora_fin FROM horarios_veterinario
                  WHERE veterinario_id = :v AND dia_semana = :d ORDER BY hora_inicio";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':v', $veterinario_id, PDO::PARAM_INT);
        $stmt->bindParam(':d', $dia, PDO::PARAM_INT);
        $stmt->execute();
        $bloques = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $query = "SELECT hora FROM citas
                  WHERE veterinario_id = :v AND fecha = :f AND estado IN ('Pendiente','Confirmada','Atendida')";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':v', $veterinario_id, PDO::PARAM_INT);
        $stmt->bindParam(':f', $fecha);
        $stmt->execute();
        $ocupadas = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $o) $ocupadas[substr($o['hora'], 0, 5)] = true;

        $libres = [];
        $ahora = time();
        foreach ($bloques as $b) {
            $ini = strtotime($fecha . ' ' . $b['hora_inicio']);
            $fin = strtotime($fecha . ' ' . $b['hora_fin']);
            for ($t = $ini; $t + 1800 <= $fin; $t += 1800) {
                $h = date('H:i', $t);
                if ($t <= $ahora) continue;          // ya pasó (solo afecta al día de hoy)
                if (isset($ocupadas[$h])) continue;
                $libres[$h] = $h;
            }
        }
        return array_values($libres);
    }

    // Lanza PDOException (código 23000) si el horario ya está ocupado
    public function createCita($mascota_id, $veterinario_id, $fecha, $hora, $motivo, $creada_por) {
        $hora = $hora . ':00';
        $query = "INSERT INTO citas (mascota_id, veterinario_id, fecha, hora, motivo, creada_por)
                  VALUES (:mascota_id, :veterinario_id, :fecha, :hora, :motivo, :creada_por)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':mascota_id', $mascota_id, PDO::PARAM_INT);
        $stmt->bindParam(':veterinario_id', $veterinario_id, PDO::PARAM_INT);
        $stmt->bindParam(':fecha', $fecha);
        $stmt->bindParam(':hora', $hora);
        $stmt->bindParam(':motivo', $motivo);
        $stmt->bindParam(':creada_por', $creada_por, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function getCita($id) {
        $query = "SELECT * FROM v_agenda WHERE cita_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getCitasCliente($cliente_id) {
        $query = "SELECT cita_id, fecha, hora, estado, motivo, mascota, veterinario
                  FROM v_agenda WHERE cliente_id = :c ORDER BY fecha, hora";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':c', $cliente_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Agenda de una fecha; $veterinario_id = 0 para todos
    public function getAgenda($fecha, $veterinario_id) {
        $query = "SELECT cita_id, fecha, hora, estado, motivo, mascota, especie, cliente, cliente_telefono, veterinario
                  FROM v_agenda WHERE fecha = :f";
        if ($veterinario_id > 0) $query .= " AND veterinario_id = :v";
        $query .= " ORDER BY hora, veterinario";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':f', $fecha);
        if ($veterinario_id > 0) $stmt->bindParam(':v', $veterinario_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function cancelar($id) {
        $query = "UPDATE citas SET estado = 'Cancelada' WHERE id = :id AND estado IN ('Pendiente','Confirmada')";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    public function confirmar($id) {
        $query = "UPDATE citas SET estado = 'Confirmada' WHERE id = :id AND estado = 'Pendiente'";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }
}
?>
