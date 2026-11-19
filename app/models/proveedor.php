<?php
require_once __DIR__ . "/../../config/Database.php";

class Proveedor
{
    private $connection;

    public function __construct()
    {
        $database = new Database();
        $this->connection = $database->conectar();
    }

    public function getAll()
    {
        $sql = "SELECT id_proveedor, nombre, telefono, correo, direccion FROM proveedor";
        $consulta = $this->connection->query($sql);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function guardar($nombre, $telefono, $correo, $direccion)
    {
        try {
            $sql = "INSERT INTO proveedor (nombre, telefono, correo, direccion)
                    VALUES (:nombre, :telefono, :correo, :direccion)";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(":nombre", $nombre);
            $consulta->bindParam(":telefono", $telefono);
            $consulta->bindParam(":correo", $correo);
            $consulta->bindParam(":direccion", $direccion);
            return $consulta->execute();
        } catch (PDOException $e) {
            echo "Error al guardar el proveedor: " . $e->getMessage();
        }
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM proveedor WHERE id_proveedor = :id";
        $consulta = $this->connection->prepare($sql);
        $consulta->bindParam(":id", $id);
        $consulta->execute();
        return $consulta->fetch(PDO::FETCH_OBJ);
    }

    public function actualizar($id, $nombre, $telefono, $correo, $direccion)
    {
        try {
            $sql = "UPDATE proveedor SET
                    nombre = :nombre,
                    telefono = :telefono,
                    correo = :correo,
                    direccion = :direccion
                    WHERE id_proveedor = :id";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(":id", $id);
            $consulta->bindParam(":nombre", $nombre);
            $consulta->bindParam(":telefono", $telefono);
            $consulta->bindParam(":correo", $correo);
            $consulta->bindParam(":direccion", $direccion);
            return $consulta->execute();
        } catch (PDOException $e) {
            echo "Error al actualizar el proveedor: " . $e->getMessage();
        }
    }

    public function eliminar($id)
    {
        try {
            $sql = "DELETE FROM proveedor WHERE id_proveedor = :id";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(":id", $id);
            return $consulta->execute();
        } catch (PDOException $e) {
            echo "Error al eliminar: " . $e->getMessage() . "<br>";
            return false;
        }
    }
}