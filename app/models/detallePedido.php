<?php
require_once __DIR__ . "/../../config/Database.php";

class DetallePedido
{
    private $connection;

    public function __construct()
    {
        $database = new Database();
        $this->connection = $database->conectar();
    }

    public function getAll()
    {
        $sql = "SELECT
                d.id_detalle,
                d.cantidad,
                d.precio_unitario,
                d.subtotal,
                d.id_pedido,
                p.nombre AS producto
                FROM detalle_pedido d
                LEFT JOIN producto p ON d.id_producto = p.id_producto";
        $consulta = $this->connection->query($sql);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function guardar($id_pedido, $id_producto, $cantidad, $precio_unitario, $subtotal)
    {
        try {
            $sql = "INSERT INTO detalle_pedido (id_pedido, id_producto, cantidad, precio_unitario, subtotal)
                    VALUES (:id_pedido, :id_producto, :cantidad, :precio_unitario, :subtotal)";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(":id_pedido", $id_pedido);
            $consulta->bindParam(":id_producto", $id_producto);
            $consulta->bindParam(":cantidad", $cantidad);
            $consulta->bindParam(":precio_unitario", $precio_unitario);
            $consulta->bindParam(":subtotal", $subtotal);
            return $consulta->execute();
        } catch (PDOException $e) {
            echo "Error al guardar: " . $e->getMessage();
        }
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM detalle_pedido WHERE id_detalle = :id";
        $consulta = $this->connection->prepare($sql);
        $consulta->bindParam(":id", $id);
        $consulta->execute();
        return $consulta->fetch(PDO::FETCH_OBJ);
    }

    public function actualizar($id, $id_pedido, $id_producto, $cantidad, $precio_unitario, $subtotal)
    {
        try {
            $sql = "UPDATE detalle_pedido SET
                    id_pedido = :id_pedido,
                    id_producto = :id_producto,
                    cantidad = :cantidad,
                    precio_unitario = :precio_unitario,
                    subtotal = :subtotal
                    WHERE id_detalle = :id";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(":id", $id);
            $consulta->bindParam(":id_pedido", $id_pedido);
            $consulta->bindParam(":id_producto", $id_producto);
            $consulta->bindParam(":cantidad", $cantidad);
            $consulta->bindParam(":precio_unitario", $precio_unitario);
            $consulta->bindParam(":subtotal", $subtotal);
            return $consulta->execute();
        } catch (PDOException $e) {
            echo "Error al actualizar: " . $e->getMessage();
        }
    }

    public function eliminar($id)
    {
        try {
            $sql = "DELETE FROM detalle_pedido WHERE id_detalle = :id";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(":id", $id);
            return $consulta->execute();
        } catch (PDOException $e) {
            echo "Error al eliminar: " . $e->getMessage() . "<br>";
            return false;
        }
    }
}