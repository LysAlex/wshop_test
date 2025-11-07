<?php

require_once '../app/models/Users.php';

class AuthController {

    private $userModel;

    public function __construct() {

        $this->userModel = new Users();

    }

    public function index() {

        header('Location: ../public/login');

    }

    public function login($username, $password) {

        $user = $this->userModel->authenticate($username, $password);

        if ($user) {

            $_SESSION['user'] = $user;

            header('Location: ../public/home');

        } else {

            header('Location: ../public/login?error=invalid_credentials');

        }

    }


    public function logout() {

        session_destroy();

        header('Location: ../public/login');

    }

}