<?php
include 'connection.php';
   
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
            echo json_encode(['valido' => false, 'mensaje' => 'No se puede utilizar este email porque ya está registrado']);
        } else {
            echo json_encode(['valido' => true]);
        }

    } catch (Exception $ex) {
        http_response_code(500);
        echo "Error en el servidor: " . $ex->getMessage();
    }

    try{
    if (isset($_POST["name"])&& isset($_POST["password"]) && isset($_POST["email"]) && isset($_POST["check_contract"])){
        $name = $_POST["name"];
        $last_name = $_POST["last_name"];
        $email = $_POST["email"];
        $password = hash('sha256', $_POST["password"]);
        $phone = $_POST["phone"];
        $user_type = "instructor";
        
        $center_name = $_POST["center_name"];
        $addres_center = $_POST["address_center"];
        $city_center = $_POST["city_center"];
        
        $sql = "INSERT INTO user (user_type, name, last_name, password, phone, email) VALUES (?, ?, ?, ?, ?, ?)"; 
        $mysqli = connection();
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param("ssssss", $user_type, $name, $last_name, $password, $phone, $email);
        if ($stmt->execute()){
            $sql_search = "SELECT id_user FROM user WHERE email = ?";
            $stmt_search = $mysqli->prepare($sql_search);
            $stmt_search->bind_param("s", $email);
            if ($stmt_search->execute()){
                $result = $stmt_search->get_result();
                if ($result->num_rows == 1){
                    $id_user_assoc = $result->fetch_assoc();
                    $id_user = $id_user_assoc['id_user'];
                    $sql_instructor = "INSERT INTO instructor (id_user, center_name, address_center, city_center) VALUES (?, ?, ?, ?)";
                    $stmt_insert = $mysqli->prepare($sql_instructor);
                    $stmt_insert->bind_param("isss", $id_user, $center_name, $addres_center, $city_center);
                    if ($stmt_insert->execute()){
                            $mensaje = urlencode('Tus datos se han guardado correctamente');
                            header("Location: info_result.php?message=$mensaje");
                            exit();
                    }else{
                        echo 'Error al insertar en la tabla instructor' . $stmt_insert->error;
                    }
                }else{
                    echo 'ID de usuario no encontrado';
                }
            }else{
                echo 'Fallo en la sentencia de búsqueda';
            }
        }else{
            echo 'Error al insertar usuario';
        }
    }
}catch (mysqli_sql_exception $ex){
    echo '$ex';
}
    if (isset($stmt)) $stmt->close();
        if (isset($stmt_search)) $stmt_search->close();

    if (isset($stmt_instructor)) $stmt_instructor->close();
    $mysqli->close();

?>