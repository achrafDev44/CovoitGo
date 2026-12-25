<?php

// recuperer les informations de connexion
$host = getenv('DB_HOST');
$dbname = getenv('MYSQL_DATABASE');
$username = getenv('MYSQL_USER');
$password = getenv('MYSQL_PASSWORD');

// creation la connexion avec sql
$conn= new mysqli($host,$username,$password,$dbname);

if ($conn->connect_error) {
    die("erreur de connexion : " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

?>

