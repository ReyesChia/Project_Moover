<?php
session_start();
function verifySession() {
    
    if ($_SESSION['logged_in'] !== true ) {
        session_unset();
        session_destroy();
        $_SESSION['login_error'] = 'Por favor inicie sesión para acceder a esta página';
        header("Location: ../index.php");
        exit();
    }
}
verifySession();
?>

