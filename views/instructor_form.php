<!DOCTYPE html>
<?php 
include 'base.php';
?>

<?php startblock('head')?>
    <link rel="stylesheet" href="../css/style_instructor_form.css">
    <script src="../instructor_form_js.js"></script>
<?php endblock()?>

<?php startblock('header')?>
    <header>
        <img src="../img/logosinfondopequeno.png" alt="logo meemove"/>
        <button type="button" onclick="window.location.href='../Project_moover/index.php'">Volver a la página principal</button>
    </header>
<?php endblock()?>

<?php startblock('main')?>

<section id="hero" class="hero">
    <div id="hero_content" class="hero_content">
        <h1 id="hero title">El equipo de meemove te da la bienvenida</h1>
        <p>Estas a sólo tres pasos de formar parte de nuestra gran comunidad</p>
    </div>
</section>

<section id="form_section" class="form_section">
    <form id="instructor_form" method="post" action="../instructor_form_php.php" enctype="multipart/form-data">
        <div id="step1" class="form_step">
            <h2>Paso 1 de 3: Información básica</h2>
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
            <button type="button" id="step1_next" disabled>Siguiente</button>
        </div> 
        <div id="step2" class="form_step" style="display: none">
            <h2>Paso 2 de 3: Contrato</h2>
            <p>Necesitamos que leas atentamente el siguiente contrato. En él encontrarás información de tus derechos y obligaciones al ofertar tus clases desde Meemove</p>
            <img src="../contract/contract.jpg" alt="contrato">
            <div id="input_check">  
                <input type="checkbox" name="check_contract" id="check_contract">
                <label id="label_check" for="check_contract">Acepto los términos del contrato</label>
            </div>
            <div class="buttons_check">
                <button type="button" id="step2_back">Anterior</button>
                <button type="button" id="step2_next" disabled>Siguiente</button>
            </div>
        </div>
        <div id="step3" class="form_step" style="display: none">
            <h2>Paso 3 de 3: Tu perfil</h2>
            <p>Esta información será pública y todos podrán verla.</p>
            <p>¿Tienes un logo de empresa? Puedes dejarlo aquí</p>
            <input type="file" name="logo" id="logo" accept="image/*">
            <p>¿Tienes un centro deportivo propio en el que impartir tus actividades?</p>
            <label for="center_name">Nombre de tu centro deportivo</label>
            <input type="text" name="center_name" id="center_name">
            <label for="address_center">Dirección de tu centro deportivo</label>
            <input type="text" name="address_center" id="address">
            <label for="city_center">Ciudad</label>
            <input type="text" name="city_center" id="city_center">
            <div class="buttons_check">
                <button type="button" id="step3_back">Anterior</button>
                <button type="submit" id="save">Guardar y terminar</button>
            </div>
        </div>
    </form>
</section>
<?php endblock()?>
     
