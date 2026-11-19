<?php
require_once __DIR__ . "/../models/proveedor.php";

class proveedorController
{
    public function index()
    {
        $proveedorModel = new Proveedor();

        try {
            $proveedores = $proveedorModel->getAll();
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            $proveedores = [];
        }

        require_once __DIR__ . "/../views/proveedor/index.php";
    }

    public function crear()
    {
        require_once __DIR__ . "/../views/proveedor/crear.php";
    }

    public function guardar()
    {
        $nombre = $_POST['nombre'];
        $telefono = $_POST['telefono'];
        $correo = $_POST['correo'];
        $direccion = $_POST['direccion'];

        $proveedor = new Proveedor();
        if ($proveedor->guardar($nombre, $telefono, $correo, $direccion)) {
            echo "Proveedor guardado correctamente";
            $this->index();
        } else {
            echo "No se puede guardar el proveedor";
        }
    }

    public function editar()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $modeloProveedor = new Proveedor();
        $proveedor = $modeloProveedor->getById($id);

        require_once __DIR__ . "/../views/proveedor/editar.php";
    }

    public function actualizar()
    {
        $id = filter_input(INPUT_POST, 'id_proveedor', FILTER_VALIDATE_INT);
        $nombre = $_POST['nombre'];
        $telefono = $_POST['telefono'];
        $correo = $_POST['correo'];
        $direccion = $_POST['direccion'];

        $proveedor = new Proveedor();
        if ($proveedor->actualizar($id, $nombre, $telefono, $correo, $direccion)) {
            echo "Proveedor actualizado correctamente";
            $this->index();
        } else {
            echo "No se puede actualizar el proveedor";
        }
    }

    public function eliminar()
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        $proveedor = new Proveedor();
        if ($proveedor->eliminar($id)) {
            echo "Proveedor eliminado correctamente";
        } else {
            echo "No se puede eliminar el proveedor";
        }
        $this->index();
    }
}