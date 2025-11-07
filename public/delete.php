<?php

require_once '../app/controllers/StoreController.php';

$controller = new StoreController();

if (isset($_GET['id'])) {

$controller->deleteResource($_GET['id']);

}