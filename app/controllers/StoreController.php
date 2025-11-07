<?php

require_once '../app/models/ResourcesStore.php';



class StoreController {

    private $resourcesStoreModel;



    public function __construct() {

        $this->resourcesStoreModel = new ResourcesStore();

    }



    public function index() {

        $resources = $this->resourcesStoreModel->getAllResources();

        require '../app/views/storeList.php';

    }



    public function addResource($resourceName, $resourceDescription, $resourecPrice, $resourceQuantity) {

        $this->resourcesStoreModel->addResource($resourceName, $resourceDescription, $resourecPrice, $resourceQuantity);

        header('Location: ../public/home');

    }



    public function deleteResource($resourceId) {

        $this->resourcesStoreModel->deleteResource($resourceId);

        header('Location: ../public/home');

    }

    public function editResource($resourceId, $resourceName, $resourceDescription, $resourecPrice, $resourceQuantity) {

        $this->resourcesStoreModel->editResource($resourceId, $resourceName, $resourceDescription, $resourecPrice, $resourceQuantity);

        header('Location: ../public/home');

    }

}
