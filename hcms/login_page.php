
<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'Authcontroller.php';
require_once 'userRepository.php';
require_once 'DBConnection.php';
require_once 'SessionManager.php';


require_once 'SecurityHelper.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $controller = new AuthController();
    $result = $controller->login($_POST['username'], $_POST['password']);

    if ($result == "success") {
        header("Location: 

dashboard.php");
        exit;
    } else {
        $error = $result;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>
    <h2>HCMS Login</h2>


    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form method="post">

        Username:<br>
        <input type="text" name="username"><br><br>

        Password:<br>

        <input type="password" name="password"><br><br>

        <button type="submit">Login</button>
    </form>

</body>
</html>
