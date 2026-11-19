<?php
require_once __DIR__ . "/../../config/Database.php";

class Envio
{
    private $connection;

    public function __construct()
    {
        $database = new Database();
        $this->connection = $database->conectar();
    }

    public function getAll()
    {
        $sql = "SELECT id_envio, id_pedido, direccion_envio, fecha_envio, estado FROM envio";
        $consulta = $this->connection->query($sql);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function guardar($id_pedido, $direccion, $fecha_envio, $estado)
    {
        try {
            $sql = "INSERT INTO envio (id_pedido, direccion_envio, fecha_envio, estado)
                    VALUES (:id_pedido, :direccion, :fecha_envio, :estado)";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(":id_pedido", $id_pedido);
            $consulta->bindParam(":direccion", $direccion);
            $consulta->bindParam(":fecha_envio", $fecha_envio);
            $consulta->bindParam(":estado", $estado);
            return $consulta->execute();
        } catch (PDOException $e) {
            echo "Error al guardar el envio: " . $e->getMessage();
        }
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM envio WHERE id_envio=:id";
        $consulta = $this->connection->prepare($sql);
        $consulta->bindParam(":id", $id);
        $consulta->execute();
        return $consulta->fetch(PDO::FETCH_OBJ);
    }

    public function actualizar($id, $id_pedido, $direccion, $fecha_envio, $estado)
    {
        try {
            $sql = "UPDATE envio SET
                    id_pedido=:id_pedido,
                    direccion_envio=:direccion,
                    fecha_envio=:fecha_envio,
                    estado=:estado
                    WHERE id_envio=:id";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(":id", $id);
            $consulta->bindParam(":id_pedido", $id_pedido);
            $consulta->bindParam(":direccion", $direccion);
            $consulta->bindParam(":fecha_envio", $fecha_envio);
            $consulta->bindParam(":estado", $estado);
            return $consulta->execute();
        } catch (PDOException $e) {
            echo "Error al actualizar el envio: " . $e->getMessage();
        }
    }

    public function eliminar($id)
    {
        try {
            $sql = "DELETE FROM envio WHERE id_envio = :id";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(":id", $id);
            return $consulta->execute();
        } catch (PDOException $e) {
            echo "Error al eliminar: " . $e->getMessage() . "<br>";
            return false;
        }
    }
}