
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'patientController.php';
require_once 'patient_Repository.php';
require_once 'DBConnection.php';

require_once 'patient.php';
require_once 'Validator.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $controller = new PatientController();
    $message = $controller->registerPatient($_POST);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register Patient</title>

</head>
<body>
    <h2>Register New Patient</h2>

    <?php if (isset($message)) echo "<p>$message</p>"; ?>

    <form method="post">
        Full Name:<br>
        <input type="text" name="full_name"><br><br>

        Gender:<br>
        <select name="gender">
            <option>Male</option>
            

            <option>Female</option>
        </select><br><br>

        Date of Birth:<br>
        <input type="date" name="date_of_birth"><br><br>

        Phone:<br>
        <input type="text" name="phone"><br><br>

        Address:<br>
        <textarea name="address"></textarea><br><br>

        <button type="submit">Save Patient</button>
    </form>
</body>
</html>
