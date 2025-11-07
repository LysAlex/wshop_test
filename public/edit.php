<?php

require_once '../app/controllers/StoreController.php';

$controller = new StoreController();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['id'])) {
    $controller->editResource($_GET['id'], $_POST['resourceName'], $_POST['resourceDescription'], $_POST['resourcePrice'], $_POST['resourceQuantity']);
}