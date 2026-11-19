<?php
require_once __DIR__ . "/../../config/Database.php";

class Categoria
{
    private $connection;

    public function __construct()
    {
        $database = new Database();
        $this->connection = $database->conectar();
    }

    public function getAll()
    {
        $sql = "SELECT id_categoria, nombre, descripcion FROM categoria";
        $consulta = $this->connection->query($sql);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function guardar($nombre, $descripcion)
    {
        try {
            $sql = "INSERT INTO categoria (nombre, descripcion) VALUES (:nombre, :descripcion)";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(":nombre", $nombre);
            $consulta->bindParam(":descripcion", $descripcion);
            return $consulta->execute();
        } catch (PDOException $e) {
            echo "Error al guardar la categoria: " . $e->getMessage();
        }
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM categoria WHERE id_categoria = :id";
        $consulta = $this->connection->prepare($sql);
        $consulta->bindParam(":id", $id);
        $consulta->execute();
        return $consulta->fetch(PDO::FETCH_OBJ);
    }

    public function actualizar($id, $nombre, $descripcion)
    {
        try {
            $sql = "UPDATE categoria SET nombre = :nombre, descripcion = :descripcion
                    WHERE id_categoria = :id";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(":id", $id);
            $consulta->bindParam(":nombre", $nombre);
            $consulta->bindParam(":descripcion", $descripcion);
            return $consulta->execute();
        } catch (PDOException $e) {
            echo "Error al actualizar la categoria: " . $e->getMessage();
        }
    }

    public function eliminar($id)
    {
        try {
            $sql = "DELETE FROM categoria WHERE id_categoria = :id";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(":id", $id);
            return $consulta->execute();
        } catch (PDOException $e) {
            echo "Error al eliminar: " . $e->getMessage() . "<br>";
            return false;
        }
    }
}