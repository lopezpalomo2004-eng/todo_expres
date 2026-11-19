<h1>Listado de Roles</h1>

<?php if (!empty($roles)) { ?>
    <table border="2">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($roles as $rol): ?>
            <tr>
                <td><?= $rol["id_rol"] ?></td>
                <td><?= $rol["nombre_rol"] ?></td>
                <td>
                    <a href="/Todo_Expres/public/editar/rol?id=<?= $rol['id_rol'] ?>">Editar</a>
                    <form action="/Todo_Expres/public/eliminar/rol" method="POST" style="display:inline"
                          onsubmit="return confirm('¿Seguro que quieres eliminar este registro?');">
                        <input type="hidden" name="id" value="<?= $rol['id_rol'] ?>">
                        <button type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php } else { ?>
    <p>No hay roles para mostrar</p>
<?php } ?>