<h1>Listado de Envios</h1>

<?php if (!empty($envios)) { ?>
    <table border="2">
        <tr>
            <th>ID</th>
            <th>Pedido</th>
            <th>Direccion</th>
            <th>Fecha Envio</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($envios as $envio): ?>
            <tr>
                <td><?= $envio["id_envio"] ?></td>
                <td><?= $envio["id_pedido"] ?></td>
                <td><?= $envio["direccion_envio"] ?></td>
                <td><?= $envio["fecha_envio"] ?></td>
                <td><?= $envio["estado"] ?></td>
                <td>
                    <a href="/Todo_Expres/public/editar/envio?id=<?= $envio['id_envio'] ?>">Editar</a>
                    <form action="/Todo_Expres/public/eliminar/envio" method="POST" style="display:inline"
                          onsubmit="return confirm('¿Seguro que quieres eliminar este registro?');">
                        <input type="hidden" name="id" value="<?= $envio['id_envio'] ?>">
                        <button type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php } else { ?>
    <p>No hay envios para mostrar</p>
<?php } ?>