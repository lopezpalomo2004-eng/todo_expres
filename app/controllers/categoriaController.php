<?php
require_once __DIR__ . "/../models/categoria.php";

class categoriaController
{
    public function index()
    {
        $categoriaModel = new Categoria();

        try {
            $categorias = $categoriaModel->getAll();
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            $categorias = [];
        }

        require_once __DIR__ . "/../views/categoria/index.php";
    }

    public function crear()
    {
        require_once __DIR__ . "/../views/categoria/crear.php";
    }

    public function guardar()
    {
        $nombre = $_POST['nombre'];
        $descripcion = $_POST['descripcion'];

        $categoria = new Categoria();
        if ($categoria->guardar($nombre, $descripcion)) {
            echo "Categoria guardada correctamente";
            $this->index();
        } else {
            echo "No se puede guardar la categoria";
        }
    }

    public function editar()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $modeloCategoria = new Categoria();
        $categoria = $modeloCategoria->getById($id);

        require_once __DIR__ . "/../views/categoria/editar.php";
    }

    public function actualizar()
    {
        $id = filter_input(INPUT_POST, 'id_categoria', FILTER_VALIDATE_INT);
        $nombre = $_POST['nombre'];
        $descripcion = $_POST['descripcion'];

        $categoria = new Categoria();
        if ($categoria->actualizar($id, $nombre, $descripcion)) {
            echo "Categoria actualizada correctamente";
            $this->index();
        } else {
            echo "No se puede actualizar la categoria";
        }
    }

    public function eliminar()
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        $categoria = new Categoria();
        if ($categoria->eliminar($id)) {
            echo "Categoria eliminada correctamente";
        } else {
            echo "No se puede eliminar la categoria";
        }
        $this->index();
    }
}