<?php
include 'connection.php';

header('Content-Type: application/json');
session_start();

//Verifico método de solicitud
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405); // Método no permitido
    echo json_encode(['success' => false, 'message' => 'Método no permitido']);
    exit();
}

//Leo y decodifico el JSON que se recibe
$json_input = file_get_contents('php://input');
$data = json_decode($json_input, true);

//Valido datos recibidos
if (json_last_error() !== JSON_ERROR_NONE) {
    http_response_code(400); // Solicitud incorrecta
    echo json_encode(['success' => false, 'message' => 'JSON inválido: '.json_last_error_msg()]);
    exit();
}

//Si el dato del JSON está definido y no es null lo asigno a una variable 
$id_activity = $data ?? null; 

//Verifico que id_activity sea un número
if (!is_numeric($id_activity)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'ID de actividad debe ser numérico']);
    exit();
}

$mysqli = connection();
$mysqli->begin_transaction();
try{
    $sql = "SELECT available_quotas FROM activity WHERE id_activity = ?";

    $stmt = $mysqli->prepare($sql);
    $stmt->bind_param('i', $id_activity);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1){
        $row = $result->fetch_assoc();
        $available_quotas = $row['available_quotas'];

        if ($available_quotas > 0){
           $sql_insert_book = "INSERT INTO book (id_user, id_activity) VALUES (?, ?)";
           $stmt_insert_book = $mysqli->prepare($sql_insert_book);
           $stmt_insert_book->bind_param('ii', $_SESSION['id_user'], $id_activity); 

           if ($stmt_insert_book->execute()){
                $sql_update_quotas = "UPDATE activity SET available_quotas = available_quotas - 1 WHERE id_activity = ?";
                $stmt_update = $mysqli->prepare($sql_update_quotas);
                $stmt_update->bind_param('i', $id_activity);
                $stmt_update->execute();
                $stmt_update->close();

                echo json_encode([
                    'success' => true,
                    'message' => 'Reserva realizada con éxito',
                    'reload' => true
                ]);
           }else{
                echo json_encode([
                    'success' => false,
                    'message' => 'Error al realizar la reserva: '.$mysqli->error
                ]);
           }
        }else{
            echo json_encode([
                'success' => false,
                'message' => 'No hay plazas disponibles para esta actividad',
                'quotas_exhausted' => true
            ]);

        }
    }else{
        echo json_encode([
            'success' => false,
            'message' => 'La actividad no existe'
        ]);

    }
    $mysqli->commit();

    
} catch (Exception $e){
    $mysqli->rollback();
} finally {
    $stmt->close();
    $stmt_insert_book->close();
    $mysqli->close();
}






