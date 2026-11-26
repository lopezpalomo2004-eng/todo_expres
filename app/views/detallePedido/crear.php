<h1>Crear Detalle de Pedido</h1>

<form action="/Todo_Expres/public/detallePedido" method="POST">
    <label>ID Pedido:</label>
    <input type="number" name="id_pedido" required><br>

    <label>ID Producto:</label>
    <input type="number" name="id_producto" required><br>

    <label>Cantidad:</label>
    <input type="number" name="cantidad" required><br>

    <label>Precio unitario:</label>
    <input type="number" step="0.01" name="precio_unitario" required><br>

    <label>Subtotal:</label>
    <input type="number" step="0.01" name="subtotal" required><br>

    <button type="submit">Guardar</button>
</form>