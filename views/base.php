<?php
require_once 'ti.php';
?>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Meemove</title>
        <link rel="icon" href="../img/logosinfondopequeno.png" type="image/png">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
        <?php emptyblock('head')?>
   </head>
   <body>
       <?php startblock('header')?> 
        <header>
            <img src="img/logosinfondopequeno.png" alt="logo meemove"/>
            <nav>
                <a href="#next_activities">Actividades</a>
                <a href="#pack_section">Packs</a> 
                <a href="#call_instructor">Instructores</a> 
            </nav>
            <div id="headers_buttons" class="header_buttons">
                <button type="button" onclick="openLogModal()">Iniciar sesión</button>
                <button type="button" class="lavender_button" onclick="window.location.href='../Project_moover/views/client_form.php'">Registrarse</button>
            </div>
        </header>
        <?php endblock()?> 
       
        <?php startblock('main') ?>
        <?php endblock() ?>
       
        <footer>
            <div class="footer" id="footer">
                <div class="info_footer" id="info_footer">
                    <?php startblock('footer_logo') ?>
                    <img id="logo_footer" src="../img/logosinfondopequeno.png" alt="logo meemove"/>
                    <?php endblock() ?>
                    <h4>Meemove</h4>
                    <p>Tu plataforma para descubrir y reservar las mejores clases deportivas con los mejores instructores de tu zona.</p>
                </div>
                <div class="links_footer" id="links_footer">
                    <h4>Enlaces rápidos</h4>
                    <a class="link_footer" href="#next_activities">Actividades</a>
                    <a class="link_footer" href="#pack_section">Packs</a>
                    <a class="link_footer" href="#call_instructor">Instructores</a> 
                </div>
            </div>
            <div class="end">
                <p>Web realizada por Reyes Chía López</p>
            </div>
            
        </footer>
    </body>
</html>
