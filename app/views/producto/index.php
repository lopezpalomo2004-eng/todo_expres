<h1>Listado de Productos</h1>

<?php if (!empty($productos)) { ?>
    <table border='2'>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripcion</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Categoria</th>
            <th>Proveedor</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($productos as $producto): ?>
            <tr>
                <td><?= $producto["id_producto"] ?></td>
                <td><?= $producto["nombre"] ?></td>
                <td><?= $producto["descripcion"] ?></td>
                <td><?= $producto["precio"] ?></td>
                <td><?= $producto["stock"] ?></td>
                <td><?= $producto["categoria"] ?></td>
                <td><?= $producto["proveedor"] ?></td>
                <td><a href="/Todo_Expres/public/editar/producto?id=<?= $producto['id_producto'] ?>">Editar</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php } else { ?>
    <p>No hay productos para mostrar</p>
<?php } ?>