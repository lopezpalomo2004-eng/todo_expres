<h1>Actualizando Datos</h1>
<form action="/Todo_Expres/public/actualizar/pedido" method="POST">
    <input type="hidden" name="id_pedido" value="<?= $pedido->id_pedido ?>">

    <label for="id_usuario">Usuario</label>
    <input type="text" name="id_usuario" value="<?= $pedido->id_usuario ?>"><br>
    <label for="fecha">Fecha</label>
    <input type="date" name="fecha" value="<?= $pedido->fecha ?>"><br>
    <label for="estado">Estado</label>
    <input type="text" name="estado" value="<?= $pedido->estado ?>"><br>
    <label for="total">Total</label>
    <input type="number" name="total" value="<?= $pedido->total ?>"><br>

    <button type="submit">Guardar</button>
</form>