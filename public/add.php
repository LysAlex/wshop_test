<?php

require_once '../app/controllers/StoreController.php';

$controller = new StoreController();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['resourceName'])) {

    $controller->addResource($_POST['resourceName'], $_POST['resourceDescription'], $_POST['resourcePrice'], $_POST['resourceQuantity']);
}
