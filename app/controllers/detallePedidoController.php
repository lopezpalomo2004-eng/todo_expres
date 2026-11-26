<?php
require_once __DIR__ . "/../models/detallePedido.php";

class detallePedidoController
{
    public function index()
    {
        $detallePedidoModel = new DetallePedido();

        try {
            $detallePedidos = $detallePedidoModel->getAll();
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
            $detallePedidos = [];
        }

        require_once __DIR__ . "/../views/detallePedido/index.php";
    }

    public function crear()
    {
        require_once __DIR__ . "/../views/detallePedido/crear.php";
    }

    public function guardar()
    {
        $id_pedido = $_POST['id_pedido'];
        $id_producto = $_POST['id_producto'];
        $cantidad = $_POST['cantidad'];
        $precio_unitario = $_POST['precio_unitario'];
        $subtotal = $_POST['subtotal'];

        $detallePedido = new DetallePedido();
        $resultado = $detallePedido->guardar($id_pedido, $id_producto, $cantidad, $precio_unitario, $subtotal);
        if ($resultado) {
            echo "Detalle de pedido guardado correctamente";
            $this->index();
        } else {
            echo "No se puede guardar el detalle de pedido";
        }
    }

    public function editar()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $modeloDetallePedido = new DetallePedido();
        $detallePedido = $modeloDetallePedido->getById($id);

        require_once __DIR__ . "/../views/detallePedido/editar.php";
    }

    public function actualizar()
    {
        $id = filter_input(INPUT_POST, 'id_detalle', FILTER_VALIDATE_INT);
        $id_pedido = $_POST['id_pedido'];
        $id_producto = $_POST['id_producto'];
        $cantidad = $_POST['cantidad'];
        $precio_unitario = $_POST['precio_unitario'];
        $subtotal = $_POST['subtotal'];

        $detallePedido = new DetallePedido();
        $resultado = $detallePedido->actualizar($id, $id_pedido, $id_producto, $cantidad, $precio_unitario, $subtotal);
        if ($resultado) {
            echo "Detalle de pedido actualizado correctamente";
            $this->index();
        } else {
            echo "No se puede actualizar el detalle de pedido";
        }
    }

    public function eliminar()
    {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

        $detallePedido = new DetallePedido();
        if ($detallePedido->eliminar($id)) {
            echo "Detalle de pedido eliminado correctamente";
        } else {
            echo "No se puede eliminar el detalle de pedido";
        }
        $this->index();
    }
}