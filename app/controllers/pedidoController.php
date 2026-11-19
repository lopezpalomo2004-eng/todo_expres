<?php
require_once __DIR__ . "/../models/pedido.php";

class pedidoController
{
    public function index()
    {
        $pedidoModel = new Pedido();

        try {
            $pedidos = $pedidoModel->getAll();
        } catch (PDOException) {
            echo "Se encontraron errores";
        }

        require_once __DIR__ . "/../views/pedido/index.php";
    }

    public function crear()
    {
        require_once __DIR__ . "/../views/pedido/crear.php";
    }

    public function guardar()
    {
        $id_usuario = $_POST['id_usuario'];
        $fecha = $_POST['fecha'];
        $estado = $_POST['estado'];
        $total = $_POST['total'];

        $pedido = new Pedido();
        $resultado = $pedido->guardar($id_usuario, $fecha, $estado, $total);
        if ($resultado) {
            echo "Pedido guardado correctamente";
            $this->index();
        } else {
            echo "No se puede guardar el pedido";
        }
    }

    public function editar()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $modeloPedido = new Pedido();
        $pedido = $modeloPedido->getById($id);

        require_once __DIR__ . "/../views/pedido/editar.php";
    }

    public function actualizar()
    {
        $id = filter_input(INPUT_POST, 'id_pedido', FILTER_VALIDATE_INT);
        $id_usuario = $_POST['id_usuario'];
        $fecha = $_POST['fecha'];
        $estado = $_POST['estado'];
        $total = $_POST['total'];

        $pedido = new Pedido();
        $resultado = $pedido->actualizar($id, $id_usuario, $fecha, $estado, $total);
        if ($resultado) {
            echo "Pedido actualizado correctamente";
            $this->index();
        } else {
            echo "No se puede actualizar el pedido";
        }
    }
}