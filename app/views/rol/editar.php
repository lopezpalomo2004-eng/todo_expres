<h1>Editar Rol</h1>

<form action="/Todo_Expres/public/actualizar/rol" method="POST">
    <input type="hidden" name="id_rol" value="<?= $rol->id_rol ?>">

    <label>Nombre del rol</label>
    <input type="text" name="nombre_rol" value="<?= $rol->nombre_rol ?>" required><br>

    <button type="submit">Actualizar</button>
</form>