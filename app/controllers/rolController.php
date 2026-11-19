<?php
require_once __DIR__ . "/../models/rol.php";

class rolController
{
    public function index()
    {
        $rolModel = new Rol();

        try {
            $roles = $rolModel->getAll();
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            $roles = [];
        }

        require_once __DIR__ . "/../views/rol/index.php";
    }

    public function crear()
    {
        require_once __DIR__ . "/../views/rol/crear.php";
    }

    public function guardar()
    {
        $nombre_rol = $_POST['nombre_rol'];

        $rol = new Rol();
        if ($rol->guardar($nombre_rol)) {
            echo "Rol guardado correctamente";
            $this->index();
        } else {
            echo "No se puede guardar el rol";
        }
    }

    public function editar()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $modeloRol = new Rol();
        $rol = $modeloRol->getById($id);

        require_once __DIR__ . "/../views/rol/editar.php";
    }

    public function actualizar()
    {
        $id = filter_input(INPUT_POST, 'id_rol', FILTER_VALIDATE_INT);
        $nombre_rol = $_POST['nombre_rol'];

        $rol = new Rol();
        if ($rol->actualizar($id, $nombre_rol)) {
            echo "Rol actualizado correctamente";
            $this->index();
        } else {
            echo "No se puede actualizar el rol";
        }
    }

    public function eliminar()
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        $rol = new Rol();
        if ($rol->eliminar($id)) {
            echo "Rol eliminado correctamente";
        } else {
            echo "No se puede eliminar el rol";
        }
        $this->index();
    }
}