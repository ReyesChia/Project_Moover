<?php
include 'connection.php';
header('Content-Type: application/json');

   
    try{
        $emaildata = $_POST['email'] ?? '';
        $sql = "SELECT COUNT(*) as total FROM user WHERE email = ?";
        $mysqli = connection();
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("s", $emaildata);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        if ($row['total'] > 0){
            echo json_encode(['valid' => false, 'message' => 'No se puede utilizar este email porque ya está registrado']);
        } else {
            echo json_encode(['valid' => true]);
        }

    } catch (Exception $ex) {
        http_response_code(500);
        echo "Error en el servidor: " . $ex->getMessage();
    }


try{
    if (isset($_POST["name"])&& isset($_POST["password"]) && isset($_POST["email"])){
        $name = $_POST["name"];
        $last_name = $_POST["last_name"];
        $email = $_POST["email"];
        $password = hash('sha256', $_POST["password"]);
        $phone = $_POST["phone"];
        $user_type = "client";

        $sql = "INSERT INTO user (user_type, name, last_name, password, phone, email) VALUES (?, ?, ?, ?, ?, ?)";
        $mysqli = connection();
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("ssssss", $user_type, $name, $last_name, $password, $phone, $email);
        if ($stmt->execute()){
        // Redirigir a una página intermedia con mensaje como parámetro GET
               $mensaje = urlencode('Tus datos se han guardado correctamente');
                header("Location: info_result.php?message=$mensaje");
                exit();
        }else{
            $mensaje = urlencode('Error al insertar usuario');
            header("Location: info_result.php?message=$mensaje");
            exit();
        }
    }
}catch (mysqli_sql_exception $ex){
        header("Location: ../Project_moover/views/instructor_form.php");    
}
?>

