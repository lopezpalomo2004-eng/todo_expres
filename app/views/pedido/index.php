<h1>Listado de Pedidos</h1>

<?php if (!empty($pedidos)) { ?>
    <table border='2'>
        <tr>
            <th>ID</th>
            <th>Usuario</th>
            <th>Fecha</th>
            <th>Estado</th>
            <th>Total</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($pedidos as $pedido): ?>
            <tr>
                <td><?= $pedido["id_pedido"] ?></td>
                <td><?= $pedido["usuario"] ?></td>
                <td><?= $pedido["fecha"] ?></td>
                <td><?= $pedido["estado"] ?></td>
                <td><?= $pedido["total"] ?></td>
                <td><a href="/Todo_Expres/public/editar/pedido?id=<?= $pedido['id_pedido'] ?>">Editar</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php } else { ?>
    <p>No hay pedidos para mostrar</p>
<?php } ?>