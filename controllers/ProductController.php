<?php

require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../models/ProductModel.php";

class ProductController {

    public function createProduct () {
        global $conn;

        $message = "";

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $success = Products::createProduct($conn, $_POST);

            header("Location: /final-practice/routes/web.php?page=register");
            exit();

            if ($success) {
                $message = "Product Created Successfully!";
            } else {
                $message = "Product Creation Failed!";
            }
        }
        require_once __DIR__ . "/../views/register.php";
    }

    public function readAllProducts () {
        global $conn;

        $products = Products::readAllProducts($conn);

        require_once __DIR__ . "/../views/products.php";
    }

    public function updateProduct () {
        global $conn;

        $message = "";

        $id = $_GET['id'] ?? 1;
        $product = Products::readProductById($conn, $id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $success = Products::updateProduct($conn, $_POST);

            header("Location: /final-practice/routes/web.php?page=register");
            exit();

            if ($success) {
                $message = "Product Updated Successfully!";
            } else {
                $message = "Product Update Failed!";
            }
        }
        require_once __DIR__ . "/../views/update.php";
    }

    public function deleteProduct () {
        global $conn;

        $id = $_GET['id'] ?? null;


        if (id) {
            Products::deleteProduct($conn, $id);
        }

        header("Location: /final-practice/routes/web.php?page=products");
        exit();
    }

}



?>