<?php
require_once __DIR__ . '/../core/database.php';

class ClienteModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Lista clientes; si $q no está vacío busca por DNI, nombre, apellido o email
    public function getClientes($q) {
        $query = "SELECT u.id, u.dni, u.nombre, u.apellido, u.email, u.telefono, u.activo,
                         (SELECT COUNT(*) FROM mascotas m WHERE m.cliente_id = u.id AND m.activo = 1) AS mascotas
                  FROM usuarios u INNER JOIN roles r ON r.id = u.rol_id
                  WHERE r.rol_nombre = 'Cliente'";
        if ($q != '') {
            $query .= " AND (u.dni LIKE :q1 OR u.nombre LIKE :q2 OR u.apellido LIKE :q3
                             OR CONCAT(u.nombre, ' ', u.apellido) LIKE :q4 OR u.email LIKE :q5)";
        }
        $query .= " ORDER BY u.apellido, u.nombre LIMIT 100";
        $stmt = $this->conn->prepare($query);
        if ($q != '') {
            $like = '%' . $q . '%';
            $stmt->bindParam(':q1', $like);
            $stmt->bindParam(':q2', $like);
            $stmt->bindParam(':q3', $like);
            $stmt->bindParam(':q4', $like);
            $stmt->bindParam(':q5', $like);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getClienteById($id) {
        $query = "SELECT u.id, u.dni, u.nombre, u.apellido, u.email, u.telefono, u.direccion, u.activo
                  FROM usuarios u INNER JOIN roles r ON r.id = u.rol_id
                  WHERE u.id = :id AND r.rol_nombre = 'Cliente'";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function createCliente($dni, $nombre, $apellido, $email, $password, $telefono, $direccion) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $telefono = ($telefono == '') ? null : $telefono;
        $direccion = ($direccion == '') ? null : $direccion;
        $query = "INSERT INTO usuarios (dni, nombre, apellido, email, password, telefono, direccion, rol_id)
                  VALUES (:dni, :nombre, :apellido, :email, :password, :telefono, :direccion,
                          (SELECT id FROM roles WHERE rol_nombre = 'Cliente'))";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':dni', $dni);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':apellido', $apellido);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hash);
        $stmt->bindParam(':telefono', $telefono);
        $stmt->bindParam(':direccion', $direccion);
        $stmt->execute();
        return (int)$this->conn->lastInsertId();
    }

    public function updateCliente($id, $dni, $nombre, $apellido, $email, $password, $telefono, $direccion, $activo) {
        $telefono = ($telefono == '') ? null : $telefono;
        $direccion = ($direccion == '') ? null : $direccion;
        $sqlPassword = ($password != '') ? ", password = :password" : "";
        $query = "UPDATE usuarios SET dni = :dni, nombre = :nombre, apellido = :apellido, email = :email,
                  telefono = :telefono, direccion = :direccion, activo = :activo $sqlPassword
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        if ($password != '') {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt->bindParam(':password', $hash);
        }
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':dni', $dni);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':apellido', $apellido);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':telefono', $telefono);
        $stmt->bindParam(':direccion', $direccion);
        $stmt->bindParam(':activo', $activo, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>
