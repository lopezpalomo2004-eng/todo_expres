<h1>Listado de Proveedores</h1>

<?php if (!empty($proveedores)) { ?>
    <table border='2'>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Telefono</th>
            <th>Correo</th>
            <th>Direccion</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($proveedores as $proveedor): ?>
            <tr>
                <td><?= $proveedor["id_proveedor"] ?></td>
                <td><?= $proveedor["nombre"] ?></td>
                <td><?= $proveedor["telefono"] ?></td>
                <td><?= $proveedor["correo"] ?></td>
                <td><?= $proveedor["direccion"] ?></td>
                <td><a href="/Todo_Expres/public/editar/proveedor?id=<?= $proveedor['id_proveedor'] ?>">Editar</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php } else { ?>
    <p>No hay proveedores para mostrar</p>
<?php } ?>