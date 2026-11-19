<h1>Actualizando Datos</h1>
<form action="/Todo_Expres/public/actualizar/pago" method="POST">
    <input type="hidden" name="id_pago" value="<?= $pago->id_pago ?>">

    <label for="id_pedido">Pedido</label>
    <input type="text" name="id_pedido" value="<?= $pago->id_pedido ?>"><br>
    <label for="metodo_pago">Metodo de Pago</label>
    <input type="text" name="metodo_pago" value="<?= $pago->metodo_pago ?>"><br>
    <label for="monto">Monto</label>
    <input type="number" name="monto" value="<?= $pago->monto ?>"><br>
    <label for="fecha_pago">Fecha Pago</label>
    <input type="date" name="fecha_pago" value="<?= $pago->fecha_pago ?>"><br>

    <button type="submit">Guardar</button>
</form>