<?php

require_once "../controllers/ProductController.php";

$controller = new ProductController();

$page = $_GET['page'] ?? 'index';

if ($page === 'register') {
    $controller->createProduct();
} else if ($page === 'products') {
    $controller->readAllProducts();  
} else if ($page === 'update') {
    $controller->updateProduct();
} else if ($page === 'delete') {
    $controller->deleteProduct();   
} else {
    echo "404 Page not found!";
}


?>