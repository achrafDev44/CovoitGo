<?php

// Démarrer la session
session_start();

// Vérifier si le passager est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit();
}

// Connexion à la base de données
require_once '../config/database.php';

// Récupérer l'identifiant du passager connecté
$user_id = $_SESSION['user_id'];

// Récupérer ses réservations et les informations des trajets
$sql = "SELECT reservations.seats_booked,
            reservations.status,
            trips.ville_depart,
            trips.ville_arrivee,
            trips.trip_date,
            trips.trip_time
        FROM reservations
        INNER JOIN trips ON reservations.trip_id = trips.id
        WHERE reservations.user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mes réservations - CovoitGo</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
</head>
<body>

    <div class="container mt-5">

        <h2>Mes réservations</h2>

        <?php if ($result->num_rows > 0): ?>

            <table class="table table-bordered mt-3">

                <thead>
                    <tr>
                        <th>Départ</th>
                        <th>Arrivée</th>
                        <th>Date</th>
                        <th>Heure</th>
                        <th>Places réservées</th>
                        <th>Statut</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($reservation = $result->fetch_assoc()): ?>

                        <tr>
                            <td><?= htmlspecialchars($reservation['ville_depart']) ?></td>
                            <td><?= htmlspecialchars($reservation['ville_arrivee']) ?></td>
                            <td><?= htmlspecialchars($reservation['trip_date']) ?></td>
                            <td><?= htmlspecialchars($reservation['trip_time']) ?></td>
                            <td><?= $reservation['seats_booked'] ?></td>
                            <td><?= htmlspecialchars($reservation['status']) ?></td>
                        </tr>

                    <?php endwhile; ?>
                </tbody>

            </table>

        <?php else: ?>

            <p>Aucune réservation pour le moment.</p>

        <?php endif; ?>

    </div>

</body>
</html>