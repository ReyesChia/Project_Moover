<?php
session_start();
include 'connection.php';

if (isset($_POST["email"])&& isset($_POST["password"])){
    
    $email = $_POST['email'];
    $password = hash('sha256', $_POST["password"]);
    
    $mysqli = connection();
    $sql = "SELECT email FROM user WHERE email = ?";
    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1){
        $query = "SELECT password, id_user, user_type, name FROM user WHERE email = ?";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        
        if ($password == $user['password']){
            session_start();
            $_SESSION['id_user'] = $user['id_user'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['user_type'] = $user['user_type'];
            $_SESSION['logged_in'] = true;
            
            session_regenerate_id(true);
            
            header("Location: views/activities.php");
            exit();
        }else{
            $_SESSION['login_error'] = 'Contraseña incorrecta';
            header("Location: index.php");
            exit();
        }
        $stmt->close();
        $mysqli->close();
    }else{            
        $_SESSION['login_error'] = 'El email no existe';
        header("Location: index.php");
        exit();
    }
}

?>


