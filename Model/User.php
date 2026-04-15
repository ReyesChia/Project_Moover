<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/PHPClass.php to edit this template
 */

/**
 * Description of User
 *
 * @author reyes
 */
class User {
    private $id_user;
    private $name;
    private $last_name;
    private $password;
    private $phone;
    private $email;
    private $city;
    private $province;
    private $country;
    
    public function __construct($id_user, $name, $last_name, $password, $phone, $email, $city, $province, $country) {
        $this->id_user = $id_user;
        $this->name = $name;
        $this->last_name = $last_name;
        $this->password = $password;
        $this->phone = $phone;
        $this->email = $email;
        $this->city = $city;
        $this->province = $province;
        $this->country = $country;
    }
    
    public function getId_user() {
        return $this->id_user;
    }

    public function getName() {
        return $this->name;
    }

    public function getLast_name() {
        return $this->last_name;
    }

    public function getPassword() {
        return $this->password;
    }

    public function getPhone() {
        return $this->phone;
    }

    public function getEmail() {
        return $this->email;
    }

    public function getCity() {
        return $this->city;
    }

    public function getProvince() {
        return $this->province;
    }

    public function getCountry() {
        return $this->country;
    }

    public function setId_user($id_user): void {
        $this->id_user = $id_user;
    }

    public function setName($name): void {
        $this->name = $name;
    }

    public function setLast_name($last_name): void {
        $this->last_name = $last_name;
    }

    public function setPassword($password): void {
        $this->password = $password;
    }

    public function setPhone($phone): void {
        $this->phone = $phone;
    }

    public function setEmail($email): void {
        $this->email = $email;
    }

    public function setCity($city): void {
        $this->city = $city;
    }

    public function setProvince($province): void {
        $this->province = $province;
    }

    public function setCountry($country): void {
        $this->country = $country;
    }
    
}
