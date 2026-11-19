<h1>Editar Detalle de Pedido</h1>

<form action="/Todo_Expres/public/actualizar/detallePedido" method="POST">
    <input type="hidden" name="id_detalle" value="<?= $detallePedido->id_detalle ?>">

    <label>ID Pedido:</label>
    <input type="number" name="id_pedido" value="<?= $detallePedido->id_pedido ?>" required><br>

    <label>ID Producto:</label>
    <input type="number" name="id_producto" value="<?= $detallePedido->id_producto ?>" required><br>

    <label>Cantidad:</label>
    <input type="number" name="cantidad" value="<?= $detallePedido->cantidad ?>" required><br>

    <label>Precio unitario:</label>
    <input type="number" step="0.01" name="precio_unitario" value="<?= $detallePedido->precio_unitario ?>" required><br>

    <label>Subtotal:</label>
    <input type="number" step="0.01" name="subtotal" value="<?= $detallePedido->subtotal ?>" required><br>

    <button type="submit">Actualizar</button>
</form>