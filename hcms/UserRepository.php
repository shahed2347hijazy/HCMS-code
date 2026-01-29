<?php
class UserRepository {

    public function findByUsername($username) {
        $conn = DBConnection::getConnection();

        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>