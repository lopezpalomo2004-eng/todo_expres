<?php
require_once __DIR__ . "/../../config/Database.php";

class Rol
{
    private $connection;

    public function __construct()
    {
        $database = new Database();
        $this->connection = $database->conectar();
    }

    public function getAll()
    {
        $sql = "SELECT id_rol, nombre_rol FROM rol";
        $consulta = $this->connection->query($sql);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function guardar($nombre_rol)
    {
        try {
            $sql = "INSERT INTO rol (nombre_rol) VALUES (:nombre_rol)";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(":nombre_rol", $nombre_rol);
            return $consulta->execute();
        } catch (PDOException $e) {
            echo "Error al guardar el rol: " . $e->getMessage();
        }
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM rol WHERE id_rol = :id";
        $consulta = $this->connection->prepare($sql);
        $consulta->bindParam(":id", $id);
        $consulta->execute();
        return $consulta->fetch(PDO::FETCH_OBJ);
    }

    public function actualizar($id, $nombre_rol)
    {
        try {
            $sql = "UPDATE rol SET nombre_rol = :nombre_rol WHERE id_rol = :id";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(":id", $id);
            $consulta->bindParam(":nombre_rol", $nombre_rol);
            return $consulta->execute();
        } catch (PDOException $e) {
            echo "Error al actualizar el rol: " . $e->getMessage();
        }
    }

    public function eliminar($id)
    {
        try {
            $sql = "DELETE FROM rol WHERE id_rol = :id";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(":id", $id);
            return $consulta->execute();
        } catch (PDOException $e) {
            echo "Error al eliminar: " . $e->getMessage() . "<br>";
            return false;
        }
    }
}