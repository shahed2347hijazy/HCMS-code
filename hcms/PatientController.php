<?php

class PatientController {

    private $repo;

    public function __construct() {
        $this->repo = new 

PatientRepository();
    }

    public function registerPatient($data) {

        if (!

Validator::required($data['full_name'])) {
            return "Name required";
        }

        $patient = new Patient(

            null,
            $data['full_name'],
            $data['gender'],
            $data['date_of_birth'],
            

$data['phone'],
            $data['address']
        );

        $this->repo->save($patient);
        return "Patient 

registered successfully";
    }
}

?>