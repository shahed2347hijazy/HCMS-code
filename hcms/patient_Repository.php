<?php

class PatientRepository {

    public function save($patient) {
        $conn = DBConnection::getConnection();


        $stmt = $conn->prepare(
            "INSERT INTO patients(full_name, gender, date_of_birth, phone, address)

             VALUES (?, ?, ?, ?, ?)"
        );

        return $stmt->execute([
            $patient->getFullName(),
            $patient->getGender(),
            $patient->getDateOfBirth(),
            $patient->getPhone(),
            $patient->getAddress()
        ]);
    }

}

?>