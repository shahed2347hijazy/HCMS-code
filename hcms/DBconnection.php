
<?php
class DBConnection {
    private static $conn = null;

    public static function getConnection() {

        if (self::$conn == null) {
            $dsn = "mysql:host=localhost;dbname=hcms;charset=utf8";
            $user = "root";
            $pass = "";


            self::$conn = new PDO($dsn, $user, $pass);
            self::$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        return self::$conn;
    }
}
?>