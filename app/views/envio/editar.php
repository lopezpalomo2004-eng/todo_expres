<h1>Actualizando Datos</h1>
<form action="/Todo_Expres/public/actualizar/envio" method="POST">
    <input type="hidden" name="id_envio" value="<?= $envio->id_envio ?>">

    <label for="id_pedido">Pedido</label>
    <input type="text" name="id_pedido" value="<?= $envio->id_pedido ?>"><br>
    <label for="direccion">Direccion</label>
    <input type="text" name="direccion" value="<?= $envio->direccion_envio ?>"><br>
    <label for="fecha_envio">Fecha Envio</label>
    <input type="date" name="fecha_envio" value="<?= substr($envio->fecha_envio, 0, 10) ?>"><br>
    <label for="estado">Estado</label>
    <input type="text" name="estado" value="<?= $envio->estado ?>"><br>

    <button type="submit">Guardar</button>
</form>