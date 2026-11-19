<?php
require_once __DIR__ . "/../models/envio.php";

class envioController
{
    public function index()
    {
        $envioModel = new Envio();

        try {
            $envios = $envioModel->getAll();
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            $envios = [];
        }

        require_once __DIR__ . "/../views/envio/index.php";
    }

    public function crear()
    {
        require_once __DIR__ . "/../views/envio/crear.php";
    }

    public function guardar()
    {
        $id_pedido = $_POST['id_pedido'];
        $direccion = $_POST['direccion'];
        $fecha_envio = $_POST['fecha_envio'];
        $estado = $_POST['estado'];

        $envio = new Envio();
        $resultado = $envio->guardar($id_pedido, $direccion, $fecha_envio, $estado);
        if ($resultado) {
            echo "Envio guardado correctamente";
            $this->index();
        } else {
            echo "No se puede guardar el envio";
        }
    }

    public function editar()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $modeloEnvio = new Envio();
        $envio = $modeloEnvio->getById($id);

        require_once __DIR__ . "/../views/envio/editar.php";
    }

    public function actualizar()
    {
        $id = filter_input(INPUT_POST, 'id_envio', FILTER_VALIDATE_INT);
        $id_pedido = $_POST['id_pedido'];
        $direccion = $_POST['direccion'];
        $fecha_envio = $_POST['fecha_envio'];
        $estado = $_POST['estado'];

        $envio = new Envio();
        $resultado = $envio->actualizar($id, $id_pedido, $direccion, $fecha_envio, $estado);
        if ($resultado) {
            echo "Envio actualizado correctamente";
            $this->index();
        } else {
            echo "No se puede actualizar el envio";
        }
    }

    public function eliminar()
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        $envio = new Envio();
        if ($envio->eliminar($id)) {
            echo "Envio eliminado correctamente";
        } else {
            echo "No se puede eliminar el envio";
        }
        $this->index();
    }
}