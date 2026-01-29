<?php

class AuthController {

    private $userRepo;

    public function __construct() {
        $this->userRepo = new UserRepository();
    }

    public function login($username, $password) {
        $user = $this->userRepo->findByUsername($username);

        if (!$user) {
            return "User not found";
        }

        if (!SecurityHelper::verifyPassword($password, $user['password'])) {
            return "Wrong password";
        }


        SessionManager::start();
        SessionManager::set("user_id", $user['id']);
        

SessionManager::set("role", $user['role']);

        return "success";
    }
}

?>