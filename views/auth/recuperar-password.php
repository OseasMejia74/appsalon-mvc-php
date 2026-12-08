<h1 class="nombre-pagina">Recuperar Password</h1>
<p class="descripcion-pagina">Coloca tu nuevo password a continuación</p>

<?php include_once __DIR__ . '/../templates/alertas.php'; ?>

<?php if($error) return null; ?>
<form class="formulario" method="POST"> <!-- no le ponemos el action para que lo envie a la misma direccion y no se pierda el token -->
    <div class="campo">
        <label for="password">Password</label>
        <input 
            id="password"
            name="password"
            type="password"
            placeholder="Tu Nuevo Password"
        >
    </div>

    <input class="boton" type="submit" value="Guardar Nuevo Password">
</form>

<div class="acciones">
    <a href="/">¿Ya tienes una cuenta? Inicia Sesión</a>
    <a href="/crear-cuenta">¿Aún no tienes una cuenta? Crear una</a>
</div>