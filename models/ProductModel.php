
<?php

class Products {

    public static function createProduct($conn, $data) {
        $product_name = $data['product_name'];
        $price = $data['price'];
        $description = $data['description'];

        $query = "INSERT INTO products (product_name, price, description) VALUES ('$product_name', '$price', '$description')";

        return mysqli_query($conn, $query);
    }

    public static function readAllProducts($conn) {
        $query = "SELECT * FROM products";

        $result = mysqli_query($conn, $query);

        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    public static function readProductById($conn, $id) {
        $query = "SELECT * FROM products WHERE id = $id";
        $result = mysqli_query($conn, $query);

        return mysqli_fetch_assoc($result);
    }

    public static function updateProduct($conn, $data) {
        $product_name = $data['product_name'];
        $price = $data['price'];
        $description = $data['description'];
        $id = $data['id'];

        $query = "UPDATE products SET product_name = '$product_name', price = '$price', description = '$description' WHERE id = $id";

        return mysqli_query($conn, $query);
    }

    public static function deleteProduct($conn, $id) {
        $query = "DELETE FROM products WHERE id = $id";

        return mysqli_query($conn, $query);
    }
}





?>