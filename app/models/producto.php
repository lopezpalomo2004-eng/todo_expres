<?php
require_once __DIR__ . "/../../config/Database.php";

class Producto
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
                p.id_producto,
                p.nombre,
                p.descripcion,
                p.precio,
                p.stock,
                p.imagen,
                c.nombre AS categoria,
                pr.nombre AS proveedor
                FROM producto p
                JOIN categoria c ON p.id_categoria=c.id_categoria
                JOIN proveedor pr ON p.id_proveedor=pr.id_proveedor";
        $consulta = $this->connection->query($sql);
        return $consulta->fetchAll(PDO::FETCH_ASSOC);
    }

    public function guardar($nombre, $descripcion, $precio, $stock, $imagen, $id_categoria, $id_proveedor)
    {
        try {
            $sql =
                "INSERT INTO producto (nombre, descripcion, precio, stock, imagen, id_categoria, id_proveedor)
            VALUES (:nombre, :descripcion, :precio, :stock, :imagen, :id_categoria, :id_proveedor)";
            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(":nombre", $nombre);
            $consulta->bindParam(":descripcion", $descripcion);
            $consulta->bindParam(":precio", $precio);
            $consulta->bindParam(":stock", $stock);
            $consulta->bindParam(":imagen", $imagen);
            $consulta->bindParam(":id_categoria", $id_categoria);
            $consulta->bindParam(":id_proveedor", $id_proveedor);

            return $consulta->execute();
        } catch (PDOException $e) {
            echo "Error al guardar el producto";
        }
    }

    public function getById($id)
    {
        $sql = "SELECT * FROM producto WHERE id_producto=:id";
        $consulta = $this->connection->prepare($sql);
        $consulta->bindParam(":id", $id);
        $consulta->execute();
        return $consulta->fetch(PDO::FETCH_OBJ);
    }

    public function actualizar($id, $nombre, $descripcion, $precio, $stock, $imagen, $id_categoria, $id_proveedor)
    {
        try {
            $sql = "UPDATE producto SET
            nombre=:nombre,
            descripcion=:descripcion,
            precio=:precio,
            stock=:stock,
            imagen=:imagen,
            id_categoria=:id_categoria,
            id_proveedor=:id_proveedor
            WHERE id_producto=:id";

            $consulta = $this->connection->prepare($sql);
            $consulta->bindParam(":id", $id);
            $consulta->bindParam(":nombre", $nombre);
            $consulta->bindParam(":descripcion", $descripcion);
            $consulta->bindParam(":precio", $precio);
            $consulta->bindParam(":stock", $stock);
            $consulta->bindParam(":imagen", $imagen);
            $consulta->bindParam(":id_categoria", $id_categoria);
            $consulta->bindParam(":id_proveedor", $id_proveedor);
            return $consulta->execute();
        } catch (PDOException) {
            echo "Error al actualizar el producto";
        }
    }
}