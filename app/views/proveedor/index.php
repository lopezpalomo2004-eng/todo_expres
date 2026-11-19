<h1>Listado de Proveedores</h1>

<?php if (!empty($proveedores)) { ?>
    <table border="2">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Teléfono</th>
            <th>Correo</th>
            <th>Dirección</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($proveedores as $proveedor): ?>
            <tr>
                <td><?= $proveedor["id_proveedor"] ?></td>
                <td><?= $proveedor["nombre"] ?></td>
                <td><?= $proveedor["telefono"] ?></td>
                <td><?= $proveedor["correo"] ?></td>
                <td><?= $proveedor["direccion"] ?></td>
                <td>
                    <a href="/Todo_Expres/public/editar/proveedor?id=<?= $proveedor['id_proveedor'] ?>">Editar</a>
                    <form action="/Todo_Expres/public/eliminar/proveedor" method="POST" style="display:inline"
                          onsubmit="return confirm('¿Seguro que quieres eliminar este registro?');">
                        <input type="hidden" name="id" value="<?= $proveedor['id_proveedor'] ?>">
                        <button type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php } else { ?>
    <p>No hay proveedores para mostrar</p>
<?php } ?>