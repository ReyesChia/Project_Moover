<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

/**
 * Description of Instructor
 *
 * @author reyes
 */
class Instructor extends User {
  
    private $company_name;
    private $logo;
    
    public function __construct($company_name, $logo) {
        $this->company_name = $company_name;
        $this->logo = $logo;
    }
    public function getCompany_name() {
        return $this->company_name;
    }

    public function getLogo() {
        return $this->logo;
    }

    public function setCompany_name($company_name): void {
        $this->company_name = $company_name;
    }

    public function setLogo($logo): void {
        $this->logo = $logo;
    }


}
