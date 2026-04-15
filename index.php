<?php 
    session_start();
    include 'views/base.php';
    include 'activities_management.php';
    $act = getActivities();
?>

<?php startblock('head')?>
    <link rel="stylesheet" href="../Project_moover/css/modal_style.css">
    <link rel="stylesheet" href="../Project_moover/css/styles_index.css">
    <script src="../Project_moover/client_log_script.js"></script>
    <script src="../Project_moover/index_activities.js"></script>
<?php endblock()?>

<?php startblock('main')?>
<?php
    if (isset($_SESSION['login_error'])) {
        echo '<script>alert("'.htmlspecialchars($_SESSION['login_error']).'");</script>';
        unset($_SESSION['login_error']);       
    }
?>
        <!--Modal para logueo-->
        <div id="logModal" class="modal" style="display: none;">
            <div class="modal_content">
                <span class="close" onclick="closeLogModal()">X</span>
                <h2>Iniciar sesión</h2>
                <form method="post" action="client_log.php">
                    <input type="text" name="email" id="modal_email" class="modal_input" placeholder="Escribe aquí tu email" required>
                    <span class="modal_error_message" id="modal_error_email"></span>
                    <input type="password" name="password" class="modal_input" placeholder="Escribe aquí tu contraseña" required>
                    <span class="modal_error_message"></span>
                    <p class="modal_link">Si aun no estás registrado <a class="modal_link" href="views/client_form.php">haz click aquí</a></p>
                    <button type="submit" class="open_session">Iniciar sesión</button>
                </form>
            </div>
        </div>
        
        <section id="hero" class="hero">
            <div id="hero_content" class="hero_content">
                <h1>Descubre y reserva las mejores clases deportivas</h1>
                <p>Conectamos a los mejores instructores con personas apasionadas con el deporte y el bienestar</p>
                <div id="hero_buttons" class="hero_buttons">
                    <button type="button" onclick="window.location.href='#next_activities'">Explorar actividades</button>
                    <button type="button" onclick="window.location.href='#pack_section'">Ver Packs</button>
                </div>
            </div>
        </section>
        
        <section id="popular_categories" class="popular_categories">
            <h2>Categorías populares</h2>
            <div id="categories" class="categories">
                <div class="categorie_card">
                    <img src="img/heart-icon.svg"/>
                    <h3>Yoga</h3>
                    <p>24 clases</p>
                </div>
                <div class="categorie_card">
                    <img src="img/weighs.svg"/>
                    <h3>Crossfit</h3>
                    <p>28 clases</p>
                </div>
                <div class="categorie_card">
                    <img src="img/martial-arts.svg"/>
                    <h3>Boxeo</h3>
                    <p>17 clases</p>
                </div>
                <div class="categorie_card">
                    <img src="img/pool.svg"/>
                    <h3>Acuáticas</h3>
                    <p>11 clases</p>
                </div>
            </div>
        </section>
        
        <section id="next_activities" class="next_activities">
            <h2>Próximas actividades</h2>
            <div id="next_activities_grid">
                <script>
                    window.activitiesData = <?php echo json_encode($act);?>;
                </script>
            </div>
            <button type="button" id="more_butoon" class="center_button" onclick="openLogModal()">Ver más actividades</button>   
        </section>
        
        <section id="pack_section" class="pack_section">
            <h2>Nuestros packs</h2>
            <p class="subtitle">Elige el pack que mejor se adapte a tus necesidades y comienza tu viaje hacia un estilo de vida más activo y saludable.</p>
            <div id="packs" class="packs">
                <div id="basic" class="pack_card">
                    <h3>Pack Básico</h3>
                    <p class="calling">Perfecto para principiantes</p>
                    <p class="price"><strong>46,99 </strong>€/mes</p>
                    <p class="info_pack">Disfruta de 4 actividades al mes</p> 
                    <button type="button" class="pack_button" onclick="openLogModal()">Elegir este plan</button>
                </div>
                <div id="plus" class="pack_card">
                    <!--añadir por algún lado "Opción más popular" y resaltar esta tarjeta-->
                    <h3>Pack Plus</h3>
                    <p class="calling">Nuestra mejor opción</p>
                    <p class="price"><strong>64,99 </strong>€/mes</p>
                    <p class="info_pack">Disfruta de 6 actividades al mes</p> 
                    <button type="button" id="button_pack_plus" class="lavender_button" onclick="openLogModal()">Elegir este plan</button>
                </div>
                <div id="premium" class="pack_card">
                    <h3>Pack Premium</h3>
                    <p class="calling">Para los más apasionados</p>
                    <p class="price"><strong>104,99 </strong>€/mes</p>
                    <p class="info_pack">Disfruta de 10 actividades al mes</p> 
                    <button type="button" class="pack_button" onclick="openLogModal()">Elegir este plan</button>
                </div>
            </div>
        </section>
                
        <section id="sign_up" class="sign_up">
            <h2>¿Listo para comenzar tu viaje fitness?</h2>
            <p class="subtitle">Únete a nuestra comunidad de personas apasionadas por el deporte y el bienestar</p>
            <button type="button" class="center_button" onclick="window.location.href='../Project_moover/views/client_form.php'">Regístrate ahora</button>
        </section>
        
        <section class="call_instructor" id="call_instructor">
            <h2>¿Eres instructor?</h2>
            <p class="subtitle">Date de alta hoy y llena tus clases</p>
            <button type="button" class="center_button" onclick="window.location.href='../Project_moover/views/instructor_form.php'">Regístrate ahora</button>
        </section>
        
<?php endblock()?> 
<?php startblock('footer_logo') ?>
    <img id="logo_footer" src="img/logosinfondopequeno.png" alt="logo meemove"/>
<?php endblock() ?>        

