<?php
require_once __DIR__ . '/../core/database.php';

class RolModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Roles que el administrador puede asignar al personal
    public function getRolesPersonal() {
        $query = "SELECT id, rol_nombre FROM roles
                  WHERE rol_nombre IN ('Veterinario','Recepcionista','Vendedor') ORDER BY id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getRolById($id) {
        $query = "SELECT id, rol_nombre FROM roles WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
