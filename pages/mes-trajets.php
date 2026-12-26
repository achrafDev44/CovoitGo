<?php

// Démarrer la session
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit();
}

// Connexion à la base de données
require_once '../config/database.php';

// Récupérer l'identifiant du conducteur connecté
$user_id = $_SESSION['user_id'];

// Récupérer uniquement ses trajets
$sql = "SELECT * FROM trips WHERE user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes trajets - CovoitGo</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body>

    <div class="container mt-5">

        <h2>Mes trajets</h2>

        <?php
        // Vérifier si le conducteur possède des trajets
        if ($result->num_rows > 0) {
        ?>

            <table class="table table-bordered mt-3">
                <thead>
                    <tr>
                        <th>Départ</th>
                        <th>Arrivée</th>
                        <th>Date</th>
                        <th>Heure</th>
                        <th>Prix</th>
                        <th>Places</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    // Parcourir les trajets récupérés
                    while ($trip = $result->fetch_assoc()) {
                    ?>

                        <tr>
                            <td><?php echo htmlspecialchars($trip['ville_depart']); ?></td>
                            <td><?php echo htmlspecialchars($trip['ville_arrivee']); ?></td>
                            <td><?php echo htmlspecialchars($trip['trip_date']); ?></td>
                            <td><?php echo htmlspecialchars($trip['trip_time']); ?></td>
                            <td><?php echo $trip['price']; ?> DH</td>
                            <td><?php echo $trip['seats_available']; ?></td>
                            <td>
                                <button type="button" class="btn btn-warning btn-sm">
                                    Modifier
                                </button>

                                <button type="button" class="btn btn-danger btn-sm">
                                    Supprimer
                                </button>
                            </td>
                        </tr>

                    <?php
                    }
                    ?>

                </tbody>
            </table>

        <?php
        } else {
            // Afficher un message si aucun trajet
            echo "Aucun trajet publié pour le moment.";
        }
        ?>

    </div>

</body>
</html>