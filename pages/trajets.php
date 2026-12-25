<?php
require_once '../config/database.php';

//recuperer tous ls trajets
$sql="SELECT * FROM trips";
$result=$conn->query($sql);

?>
<h1>Liste des trajets</h1>
<?php

while ($trip=$result->fetch_assoc()) {
    echo "<p>";
    echo $trip['ville_depart'] . "à";
    echo $trip['ville_arrivee'];
    echo " | prix: " . $trip['price'] . "DH";
    echo "</p>";
}
?>