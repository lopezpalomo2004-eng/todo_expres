<h1>Listado de Pagos</h1>

<?php if (!empty($pagos)) { ?>
    <table border='2'>
        <tr>
            <th>ID</th>
            <th>Pedido</th>
            <th>Metodo de Pago</th>
            <th>Monto</th>
            <th>Fecha Pago</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($pagos as $pago): ?>
            <tr>
                <td><?= $pago["id_pago"] ?></td>
                <td><?= $pago["id_pedido"] ?></td>
                <td><?= $pago["metodo_pago"] ?></td>
                <td><?= $pago["monto"] ?></td>
                <td><?= $pago["fecha_pago"] ?></td>
                <td><a href="/Todo_Expres/public/editar/pago?id=<?= $pago['id_pago'] ?>">Editar</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php } else { ?>
    <p>No hay pagos para mostrar</p>
<?php } ?>