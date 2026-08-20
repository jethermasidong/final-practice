<?php

$host = "localhost";
$user = "root";
$password = "";
$database = "practice_database";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Database Connection Error" . mysqli_connect_error());
} else {
    echo "Database Connected Successfully!";
}



?>