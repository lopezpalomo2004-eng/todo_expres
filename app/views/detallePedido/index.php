<h1>Listado de Detalles de Pedido</h1>

<?php if (!empty($detallePedidos)) { ?>
    <table border="2">
        <tr>
            <th>ID</th>
            <th>Pedido</th>
            <th>Producto</th>
            <th>Cantidad</th>
            <th>Precio unitario</th>
            <th>Subtotal</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($detallePedidos as $detalle): ?>
            <tr>
                <td><?= $detalle["id_detalle"] ?></td>
                <td><?= $detalle["id_pedido"] ?></td>
                <td><?= $detalle["producto"] ?></td>
                <td><?= $detalle["cantidad"] ?></td>
                <td><?= $detalle["precio_unitario"] ?></td>
                <td><?= $detalle["subtotal"] ?></td>
                <td>
                    <a href="/Todo_Expres/public/editar/detallePedido?id=<?= $detalle['id_detalle'] ?>">Editar</a>
                    <form action="/Todo_Expres/public/eliminar/detallePedido" method="POST" style="display:inline"
                          onsubmit="return confirm('¿Seguro que quieres eliminar este registro?');">
                        <input type="hidden" name="id" value="<?= $detalle['id_detalle'] ?>">
                        <button type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php } else { ?>
    <p>No hay detalles de pedido para mostrar</p>
<?php } ?>