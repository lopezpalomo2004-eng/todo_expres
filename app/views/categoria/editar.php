<h1>Editar Categoria</h1>

<form action="/Todo_Expres/public/actualizar/categoria" method="POST">
    <input type="hidden" name="id_categoria" value="<?= $categoria->id_categoria ?>">

    <label>Nombre</label>
    <input type="text" name="nombre" value="<?= $categoria->nombre ?>" required><br>

    <label>Descripción</label>
    <input type="text" name="descripcion" value="<?= $categoria->descripcion ?>"><br>

    <button type="submit">Actualizar</button>
</form>