<?php
require_once __DIR__ . '/../core/database.php';

class VentaModel {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // $items = [producto_id => cantidad]. El precio se toma SIEMPRE de la BD.
    // Devuelve ['ok'=>true,'id'=>venta_id,'total'=>x] o ['ok'=>false,'error'=>texto].
    public function crearVenta($cliente_id, $vendedor_id, $items) {
        ksort($items); // mismo orden de bloqueo siempre (evita deadlocks)
        $cliente_id = ($cliente_id > 0) ? $cliente_id : null;
        $this->conn->beginTransaction();
        try {
            $lineas = [];
            $total = 0;
            foreach ($items as $producto_id => $cantidad) {
                $stmt = $this->conn->prepare("SELECT id, nombre, precio, stock, activo FROM productos WHERE id = :id FOR UPDATE");
                $stmt->bindParam(':id', $producto_id, PDO::PARAM_INT);
                $stmt->execute();
                $p = $stmt->fetch(PDO::FETCH_ASSOC);
                if (!$p || !$p['activo']) {
                    $this->conn->rollBack();
                    return ['ok' => false, 'error' => 'Un producto seleccionado no existe o está inactivo.'];
                }
                if ($p['stock'] < $cantidad) {
                    $this->conn->rollBack();
                    return ['ok' => false, 'error' => 'Stock insuficiente de "' . $p['nombre'] . '" (disponible: ' . $p['stock'] . ').'];
                }
                $lineas[] = ['id' => (int)$p['id'], 'cantidad' => (int)$cantidad, 'precio' => $p['precio']];
                $total += $p['precio'] * $cantidad;
            }

            $total = round($total, 2);
            $stmt = $this->conn->prepare("INSERT INTO ventas (cliente_id, vendedor_id, total) VALUES (:cliente_id, :vendedor_id, :total)");
            $stmt->bindParam(':cliente_id', $cliente_id, PDO::PARAM_INT);
            $stmt->bindParam(':vendedor_id', $vendedor_id, PDO::PARAM_INT);
            $stmt->bindParam(':total', $total);
            $stmt->execute();
            $venta_id = (int)$this->conn->lastInsertId();

            // subtotal es columna generada: no se inserta
            $ins = $this->conn->prepare("INSERT INTO detalle_venta (venta_id, producto_id, cantidad, precio_unitario)
                                         VALUES (:venta_id, :producto_id, :cantidad, :precio)");
            $upd = $this->conn->prepare("UPDATE productos SET stock = stock - :cantidad WHERE id = :producto_id");
            foreach ($lineas as $l) {
                $ins->bindParam(':venta_id', $venta_id, PDO::PARAM_INT);
                $ins->bindParam(':producto_id', $l['id'], PDO::PARAM_INT);
                $ins->bindParam(':cantidad', $l['cantidad'], PDO::PARAM_INT);
                $ins->bindParam(':precio', $l['precio']);
                $ins->execute();
                $upd->bindParam(':cantidad', $l['cantidad'], PDO::PARAM_INT);
                $upd->bindParam(':producto_id', $l['id'], PDO::PARAM_INT);
                $upd->execute();
            }
            $this->conn->commit();
            return ['ok' => true, 'id' => $venta_id, 'total' => $total];
        } catch (PDOException $e) {
            if ($this->conn->inTransaction()) $this->conn->rollBack();
            throw $e;
        }
    }

    // Lista de ventas; $fecha opcional (Y-m-d)
    public function getVentas($fecha) {
        $query = "SELECT v.id, v.fecha, v.total,
                         COALESCE(CONCAT(c.nombre, ' ', c.apellido), 'Sin cliente') AS cliente,
                         CONCAT(s.nombre, ' ', s.apellido) AS vendedor,
                         (SELECT COALESCE(SUM(d.cantidad), 0) FROM detalle_venta d WHERE d.venta_id = v.id) AS unidades
                  FROM ventas v
                  LEFT JOIN usuarios c ON c.id = v.cliente_id
                  INNER JOIN usuarios s ON s.id = v.vendedor_id";
        if ($fecha != '') $query .= " WHERE DATE(v.fecha) = :fecha";
        $query .= " ORDER BY v.fecha DESC, v.id DESC LIMIT 200";
        $stmt = $this->conn->prepare($query);
        if ($fecha != '') $stmt->bindParam(':fecha', $fecha);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getVenta($id) {
        $query = "SELECT v.id, v.fecha, v.total,
                         COALESCE(CONCAT(c.nombre, ' ', c.apellido), 'Sin cliente') AS cliente,
                         CONCAT(s.nombre, ' ', s.apellido) AS vendedor
                  FROM ventas v
                  LEFT JOIN usuarios c ON c.id = v.cliente_id
                  INNER JOIN usuarios s ON s.id = v.vendedor_id
                  WHERE v.id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getDetalle($venta_id) {
        $query = "SELECT p.codigo, p.nombre, d.cantidad, d.precio_unitario, d.subtotal
                  FROM detalle_venta d INNER JOIN productos p ON p.id = d.producto_id
                  WHERE d.venta_id = :id ORDER BY d.id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $venta_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
