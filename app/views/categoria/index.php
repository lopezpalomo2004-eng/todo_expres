<h1>Listado de Categorias</h1>

<?php if (!empty($categorias)) { ?>
    <table border='2'>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($categorias as $categoria): ?>
            <tr>
                <td><?= $categoria["id_categoria"] ?></td>
                <td><?= $categoria["nombre"] ?></td>
                <td><a href="/Todo_Expres/public/editar/categoria?id=<?= $categoria['id_categoria'] ?>">Editar</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php } else { ?>
    <p>No hay categorias para mostrar</p>
<?php } ?>