<?php
require_once __DIR__ . "/../../config/Database.php";

class Pago
{
    private $connection;

    public function __construct()
    {
        $database = new Database();
        $this->connection = $database->conectar();
    }

    public function getAll()
    {
        $sql = "SELECT id_pago, id_pedido, metodo_pago, monto, fecha_pago FROM pago";
        $consulta = $this->connection->query($sql);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function guardar($id_pedido, $metodo_pago, $monto, $fecha_pago)
    {
        try {
            $sql =
                "INSERT INTO pago (id_pedido, metodo_pago, monto, fecha_pago)
            VALUES (:id_pedido, :metodo_pago, :monto, :fecha_pago)";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(":id_pedido", $id_pedido);
            $consulta->bindParam(":metodo_pago", $metodo_pago);
            $consulta->bindParam(":monto", $monto);
            $consulta->bindParam(":fecha_pago", $fecha_pago);

            return $consulta->execute();
        } catch (PDOException $e) {
            echo "Error al guardar el pago";
        }
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM pago WHERE id_pago=:id";
        $consulta = $this->connection->prepare($sql);
        $consulta->bindParam(":id", $id);
        $consulta->execute();
        return $consulta->fetch(PDO::FETCH_OBJ);
    }

    public function actualizar($id, $id_pedido, $metodo_pago, $monto, $fecha_pago)
    {
        try {
            $sql = "UPDATE pago SET
            id_pedido=:id_pedido,
            metodo_pago=:metodo_pago,
            monto=:monto,
            fecha_pago=:fecha_pago
            WHERE id_pago=:id";

            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(":id", $id);
            $consulta->bindParam(":id_pedido", $id_pedido);
            $consulta->bindParam(":metodo_pago", $metodo_pago);
            $consulta->bindParam(":monto", $monto);
            $consulta->bindParam(":fecha_pago", $fecha_pago);
            return $consulta->execute();
        } catch (PDOException) {
            echo "Error al actualizar el pago";
        }
    }
}