<?php

// app/models/ResourcesStore.php

class ResourcesStore {

private $db;


public function __construct() {

$this->db = new PDO('mysql:host=localhost;dbname=api_store', 'root', '');

}


public function getAllResources() {

$query = $this->db->prepare("SELECT * FROM resources_store");

$query->execute();

return $query->fetchAll(PDO::FETCH_ASSOC);

}



public function addResource($resourceName, $resourceDescription, $resourecPrice, $resourceQuantity) {

$query = $this->db->prepare("INSERT INTO resources_store (name, description, price, quantity, create_date) VALUES (:name, :description, :price, :quantity, :createDate)");

$query->bindParam(':name', $resourceName);
$query->bindParam(':description', $resourceDescription);
$query->bindParam(':price', $resourecPrice);
$query->bindParam(':quantity', $resourceQuantity);
$query->bindParam(':createDate', date("Y-m-d H:i:s"));
$query->execute();

}

public function deleteResource($resourceId) {

$query = $this->db->prepare("DELETE FROM resources_store WHERE id = :id");

$query->bindParam(':id', $resourceId);

$query->execute();

}

public function editResource($resourceId, $resourceName, $resourceDescription, $resourecPrice, $resourceQuantity) {

$query = $this->db->prepare("UPDATE resources_store SET name=:name, description=:description, price=:price, quantity=:quantity, update_date=:updateDate where id=:id");

$query->bindParam(':id', $resourceId);
$query->bindParam(':name', $resourceName);
$query->bindParam(':description', $resourceDescription);
$query->bindParam(':price', $resourecPrice);
$query->bindParam(':quantity', $resourceQuantity);
$query->bindParam(':updateDate', date("Y-m-d H:i:s"));
$query->execute();

}


}