<!DOCTYPE html>
<?php 
include 'base.php';
?>

<?php startblock('head')?>
    <link rel="stylesheet" href="css/modal_style.css">
    <link rel="stylesheet" href="../css/style_client_form.css">
    <script src="../client_form_js.js"></script>
<?php endblock()?>

<?php startblock('header')?>
    <header>
        <img src="../img/logosinfondopequeno.png" alt="logo meemove"/>
        <button type="button" onclick="window.location.href='../index.php'">Volver a la página principal</button>
    </header>
<?php endblock()?>

<?php startblock('main')?>

<section id="hero" class="hero">
    <div id="hero_content" class="hero_content">
        <h1>El equipo de meemove te da la bienvenida</h1>
        <p>Regístrate para formar parte de nuestra gran comunidad</p>
    </div>
</section>

<section id="form_section" class="form_section">
    <form id="client_form" method="post" action="../client_form_php.php">
        <h2>Datos de usuario</h2>
        <label for="name">Nombre*</label>
        <input type="text" name="name" id="name" placeholder="Escribe aquí tu nombre" autofocus required>
        <span id="error_name" class="error_message"></span>
        <label for="last_name">Apellido</label>
        <input type="text" name="last_name" id="last_name" placeholder="Escribe aquí tu apellido">
        <span id="error_last_name" class="error_message"></span>
        <label for="email">Email*</label>
        <input type="email" name="email" id="email" placeholder="meemove@ejemplo.es" required>
        <span id="error_email" class="error_message"></span>
        <label for="password">Contraseña*</label>
        <input type="password" name="password" id="password" placeholder="Escribe aquí tu contraseña" required>
        <span id="error_password" class="error_message"></span>
        <label for="phone">Teléfono</label>
        <input type="tel" name="phone" id="phone" placeholder="Escribe aquí tu número de teléfono">
        <span id="error_phone" class="error_message"></span>  
        <button type="submit" id="save" disabled>Guardar y terminar</button>
    </form>
</section>
<?php endblock()?>
