<h1>Listado de Categorias</h1>

<?php if (!empty($categorias)) { ?>
    <table border="2">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Descripción</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($categorias as $categoria): ?>
            <tr>
                <td><?= $categoria["id_categoria"] ?></td>
                <td><?= $categoria["nombre"] ?></td>
                <td><?= $categoria["descripcion"] ?></td>
                <td>
                    <a href="/Todo_Expres/public/editar/categoria?id=<?= $categoria['id_categoria'] ?>">Editar</a>
                    <form action="/Todo_Expres/public/eliminar/categoria" method="POST" style="display:inline"
                          onsubmit="return confirm('¿Seguro que quieres eliminar este registro?');">
                        <input type="hidden" name="id" value="<?= $categoria['id_categoria'] ?>">
                        <button type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php } else { ?>
    <p>No hay categorias para mostrar</p>
<?php } ?>