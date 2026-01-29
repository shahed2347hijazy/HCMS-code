
<?php
class Patient {
    private $id;
    private $fullName;
    private $gender;
    private $dateOfBirth;
    private $phone;

    private $address;

    public function __construct($id, $fullName, $gender, $dateOfBirth, $phone, $address) {
        $this->id = $id;
        $this->fullName = $fullName;
        $this->gender = $gender;

        $this->dateOfBirth = $dateOfBirth;
        $this->phone = $phone;
        $this->address = $address;
    }


    public function getId() { return $this->id; }
    public function getFullName() { return $this->fullName; }
    public function getGender() { return $this->gender; }
    public function getDateOfBirth() { return $this->dateOfBirth; }
    public function getPhone() { return $this->phone; }
    public function getAddress() { return $this->address; }

    public function setId($id) { $this->id = $id; }
    public function setFullName($fullName) { $this->fullName = $fullName; }
    public function setGender($gender) { $this->gender = $gender; }
    public function setDateOfBirth($dateOfBirth) { $this->dateOfBirth = $dateOfBirth; }
    public function setPhone($phone

) { $this->phone = $phone; }
    public function setAddress($address) { $this->address = $address; }
}
?>