<h1 class="nombre-pagina">Crear Cuenta</h1>
<p class="descripcion-pagina">Llena el siguiente formulario para crear una cuenta</p>

<?php 
    include_once __DIR__ . '/../templates/alertas.php';
?>

<form class="formulario" method="POST" action="/crear-cuenta">
    <div class="campo">
        <label for="nombre">Nombre</label>
        <input 
            id="nombre"
            name="nombre"
            type="text"
            placeholder="Tu Nombre"
            value = "<?php echo s($usuario->nombre); ?>"
        >
    </div>
    
    <div class="campo">
        <label for="apellido">Apellido</label>
        <input 
            id="apellido"
            name="apellido"
            type="text"
            placeholder="Tu Apellido"
            value = "<?php echo s($usuario->apellido); ?>"
        >
    </div>

    <div class="campo">
        <label for="telefono">Teléfono</label>
        <input 
            id="telefono"
            name="telefono"
            type="tel"
            placeholder="Tu Teléfono"
            value = "<?php echo s($usuario->telefono); ?>"
        >
    </div>

    <div class="campo">
        <label for="email">Email</label>
        <input 
            id="email"
            name="email"
            type="email"
            placeholder="Tu E-mail"
            value = "<?php echo s($usuario->email); ?>"
        >
    </div>

    <div class="campo">
        <label for="password">Password</label>
        <input 
            id="password"
            name="password"
            type="password"
            placeholder="Tu Password"
        >
    </div>

    <input class="boton" type="submit" value="Crear Cuenta">
</form>

<div class="acciones">
    <a href="/">¿Ya tienes una cuenta? Inicia Sesión</a>
</div>