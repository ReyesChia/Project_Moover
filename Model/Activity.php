<?php

class Activity implements JsonSerializable {
    
            private $id_activity;
            private $id_user;
            private $activity_name;
            private $category; 
            private $description;
            private $ubication;
            private $city_activity;
            private $date; 
            private $time;
            private $image;
            private $total_quotas;
            private $available_quotas;

            public function getId_activity() {
                return $this->id_activity;
            }

            public function getId_user() {
                return $this->id_user;
            }

            public function getActivity_name() {
                return $this->activity_name;
            }

            public function getCategory() {
                return $this->category;
            }

            public function getDescription() {
                return $this->description;
            }

            public function getUbication() {
                return $this->ubication;
            }

            public function getCity_activity() {
                return $this->city_activity;
            }

            public function getDate() {
                return $this->date;
            }

            public function getTime() {
                return $this->time;
            }

            public function getImage() {
                return $this->image;
            }

            public function getTotal_quotas() {
                return $this->total_quotas;
            }

            public function getAvailable_quotas() {
                return $this->available_quotas;
            }

            public function setId_activity($id_activity): void {
                $this->id_activity = $id_activity;
            }

            public function setId_user($id_user): void {
                $this->id_user = $id_user;
            }

            public function setActivity_name($activity_name): void {
                $this->activity_name = $activity_name;
            }

            public function setCategory($category): void {
                $this->category = $category;
            }

            public function setDescription($description): void {
                $this->description = $description;
            }

            public function setUbication($ubication): void {
                $this->ubication = $ubication;
            }

            public function setCity_activity($city_activity): void {
                $this->city_activity = $city_activity;
            }

            public function setDate($date): void {
                $this->date = $date;
            }

            public function setTime($time): void {
                $this->time = $time;
            }

            public function setImage($image): void {
                $this->image = $image;
            }

            public function setTotal_quotas($total_quotas): void {
                $this->total_quotas = $total_quotas;
            }

            public function setAvailable_quotas($available_quotas): void {
                $this->available_quotas = $available_quotas;
            }

            
            
            
            public function __construct() {

            }
            
            public function jsonSerialize(): array {
                return [
                    'id_activity'=> $this->id_activity,
                    'activity_name'=> $this->activity_name,
                    'category' => $this->category,
                    'description' => $this->description,
                    'ubication' => $this->ubication,
                    'city_activity' => $this->city_activity,
                    'date' => $this->date,
                    'time' => $this->time,
                    'image' => $this->image,
                    'available_quotas' => $this->available_quotas
                ];
            }

}
