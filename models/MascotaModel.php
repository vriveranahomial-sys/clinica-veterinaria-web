<?php
require_once __DIR__ . '/../core/database.php';

class MascotaModel {
    private $conn;

    // Texto de edad calculado en SQL
    private $edadSql = "CASE WHEN m.fecha_nacimiento IS NULL THEN NULL
                             WHEN TIMESTAMPDIFF(YEAR, m.fecha_nacimiento, CURDATE()) >= 1
                                  THEN CONCAT(TIMESTAMPDIFF(YEAR, m.fecha_nacimiento, CURDATE()), ' año(s)')
                             ELSE CONCAT(TIMESTAMPDIFF(MONTH, m.fecha_nacimiento, CURDATE()), ' mes(es)') END";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getByCliente($cliente_id) {
        $query = "SELECT m.id, m.nombre, m.especie, m.raza, m.sexo, m.fecha_nacimiento, m.peso_kg,
                         {$this->edadSql} AS edad
                  FROM mascotas m
                  WHERE m.cliente_id = :cliente_id AND m.activo = 1
                  ORDER BY m.nombre";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':cliente_id', $cliente_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Búsqueda por nombre de mascota, nombre/apellido del dueño o DNI del dueño
    public function buscar($q) {
        $query = "SELECT m.id, m.nombre, m.especie, m.raza, m.sexo, m.peso_kg, {$this->edadSql} AS edad,
                         u.id AS cliente_id, CONCAT(u.nombre, ' ', u.apellido) AS cliente, u.dni AS cliente_dni,
                         u.telefono AS cliente_telefono
                  FROM mascotas m
                  INNER JOIN usuarios u ON u.id = m.cliente_id
                  WHERE m.activo = 1";
        if ($q != '') {
            $query .= " AND (m.nombre LIKE :q1 OR u.dni LIKE :q2 OR CONCAT(u.nombre, ' ', u.apellido) LIKE :q3)";
        }
        $query .= " ORDER BY m.nombre LIMIT 100";
        $stmt = $this->conn->prepare($query);
        if ($q != '') {
            $like = '%' . $q . '%';
            $stmt->bindParam(':q1', $like);
            $stmt->bindParam(':q2', $like);
            $stmt->bindParam(':q3', $like);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function createMascota($cliente_id, $nombre, $especie, $raza, $sexo, $fecha_nacimiento, $peso_kg) {
        $raza = ($raza == '') ? null : $raza;
        $fecha_nacimiento = ($fecha_nacimiento == '') ? null : $fecha_nacimiento;
        $peso_kg = ($peso_kg === '' || $peso_kg === null) ? null : $peso_kg;
        $query = "INSERT INTO mascotas (cliente_id, nombre, especie, raza, sexo, fecha_nacimiento, peso_kg)
                  VALUES (:cliente_id, :nombre, :especie, :raza, :sexo, :fecha_nacimiento, :peso_kg)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':cliente_id', $cliente_id, PDO::PARAM_INT);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':especie', $especie);
        $stmt->bindParam(':raza', $raza);
        $stmt->bindParam(':sexo', $sexo);
        $stmt->bindParam(':fecha_nacimiento', $fecha_nacimiento);
        $stmt->bindParam(':peso_kg', $peso_kg);
        return $stmt->execute();
    }
}
?>
