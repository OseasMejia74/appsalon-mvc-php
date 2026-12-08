<div class="campo">
    <label for="nombre">Nombre</label>
    <input 
        id="nombre"
        name="nombre"
        type="text"
        placeholder="Nombre Servicio"
        value="<?php echo $servicio->nombre; ?>"
    >
</div>

<div class="campo">
    <label for="precio">Precio</label>
    <input 
        id="precio"
        name="precio"
        type="number"
        placeholder="Precio Servicio"
        value="<?php echo $servicio->precio; ?>"
    >
</div>