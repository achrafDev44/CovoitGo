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
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <!-- Navbar CovoitGo -->
    <nav class="navbar navbar-expand-lg navbar-light bg-light px-4">

        <a href="../assets/index.html" class="navbar-brand">
            <strong>CovoitGo</strong>
        </a>

        <div class="navbar-nav ms-auto">

            <a href="../assets/index.html" class="nav-link">Accueil</a>

            <a href="trajets.php" class="nav-link">Trajets</a>

            <a href="ajouter-trajet.php" class="nav-link">Publier un trajet</a>

            <a href="connexion.php" class="nav-link">Connexion</a>

        </div>

    </nav>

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