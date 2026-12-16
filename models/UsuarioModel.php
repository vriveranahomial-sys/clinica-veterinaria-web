<?php
require_once __DIR__ . '/../core/database.php';

class UsuarioModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getPersonal() {
        $query = "SELECT u.id, u.dni, u.nombre, u.apellido, u.email, u.telefono, u.activo,
                         u.rol_id, r.rol_nombre AS rol, e.nombre AS especialidad
                  FROM usuarios u
                  INNER JOIN roles r ON r.id = u.rol_id
                  LEFT JOIN especialidades e ON e.id = u.especialidad_id
                  WHERE r.rol_nombre <> 'Cliente'
                  ORDER BY u.id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUsuarioById($id) {
        $query = "SELECT u.id, u.dni, u.nombre, u.apellido, u.email, u.telefono, u.direccion,
                         u.rol_id, u.especialidad_id, u.activo, r.rol_nombre AS rol
                  FROM usuarios u INNER JOIN roles r ON r.id = u.rol_id
                  WHERE u.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getUsuarioPorEmail($email) {
        $query = "SELECT u.id, u.nombre, u.apellido, u.email, u.password, u.activo, r.rol_nombre AS rol
                  FROM usuarios u INNER JOIN roles r ON r.id = u.rol_id
                  WHERE u.email = :email";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function emailExiste($email, $idExcluido) {
        $query = "SELECT id FROM usuarios WHERE email = :email AND id <> :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':id', $idExcluido, PDO::PARAM_INT);
        $stmt->execute();
        return (bool)$stmt->fetch();
    }

    public function dniExiste($dni, $idExcluido) {
        $query = "SELECT id FROM usuarios WHERE dni = :dni AND id <> :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':dni', $dni);
        $stmt->bindParam(':id', $idExcluido, PDO::PARAM_INT);
        $stmt->execute();
        return (bool)$stmt->fetch();
    }

    public function createUsuario($dni, $nombre, $apellido, $email, $password, $telefono, $rol_id, $especialidad_id) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $telefono = ($telefono == '') ? null : $telefono;
        $especialidad_id = $especialidad_id ? (int)$especialidad_id : null;
        $query = "INSERT INTO usuarios (dni, nombre, apellido, email, password, telefono, rol_id, especialidad_id)
                  VALUES (:dni, :nombre, :apellido, :email, :password, :telefono, :rol_id, :especialidad_id)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':dni', $dni);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':apellido', $apellido);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hash);
        $stmt->bindParam(':telefono', $telefono);
        $stmt->bindParam(':rol_id', $rol_id, PDO::PARAM_INT);
        $stmt->bindParam(':especialidad_id', $especialidad_id, $especialidad_id === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        return $stmt->execute();
    }

     public function updateUsuario($id, $dni, $nombre, $apellido, $email, $password, $telefono, $rol_id, $especialidad_id, $activo) {
        $telefono = ($telefono == '') ? null : $telefono;
        $especialidad_id = $especialidad_id ? (int)$especialidad_id : null;
        $sqlPassword = ($password != '') ? ", password = :password" : "";
        $query = "UPDATE usuarios SET dni = :dni, nombre = :nombre, apellido = :apellido, email = :email,
                  telefono = :telefono, rol_id = :rol_id, especialidad_id = :especialidad_id, activo = :activo
                  $sqlPassword WHERE id = :id";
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
        $stmt->bindParam(':rol_id', $rol_id, PDO::PARAM_INT);
        $stmt->bindParam(':especialidad_id', $especialidad_id, $especialidad_id === null ? PDO::PARAM_NULL : PDO::PARAM_INT);
        $stmt->bindParam(':activo', $activo, PDO::PARAM_INT);
        return $stmt->execute();
    }
        public function registrarCliente($dni, $nombreCompleto, $email, $telefono, $direccion, $password) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $telefono  = ($telefono === '') ? null : $telefono;
        $direccion = ($direccion === '') ? null : $direccion;
        $rol_id = 5; // Rol Cliente

        // Separar primer nombre y apellidos automáticamente
        $partes = preg_split('/\s+/', trim($nombreCompleto), 2);
        $nombre   = $partes[0];
        $apellido = $partes[1] ?? '';

        $query = "INSERT INTO usuarios (rol_id, dni, nombre, apellido, email, password, telefono, direccion, activo)
                  VALUES (:rol_id, :dni, :nombre, :apellido, :email, :password, :telefono, :direccion, 1)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':rol_id', $rol_id, PDO::PARAM_INT);
        $stmt->bindParam(':dni', $dni);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':apellido', $apellido);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hash);
        $stmt->bindParam(':telefono', $telefono);
        $stmt->bindParam(':direccion', $direccion);

        if ($stmt->execute()) {
            return (int)$this->conn->lastInsertId();
        }
        return false;
    }

}
?>
