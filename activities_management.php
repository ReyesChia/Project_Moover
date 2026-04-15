<?php

include 'connection.php';
include 'Model/Activity.php';

//Función que retorna un array de objetos Activity de la base de datos
function getActivities(){
    
    $mysqli = connection();
    $query = "SELECT id_activity, id_user, activity_name, category, description, "
            . "ubication, city_activity, date, time, image, total_quotas, available_quotas FROM activity";
    $result = $mysqli->query($query);
    if ($result->num_rows >0){
        $activities = array(); 
        while($row = $result->fetch_object()){

        $activity = new Activity();
        
        $activity->setId_activity($row->id_activity);
        $activity->setId_user($row->id_user);
        $activity->setActivity_name($row->activity_name);
        $activity->setCategory($row->category);
        $activity->setDescription($row->description);
        $activity->setUbication($row->ubication);
        $activity->setCity_activity($row->city_activity);
        $activity->setDate($row->date);
        $activity->setTime($row->time);
        $activity->setImage($row->image);
        $activity->setTotal_quotas($row->total_quotas);
        $activity->setAvailable_quotas($row->available_quotas);

        $activities[] = $activity;
        }
        return $activities;
    }
    
    disconnection($mysqli);
}

?>
