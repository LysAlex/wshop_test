<?php

require_once '../app/controllers/AuthController.php';

$controller = new AuthController();

if (isset($_POST['username']) && isset($_POST['password'])) {

    $controller->login($_POST['username'], $_POST['password']);
}
