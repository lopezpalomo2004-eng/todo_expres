
<?php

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

?>

<a href="/Todo_Expres/public/rol">Roles</a>
<a href="/Todo_Expres/public/usuario">Usuarios</a>
<a href="/Todo_Expres/public/categoria">Categorias</a>
<a href="/Todo_Expres/public/proveedor">Proveedores</a>
<a href="/Todo_Expres/public/producto">Productos</a>
<a href="/Todo_Expres/public/pedido">Pedidos</a>
<a href="/Todo_Expres/public/detallePedido">Detalles de pedido</a>
<a href="/Todo_Expres/public/envio">Envios</a>
<a href="/Todo_Expres/public/pago">Pagos</a>

<br>

<a href="/Todo_Expres/public/crear/rol">Crear Rol</a>
<a href="/Todo_Expres/public/crear/usuario">Crear Usuario</a>
<a href="/Todo_Expres/public/crear/categoria">Crear Categoria</a>
<a href="/Todo_Expres/public/crear/proveedor">Crear Proveedor</a>
<a href="/Todo_Expres/public/crear/producto">Crear Producto</a>
<a href="/Todo_Expres/public/crear/pedido">Crear Pedido</a>
<a href="/Todo_Expres/public/crear/detallePedido">Crear Detalle de pedido</a>
<a href="/Todo_Expres/public/crear/envio">Crear Envio</a>
<a href="/Todo_Expres/public/crear/pago">Crear Pago</a>

<hr>

<?php
//ROL
if ($method === 'GET' && $uri === '/Todo_Expres/public/rol') {
    $RolController = new rolController();
    $RolController->index();
}
elseif ($method === 'POST' && $uri === '/Todo_Expres/public/rol') {
    $RolController = new rolController();
    $RolController->guardar();
}
elseif ($method === 'GET' && $uri === '/Todo_Expres/public/crear/rol') {
    $RolController = new rolController();
    $RolController->crear();
}
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/editar/rol') {
    $RolController = new rolController();
    $RolController->editar();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/actualizar/rol') {
    $RolController = new rolController();
    $RolController->actualizar();
}

//USUARIO
elseif ($method === 'GET' && $uri === '/Todo_Expres/public/usuario') {
    $UsuarioController = new usuarioController();
    $UsuarioController->index();
}
elseif ($method === 'POST' && $uri === '/Todo_Expres/public/usuario') {
    $UsuarioController = new usuarioController();
    $UsuarioController->guardar();
}
elseif ($method === 'GET' && $uri === '/Todo_Expres/public/crear/usuario') {
    $UsuarioController = new usuarioController();
    $UsuarioController->crear();
}
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/editar/usuario') {
    $UsuarioController = new usuarioController();
    $UsuarioController->editar();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/actualizar/usuario') {
    $UsuarioController = new usuarioController();
    $UsuarioController->actualizar();
}

//CATEGORIA
elseif ($method === 'GET' && $uri === '/Todo_Expres/public/categoria') {
    $CategoriaController = new categoriaController();
    $CategoriaController->index();
}
elseif ($method === 'POST' && $uri === '/Todo_Expres/public/categoria') {
    $CategoriaController = new categoriaController();
    $CategoriaController->guardar();
}
elseif ($method === 'GET' && $uri === '/Todo_Expres/public/crear/categoria') {
    $CategoriaController = new categoriaController();
    $CategoriaController->crear();
}
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/editar/categoria') {
    $CategoriaController = new categoriaController();
    $CategoriaController->editar();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/actualizar/categoria') {
    $CategoriaController = new categoriaController();
    $CategoriaController->actualizar();
}

//PROVEEDOR
elseif ($method === 'GET' && $uri === '/Todo_Expres/public/proveedor') {
    $ProveedorController = new proveedorController();
    $ProveedorController->index();
}
elseif ($method === 'POST' && $uri === '/Todo_Expres/public/proveedor') {
    $ProveedorController = new proveedorController();
    $ProveedorController->guardar();
}
elseif ($method === 'GET' && $uri === '/Todo_Expres/public/crear/proveedor') {
    $ProveedorController = new proveedorController();
    $ProveedorController->crear();
}
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/editar/proveedor') {
    $ProveedorController = new proveedorController();
    $ProveedorController->editar();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/actualizar/proveedor') {
    $ProveedorController = new proveedorController();
    $ProveedorController->actualizar();
}

