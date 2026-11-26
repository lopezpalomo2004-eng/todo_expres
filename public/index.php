<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/../app/controllers/rolController.php";
require_once __DIR__ . "/../app/controllers/usuarioController.php";
require_once __DIR__ . "/../app/controllers/categoriaController.php";
require_once __DIR__ . "/../app/controllers/proveedorController.php";
require_once __DIR__ . "/../app/controllers/productoController.php";
require_once __DIR__ . "/../app/controllers/pedidoController.php";
require_once __DIR__ . "/../app/controllers/detallePedidoController.php";
require_once __DIR__ . "/../app/controllers/envioController.php";
require_once __DIR__ . "/../app/controllers/pagoController.php";

$method = $_SERVER['REQUEST_METHOD'];
$uri = $_SERVER['REQUEST_URI'];
$ruta = parse_url($uri, PHP_URL_PATH);

//ROL
if ($method === 'GET' && $ruta === '/Todo_Expres/public/rol') {
    (new rolController())->index();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/rol') {
    (new rolController())->guardar();
}
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/crear/rol') {
    (new rolController())->crear();
}
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/editar/rol') {
    (new rolController())->editar();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/actualizar/rol') {
    (new rolController())->actualizar();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/eliminar/rol') {
    (new rolController())->eliminar();
}

//USUARIO
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/usuario') {
    (new usuarioController())->index();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/usuario') {
    (new usuarioController())->guardar();
}
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/crear/usuario') {
    (new usuarioController())->crear();
}
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/editar/usuario') {
    (new usuarioController())->editar();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/actualizar/usuario') {
    (new usuarioController())->actualizar();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/eliminar/usuario') {
    (new usuarioController())->eliminar();
}
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/api/usuario') {
    (new usuarioController())->listarjson();
}

//CATEGORIA
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/categoria') {
    (new categoriaController())->index();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/categoria') {
    (new categoriaController())->guardar();
}
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/crear/categoria') {
    (new categoriaController())->crear();
}
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/editar/categoria') {
    (new categoriaController())->editar();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/actualizar/categoria') {
    (new categoriaController())->actualizar();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/eliminar/categoria') {
    (new categoriaController())->eliminar();
}

//PROVEEDOR
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/proveedor') {
    (new proveedorController())->index();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/proveedor') {
    (new proveedorController())->guardar();
}
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/crear/proveedor') {
    (new proveedorController())->crear();
}
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/editar/proveedor') {
    (new proveedorController())->editar();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/actualizar/proveedor') {
    (new proveedorController())->actualizar();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/eliminar/proveedor') {
    (new proveedorController())->eliminar();
}

//PRODUCTO
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/producto') {
    (new productoController())->index();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/producto') {
    (new productoController())->guardar();
}
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/crear/producto') {
    (new productoController())->crear();
}
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/editar/producto') {
    (new productoController())->editar();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/actualizar/producto') {
    (new productoController())->actualizar();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/eliminar/producto') {
    (new productoController())->eliminar();
}

//PEDIDO
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/pedido') {
    (new pedidoController())->index();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/pedido') {
    (new pedidoController())->guardar();
}
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/crear/pedido') {
    (new pedidoController())->crear();
}
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/editar/pedido') {
    (new pedidoController())->editar();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/actualizar/pedido') {
    (new pedidoController())->actualizar();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/eliminar/pedido') {
    (new pedidoController())->eliminar();
}

//DETALLE PEDIDO
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/detallePedido') {
    (new detallePedidoController())->index();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/detallePedido') {
    (new detallePedidoController())->guardar();
}
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/crear/detallePedido') {
    (new detallePedidoController())->crear();
}
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/editar/detallePedido') {
    (new detallePedidoController())->editar();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/actualizar/detallePedido') {
    (new detallePedidoController())->actualizar();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/eliminar/detallePedido') {
    (new detallePedidoController())->eliminar();
}

//ENVIO
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/envio') {
    (new envioController())->index();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/envio') {
    (new envioController())->guardar();
}
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/crear/envio') {
    (new envioController())->crear();
}
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/editar/envio') {
    (new envioController())->editar();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/actualizar/envio') {
    (new envioController())->actualizar();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/eliminar/envio') {
    (new envioController())->eliminar();
}

//PAGO
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/pago') {
    (new pagoController())->index();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/pago') {
    (new pagoController())->guardar();
}
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/crear/pago') {
    (new pagoController())->crear();
}
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/editar/pago') {
    (new pagoController())->editar();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/actualizar/pago') {
    (new pagoController())->actualizar();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/eliminar/pago') {
    (new pagoController())->eliminar();
}
else {
    http_response_code(404);
    echo "Ruta no encontrada.<br>";
    echo "Método: " . $method . "<br>";
    echo "Ruta recibida: " . $ruta;
}
?>