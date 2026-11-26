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
$rutas=require dirname(__DIR__) . "/rutas/web.php"; 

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
<a href="/Todo_Expres/public/practicajson/index.php">Practica JSON</a>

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

<?php
$enrutamiento=$rutas[$method][$ruta] ?? null;

if ($enrutamiento){
    $controlador = $enrutamiento[0];
    $metodo = $enrutamiento[1];

    $controlador = new $controlador();
    $controlador->$metodo();
} else {
    http_response_code(404);
    echo "Página no encontrada";
}
