<h1>Crear Proveedor</h1>

<form action="/Todo_Expres/public/proveedor" method="POST">
    <label>Nombre</label>
    <input type="text" name="nombre" required><br>

    <label>Teléfono</label>
    <input type="text" name="telefono"><br>

    <label>Correo</label>
    <input type="email" name="correo"><br>

    <label>Dirección</label>
    <input type="text" name="direccion"><br>

    <button type="submit">Guardar</button>
</form>