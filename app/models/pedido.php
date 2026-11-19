<?php
require_once __DIR__ . "/../../config/Database.php";

class Pedido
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
                p.id_pedido,
                u.nombre AS usuario,
                p.fecha,
                p.estado,
                p.total
                FROM pedido p
                JOIN usuario u ON p.id_usuario=u.id_usuario";
        $consulta = $this->connection->query($sql);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function guardar($id_usuario, $fecha, $estado, $total)
    {
        try {
            $sql =
                "INSERT INTO pedido (id_usuario, fecha, estado, total)
            VALUES (:id_usuario, :fecha, :estado, :total)";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(":id_usuario", $id_usuario);
            $consulta->bindParam(":fecha", $fecha);
            $consulta->bindParam(":estado", $estado);
            $consulta->bindParam(":total", $total);

            return $consulta->execute();
        } catch (PDOException $e) {
            echo "Error al guardar el pedido";
        }
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM pedido WHERE id_pedido=:id";
        $consulta = $this->connection->prepare($sql);
        $consulta->bindParam(":id", $id);
        $consulta->execute();
        return $consulta->fetch(PDO::FETCH_OBJ);
    }

    public function actualizar($id, $id_usuario, $fecha, $estado, $total)
    {
        try {
            $sql = "UPDATE pedido SET
            id_usuario=:id_usuario,
            fecha=:fecha,
            estado=:estado,
            total=:total
            WHERE id_pedido=:id";

            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(":id", $id);
            $consulta->bindParam(":id_usuario", $id_usuario);
            $consulta->bindParam(":fecha", $fecha);
            $consulta->bindParam(":estado", $estado);
            $consulta->bindParam(":total", $total);
            return $consulta->execute();
        } catch (PDOException) {
            echo "Error al actualizar el pedido";
        }
    }
}