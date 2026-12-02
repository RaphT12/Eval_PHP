<?php

namespace Models;

use Exception;
use PDO;

class Coach extends Database{

    private $fullName;
    private $speciality;
    private $id;

    public function setFullName($values){
        if($values == ''){
            throw new Exception('veuillez entrer un nom');
        }
        $this->fullName = $values;
    }

    public function setspeciality($values){
        if($values == ''){
            throw new Exception('veuillez entrer une specialitée');
        }
        $this->speciality = $values;
    }

    public function setId($values){
        $this->id = $values;
    }

    function newCoach(){
        $sql = "INSERT INTO `coach` (`full_name`, `specialty`) VALUES (:full_name, :specialty)";
        $queryExecut = $this->db->prepare($sql);
        $queryExecut->execute([
            ':full_name' => $this->fullName,
            ':specialty' => $this->speciality
        ]);
    }

    function getAll(){
        $sql = "SELECT * FROM `coach`";
        $queryExecut = $this->db->prepare($sql);
        $queryExecut->execute();
        return $queryExecut->fetchAll();
    }

    function getById(){
        $sql = "SELECT * FROM `coach` WHERE `id` = :id";
        $queryExecut = $this->db->prepare($sql);
        $queryExecut->execute([':id' => $this->id]);
        return $queryExecut->fetch();
    }

    function UpdateById(){
        $sql = "UPDATE `coach` SET `full_name` = :full_name, `specialty` = :specialty WHERE `id` = :id";
        $queryExecut = $this->db->prepare($sql);
        $queryExecut->execute([
            ':full_name' => $this->fullName,
            ':specialty' => $this->speciality,
            ':id' => $this->id
        ]);

    }

}
