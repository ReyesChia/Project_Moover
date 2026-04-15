<?php
$message = $_GET['message'] ?? 'Operación completada';
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Redirigiendo...</title>
    <script>
        alert("<?php echo $message; ?>");
        window.location.href = "index.php";
    </script>
</head>
<body>
    <p>Redirigiendo...</p>
</body>
</html>
