<?php
require_once __DIR__ . "/../../config/Database.php";

class Usuario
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
                u.id_usuario,
                u.nombre,
                u.apellido,
                u.correo,
                u.telefono,
                u.direccion,
                r.nombre_rol AS rol
                FROM usuario u
                LEFT JOIN rol r ON u.id_rol = r.id_rol";
        $consulta = $this->connection->query($sql);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function guardar($nombre, $correo, $contrasena, $id_rol)
    {
        try {
            $sql = "INSERT INTO usuario (nombre, correo, contrasena, id_rol)
                    VALUES (:nombre, :correo, :contrasena, :id_rol)";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(":nombre", $nombre);
            $consulta->bindParam(":correo", $correo);
            $consulta->bindParam(":contrasena", $contrasena);
            $consulta->bindParam(":id_rol", $id_rol);
            return $consulta->execute();
        } catch (PDOException $e) {
            echo "Error al guardar el usuario: " . $e->getMessage();
        }
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM usuario WHERE id_usuario=:id";
        $consulta = $this->connection->prepare($sql);
        $consulta->bindParam(":id", $id);
        $consulta->execute();
        return $consulta->fetch(PDO::FETCH_OBJ);
    }

    public function actualizar($id, $nombre, $correo, $contrasena, $id_rol)
    {
        try {
            $sql = "UPDATE usuario SET
                    nombre=:nombre,
                    correo=:correo,
                    contrasena=:contrasena,
                    id_rol=:id_rol
                    WHERE id_usuario=:id";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(":id", $id);
            $consulta->bindParam(":nombre", $nombre);
            $consulta->bindParam(":correo", $correo);
            $consulta->bindParam(":contrasena", $contrasena);
            $consulta->bindParam(":id_rol", $id_rol);
            return $consulta->execute();
        } catch (PDOException $e) {
            echo "Error al actualizar el usuario: " . $e->getMessage();
        }
    }

    public function eliminar($id)
    {
        try {
            $sql = "DELETE FROM usuario WHERE id_usuario = :id";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(":id", $id);
            return $consulta->execute();
        } catch (PDOException $e) {
            echo "Error al eliminar: " . $e->getMessage() . "<br>";
            return false;
        }
    }
}