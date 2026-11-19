<h1>Listado de Usuarios</h1>

<?php if (!empty($usuarios)) { ?>
    <table border="2">
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Correo</th>
            <th>Teléfono</th>
            <th>Dirección</th>
            <th>Rol</th>
            <th>Acciones</th>
        </tr>

        <?php foreach ($usuarios as $usuario): ?>
            <tr>
                <td><?= $usuario["id_usuario"] ?></td>
                <td><?= $usuario["nombre"] ?></td>
                <td><?= $usuario["apellido"] ?></td>
                <td><?= $usuario["correo"] ?></td>
                <td><?= $usuario["telefono"] ?></td>
                <td><?= $usuario["direccion"] ?></td>
                <td><?= $usuario["rol"] ?></td>
                <td><a href="/Todo_Expres/public/editar/usuario?id=<?= $usuario['id_usuario'] ?>">Editar</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php } else { ?>
    <p>No hay usuarios para mostrar</p>
<?php } ?>