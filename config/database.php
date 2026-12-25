<?php

// recuperer les informations de connexion
$host = getenv('DB_HOST');
$dbname = getenv('MYSQL_DATABASE');
$username = getenv('MYSQL_USER');
$password = getenv('MYSQL_PASSWORD');


//activer la gestion ds erreeurs mysqli
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    // creer la connexion avc mysql
    $conn=new mysqli($host,$username,$password,$dbname);
    
    $conn->set_charset("utf8mb4");
} catch(mysqli_sql_exception $e) {
    die("erreur de connxion : " . $e->getMessagee());
}

?>

