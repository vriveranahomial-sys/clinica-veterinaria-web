<?php
require_once __DIR__ . '/../core/database.php';

class HorarioModel {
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

    public function getHorarios($veterinario_id) {
        $query = "SELECT id, dia_semana, hora_inicio, hora_fin FROM horarios_veterinario
                  WHERE veterinario_id = :v ORDER BY dia_semana, hora_inicio";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':v', $veterinario_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Todos los horarios de veterinarios activos, para la pantalla del cliente
    public function getTodosHorarios() {
        $query = "SELECT h.veterinario_id, h.dia_semana, h.hora_inicio, h.hora_fin
                  FROM horarios_veterinario h
                  INNER JOIN v_veterinarios v ON v.veterinario_id = h.veterinario_id
                  ORDER BY h.veterinario_id, h.dia_semana, h.hora_inicio";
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

    public function haySolape($veterinario_id, $dia, $inicio, $fin) {
        $query = "SELECT id FROM horarios_veterinario
                  WHERE veterinario_id = :v AND dia_semana = :d AND hora_inicio < :fin AND hora_fin > :ini";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':v', $veterinario_id, PDO::PARAM_INT);
        $stmt->bindParam(':d', $dia, PDO::PARAM_INT);
        $stmt->bindParam(':fin', $fin);
        $stmt->bindParam(':ini', $inicio);
        $stmt->execute();
        return (bool)$stmt->fetch();
    }

    public function createHorario($veterinario_id, $dia, $inicio, $fin) {
        $query = "INSERT INTO horarios_veterinario (veterinario_id, dia_semana, hora_inicio, hora_fin)
                  VALUES (:v, :d, :ini, :fin)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':v', $veterinario_id, PDO::PARAM_INT);
        $stmt->bindParam(':d', $dia, PDO::PARAM_INT);
        $stmt->bindParam(':ini', $inicio);
        $stmt->bindParam(':fin', $fin);
        return $stmt->execute();
    }

    public function deleteHorario($id, $veterinario_id) {
        $query = "DELETE FROM horarios_veterinario WHERE id = :id AND veterinario_id = :v";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':v', $veterinario_id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>
