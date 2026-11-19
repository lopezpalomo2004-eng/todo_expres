<form action="/Todo_Expres/public/pago" method="POST">

    <label>Pedido</label>
    <input type="text" name="id_pedido">

    <label>Metodo de Pago</label>
    <input type="text" name="metodo_pago">

    <label>Monto</label>
    <input type="number" name="monto">

    <label>Fecha Pago</label>
    <input type="date" name="fecha_pago">

    <button type="submit">Guardar</button>
</form>