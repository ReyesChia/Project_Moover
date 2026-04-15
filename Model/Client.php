<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

/**
 * Description of Client
 *
 * @author reyes
 */
class Client extends User{
    
    private $id_package;
    private $availabe_activities;
    
    public function __construct($id_package, $availabe_activities) {
        $this->id_package = $id_package;
        $this->availabe_activities = $availabe_activities;
    }
    public function getId_package() {
        return $this->id_package;
    }

    public function getAvailabe_activities() {
        return $this->availabe_activities;
    }

    public function setId_package($id_package): void {
        $this->id_package = $id_package;
    }

    public function setAvailabe_activities($availabe_activities): void {
        $this->availabe_activities = $availabe_activities;
    }


}
