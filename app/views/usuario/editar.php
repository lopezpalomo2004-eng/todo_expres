<h1>Actualizando Datos</h1>
<form action="/Todo_Expres/public/actualizar/usuario" method="POST">
    <input type="hidden" name="id_usuario" value="<?= $usuario->id_usuario ?>">

    <label for="nombre">Nombre</label>
    <input type="text" name="nombre" value="<?= $usuario->nombre ?>"><br>
    <label for="correo">Correo</label>
    <input type="text" name="correo" value="<?= $usuario->correo ?>"><br>
    <label for="contrasena">Contrasena</label>
    <input type="password" name="contrasena" value="<?= $usuario->contrasena ?>"><br>
    <label for="id_rol">Rol</label>
    <input type="text" name="id_rol" value="<?= $usuario->id_rol ?>"><br>

    <button type="submit">Guardar</button>
</form>