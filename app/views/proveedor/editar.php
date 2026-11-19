<h1>Editar Proveedor</h1>

<form action="/Todo_Expres/public/actualizar/proveedor" method="POST">
    <input type="hidden" name="id_proveedor" value="<?= $proveedor->id_proveedor ?>">

    <label>Nombre</label>
    <input type="text" name="nombre" value="<?= $proveedor->nombre ?>" required><br>

    <label>Teléfono</label>
    <input type="text" name="telefono" value="<?= $proveedor->telefono ?>"><br>

    <label>Correo</label>
    <input type="email" name="correo" value="<?= $proveedor->correo ?>"><br>

    <label>Dirección</label>
    <input type="text" name="direccion" value="<?= $proveedor->direccion ?>"><br>

    <button type="submit">Actualizar</button>
</form>