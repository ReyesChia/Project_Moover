<?php
function connection() {
   $mysqli = new mysqli("localhost", "foc", "F0m3nt0Ocupacional", "meemove");
   if ($mysqli->connect_error){
       echo 'Error al conectar con la base de datos';
       echo $mysqli->error;
   } else {
       return $mysqli;
   }
}
function disconnection($mysqli) {
   $mysqli->close();
}
?>


