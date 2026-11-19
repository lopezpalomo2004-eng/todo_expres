<?php
require_once __DIR__ . "/../models/pago.php";

class pagoController
{
    public function index()
    {
        $pagoModel = new Pago();

        try {
            $pagos = $pagoModel->getAll();
        } catch (PDOException) {
            echo "Se encontraron errores";
        }

        require_once __DIR__ . "/../views/pago/index.php";
    }

    public function crear()
    {
        require_once __DIR__ . "/../views/pago/crear.php";
    }

    public function guardar()
    {
        $id_pedido = $_POST['id_pedido'];
        $metodo_pago = $_POST['metodo_pago'];
        $monto = $_POST['monto'];
        $fecha_pago = $_POST['fecha_pago'];

        $pago = new Pago();
        $resultado = $pago->guardar($id_pedido, $metodo_pago, $monto, $fecha_pago);
        if ($resultado) {
            echo "Pago guardado correctamente";
            $this->index();
        } else {
            echo "No se puede guardar el pago";
        }
    }

    public function editar()
    {
        $id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
        $modeloPago = new Pago();
        $pago = $modeloPago->getById($id);

        require_once __DIR__ . "/../views/pago/editar.php";
    }

    public function actualizar()
    {
        $id = filter_input(INPUT_POST, 'id_pago', FILTER_VALIDATE_INT);
        $id_pedido = $_POST['id_pedido'];
        $metodo_pago = $_POST['metodo_pago'];
        $monto = $_POST['monto'];
        $fecha_pago = $_POST['fecha_pago'];

        $pago = new Pago();
        $resultado = $pago->actualizar($id, $id_pedido, $metodo_pago, $monto, $fecha_pago);
        if ($resultado) {
            echo "Pago actualizado correctamente";
            $this->index();
        } else {
            echo "No se puede actualizar el pago";
        }
    }
}