//PRODUCTO
elseif ($method === 'GET' && $uri === '/Todo_Expres/public/producto') {
    $ProductoController = new productoController();
    $ProductoController->index();
}
elseif ($method === 'POST' && $uri === '/Todo_Expres/public/producto') {
    $ProductoController = new productoController();
    $ProductoController->guardar();
}
elseif ($method === 'GET' && $uri === '/Todo_Expres/public/crear/producto') {
    $ProductoController = new productoController();
    $ProductoController->crear();
}
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/editar/producto') {
    $ProductoController = new productoController();
    $ProductoController->editar();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/actualizar/producto') {
    $ProductoController = new productoController();
    $ProductoController->actualizar();
}

//PEDIDO
elseif ($method === 'GET' && $uri === '/Todo_Expres/public/pedido') {
    $PedidoController = new pedidoController();
    $PedidoController->index();
}
elseif ($method === 'POST' && $uri === '/Todo_Expres/public/pedido') {
    $PedidoController = new pedidoController();
    $PedidoController->guardar();
}
elseif ($method === 'GET' && $uri === '/Todo_Expres/public/crear/pedido') {
    $PedidoController = new pedidoController();
    $PedidoController->crear();
}
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/editar/pedido') {
    $PedidoController = new pedidoController();
    $PedidoController->editar();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/actualizar/pedido') {
    $PedidoController = new pedidoController();
    $PedidoController->actualizar();
}

//DETALLE PEDIDO
elseif ($method === 'GET' && $uri === '/Todo_Expres/public/detallePedido') {
    $DetallePedidoController = new detallePedidoController();
    $DetallePedidoController->index();
}
elseif ($method === 'POST' && $uri === '/Todo_Expres/public/detallePedido') {
    $DetallePedidoController = new detallePedidoController();
    $DetallePedidoController->guardar();
}
elseif ($method === 'GET' && $uri === '/Todo_Expres/public/crear/detallePedido') {
    $DetallePedidoController = new detallePedidoController();
    $DetallePedidoController->crear();
}
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/editar/detallePedido') {
    $DetallePedidoController = new detallePedidoController();
    $DetallePedidoController->editar();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/actualizar/detallePedido') {
    $DetallePedidoController = new detallePedidoController();
    $DetallePedidoController->actualizar();
}

//ENVIO
elseif ($method === 'GET' && $uri === '/Todo_Expres/public/envio') {
    $EnvioController = new envioController();
    $EnvioController->index();
}
elseif ($method === 'POST' && $uri === '/Todo_Expres/public/envio') {
    $EnvioController = new envioController();
    $EnvioController->guardar();
}
elseif ($method === 'GET' && $uri === '/Todo_Expres/public/crear/envio') {
    $EnvioController = new envioController();
    $EnvioController->crear();
}
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/editar/envio') {
    $EnvioController = new envioController();
    $EnvioController->editar();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/actualizar/envio') {
    $EnvioController = new envioController();
    $EnvioController->actualizar();
}

//PAGO
elseif ($method === 'GET' && $uri === '/Todo_Expres/public/pago') {
    $PagoController = new pagoController();
    $PagoController->index();
}
elseif ($method === 'POST' && $uri === '/Todo_Expres/public/pago') {
    $PagoController = new pagoController();
    $PagoController->guardar();
}
elseif ($method === 'GET' && $uri === '/Todo_Expres/public/crear/pago') {
    $PagoController = new pagoController();
    $PagoController->crear();
}
elseif ($method === 'GET' && $ruta === '/Todo_Expres/public/editar/pago') {
    $PagoController = new pagoController();
    $PagoController->editar();
}
elseif ($method === 'POST' && $ruta === '/Todo_Expres/public/actualizar/pago') {
    $PagoController = new pagoController();
    $PagoController->actualizar();
}



