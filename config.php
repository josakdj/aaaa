<?php

session_start();

$user = "root";
$pass = "";
$server = "localhost";
$dbname = "perseritje";

try{
    $conn = new PDO("mysql:host=$server; dbname=$dbname", $user , $pass);
    echo "connected with sucesss";
    $sql = "CREATE TABLE users (
id INTEGER AUTO_INCREMENT PRIMARY KEY,
firstname VARCHAR(255) NOT NULL,
lastname VARCHAR(255) NOT NULL,
email VARCHAR(255))";

    $conn->exec($sql);
} catch(PDOException $e){
    echo "error" . $e->getMessage();
}


?>
