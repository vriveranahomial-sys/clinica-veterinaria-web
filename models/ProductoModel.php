<?php
require_once __DIR__ . '/../core/database.php';

class ProductoModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Lista productos. $q busca por código, nombre o categoría. $soloAlerta = solo stock <= stock_minimo
    public function getProductos($q, $soloAlerta) {
        $query = "SELECT id, codigo, nombre, descripcion, categoria, precio, stock, stock_minimo, activo,
                         (stock <= stock_minimo) AS alerta
                  FROM productos WHERE 1 = 1";
        if ($q != '') {
            $query .= " AND (codigo LIKE :q1 OR nombre LIKE :q2 OR categoria LIKE :q3)";
        }
        if ($soloAlerta) {
            $query .= " AND activo = 1 AND stock <= stock_minimo";
        }
        $query .= " ORDER BY nombre LIMIT 200";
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

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT id, codigo, nombre, descripcion, categoria, precio, stock, stock_minimo, activo
                                      FROM productos WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Productos que se pueden vender (activos y con stock)
    public function getVendibles() {
        $stmt = $this->conn->prepare("SELECT id, codigo, nombre, precio, stock FROM productos
                                      WHERE activo = 1 AND stock > 0 ORDER BY nombre");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function contarAlertas() {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM productos WHERE activo = 1 AND stock <= stock_minimo");
        $stmt->execute();
        return (int)$stmt->fetchColumn();
    }

    // Lanza PDOException (23000 = código duplicado)
    public function createProducto($codigo, $nombre, $descripcion, $categoria, $precio, $stock, $stock_minimo) {
        $descripcion = ($descripcion == '') ? null : $descripcion;
        $query = "INSERT INTO productos (codigo, nombre, descripcion, categoria, precio, stock, stock_minimo)
                  VALUES (:codigo, :nombre, :descripcion, :categoria, :precio, :stock, :stock_minimo)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':codigo', $codigo);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':descripcion', $descripcion);
        $stmt->bindParam(':categoria', $categoria);
        $stmt->bindParam(':precio', $precio);
        $stmt->bindParam(':stock', $stock, PDO::PARAM_INT);
        $stmt->bindParam(':stock_minimo', $stock_minimo, PDO::PARAM_INT);
        $stmt->execute();
        return (int)$this->conn->lastInsertId();
    }

    public function updateProducto($id, $codigo, $nombre, $descripcion, $categoria, $precio, $stock, $stock_minimo, $activo) {
        $descripcion = ($descripcion == '') ? null : $descripcion;
        $query = "UPDATE productos SET codigo = :codigo, nombre = :nombre, descripcion = :descripcion,
                         categoria = :categoria, precio = :precio, stock = :stock, stock_minimo = :stock_minimo,
                         activo = :activo
                  WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':codigo', $codigo);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':descripcion', $descripcion);
        $stmt->bindParam(':categoria', $categoria);
        $stmt->bindParam(':precio', $precio);
        $stmt->bindParam(':stock', $stock, PDO::PARAM_INT);
        $stmt->bindParam(':stock_minimo', $stock_minimo, PDO::PARAM_INT);
        $stmt->bindParam(':activo', $activo, PDO::PARAM_INT);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    // Actualiza solo el stock (ajuste rápido desde la lista). Devuelve el nuevo stock o false.
    public function setStock($id, $stock) {
        $stmt = $this->conn->prepare("UPDATE productos SET stock = :stock WHERE id = :id");
        $stmt->bindParam(':stock', $stock, PDO::PARAM_INT);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $stmt = $this->conn->prepare("SELECT stock, stock_minimo FROM productos WHERE id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
