<?php
require_once __DIR__ . "/../models/producto.php";

class productoController
{
    public function index()
    {
        $productoModel = new Producto();

        try {
            $productos = $productoModel->getAll();
        } catch (PDOException) {
            echo "Se encontraron errores";
        }

        require_once __DIR__ . "/../views/producto/index.php";
    }

    public function crear()
    {
        require_once __DIR__ . "/../views/producto/crear.php";
    }

    public function guardar()
    {
        $nombre = $_POST['nombre'];
        $descripcion = $_POST['descripcion'];
        $precio = $_POST['precio'];
        $stock = $_POST['stock'];
        $imagen = $_POST['imagen'];
        $id_categoria = $_POST['id_categoria'];
        $id_proveedor = $_POST['id_proveedor'];

        $producto = new Producto();
        $resultado = $producto->guardar($nombre, $descripcion, $precio, $stock, $imagen, $id_categoria, $id_proveedor);
        if ($resultado) {
            echo "Producto guardado correctamente";
            $this->index();
        } else {
            echo "No se puede guardar el producto";
        }
    }

    public function editar()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $modeloProducto = new Producto();
        $producto = $modeloProducto->getById($id);

        require_once __DIR__ . "/../views/producto/editar.php";
    }

    public function actualizar()
    {
        $id = filter_input(INPUT_POST, 'id_producto', FILTER_VALIDATE_INT);
        $nombre = $_POST['nombre'];
        $descripcion = $_POST['descripcion'];
        $precio = $_POST['precio'];
        $stock = $_POST['stock'];
        $imagen = $_POST['imagen'];
        $id_categoria = $_POST['id_categoria'];
        $id_proveedor = $_POST['id_proveedor'];

        $producto = new Producto();
        $resultado = $producto->actualizar($id, $nombre, $descripcion, $precio, $stock, $imagen, $id_categoria, $id_proveedor);
        if ($resultado) {
            echo "Producto actualizado correctamente";
            $this->index();
        } else {
            echo "No se puede actualizar el producto";
        }
    }
}