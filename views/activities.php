<?php 
include '../session_check.php';
include 'base.php';
include '../activities_management.php';
$act=getActivities();
?>

<?php startblock('head')?>
    <link rel="stylesheet" href="../css/modal_style.css">
    <link rel="stylesheet" href="../css/styles_activities.css">
    <script src="../client_log_script.js"></script>
    <script src="../client_log_out_js.js"></script>
    <script src="../activities_management_js.js"></script>
    <script src="../book_activity.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/es.js"></script>
<?php endblock()?>     
    
<?php startblock('header')?>
    <header>
        <img src="../img/logosinfondopequeno.png" alt="logo meemove"/>
        <button type="button">Mi perfil</button>
        <button type="button" onclick="openLogOutModal()">Cerrar sesión</button>    
    </header>
<?php endblock()?> 

<?php startblock('main')?>
        <!--Modal para cerrar sesión-->
        <div id="logOutModal" class="modal" style="display: none;">
            <div class="modal_content">
                <span class="close" onclick="closeLogOutModal()">&times;</span>
                <p>¿Quieres cerrar tu sesión?</p>
                <button type="button" onclick="closeLogOutModal()">No</button>
                <button type="button" onclick="closeSession();closeLogOutModal()">Sí</button>
                </form>
            </div>
        </div>
    
        <section class="hero" id="hero">
            <div id="hero_content" class="hero_content">
                <h2 id="hero title">Descubre y reserva las mejores clases deportivas</h2>
                <p>Filtra por categoría, ciudad o fecha para encontrar la actividad perfecta para ti.</p>
            </div>
        </section>
        
        <section class="filter" id="filter">
            <form id="filter_form" class="filter_form" action="activities_filter.php" method="post">
                <div id="category>
                    <label for="categories">Categorías: </label>
                    <select id="categories" name="categories"> 
                    <script>
                        window.activitiesData = <?php echo json_encode($act);?> ;
                    </script>
                </select>
                </div>
                <div id="city">
                    <label for="cities">Ciudad: </label>
                    <select id="cities" name="cities">
                    <script>
                        window.activitiesData = <?php echo json_encode($act);?> ;
                    </script>
                    </select>
                </div>
                <div id="calendar_date">
                    <label for="calendar">Fecha: </label>
                    <input type="text" name="calendar" id="calendar" placeholder="Buscar por fecha">
                    <script>
                        window.flatpickrCalendar = flatpickr("#calendar", {dateFormat: "d/m/Y", minDate: "today", locale: "es"});
                    </script>
                </div>
                <button type="button" onclick="filterActivities()">Buscar actividades</button>
            </form>
        </section>

        <section id="activity_panel">
            <div id="activity_grid">
            <script>
               window.activitiesData = <?php echo json_encode($act);?> ;
            </script>
            </div>
        </section>
<?php endblock()?>

