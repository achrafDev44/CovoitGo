<?php

// Démarrer la session
session_start();

// Vérifier si le conducteur est connecté
if (!isset($_SESSION['user_id'])) {
    header('Location: connexion.php');
    exit();
}

// Connexion à la base de données
require_once '../config/database.php';

// Récupérer l'identifiant du conducteur connecté
$user_id = $_SESSION['user_id'];

// Vérifier si le formulaire de changement de statut a été envoyé
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Récupérer les informations du formulaire
    $reservation_id = (int) $_POST['reservation_id'];
    $status = $_POST['status'];

    // Vérifier que le statut est valide
    if ($status == "pending" || $status == "confirmed" || $status == "cancelled") {

        // Modifier uniquement une réservation de nos propres trajets
        $sql_update = "UPDATE reservations
                       SET status = ?
                       WHERE id = ?
                       AND trip_id IN (
                           SELECT id FROM trips WHERE user_id = ?
                       )";

        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("sii", $status, $reservation_id, $user_id);
        $stmt_update->execute();

        // Recharger la page
        header('Location: reservations-recues.php');
        exit();
    }
}

// Récupérer les réservations de ses trajets
$sql = "SELECT reservations.id,
               reservations.seats_booked,
               reservations.status,
               users.name,
               trips.ville_depart,
               trips.ville_arrivee,
               trips.trip_date
        FROM reservations
        INNER JOIN trips ON reservations.trip_id = trips.id
        INNER JOIN users ON reservations.user_id = users.id
        WHERE trips.user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Réservations reçues - CovoitGo</title>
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

        <h2>Réservations reçues</h2>

        <?php if ($result->num_rows > 0): ?>

            <table class="table table-bordered mt-3">

                <thead>
                    <tr>
                        <th>Passager</th>
                        <th>Départ</th>
                        <th>Arrivée</th>
                        <th>Date</th>
                        <th>Places réservées</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php while ($reservation = $result->fetch_assoc()): ?>

                        <tr>
                            <td><?= htmlspecialchars($reservation['name']) ?></td>
                            <td><?= htmlspecialchars($reservation['ville_depart']) ?></td>
                            <td><?= htmlspecialchars($reservation['ville_arrivee']) ?></td>
                            <td><?= htmlspecialchars($reservation['trip_date']) ?></td>
                            <td><?= $reservation['seats_booked'] ?></td>
                            <td><?= htmlspecialchars($reservation['status']) ?></td>
                            <td>
                                <form method="POST">

                                    <input type="hidden" name="reservation_id"
                                        value="<?= $reservation['id'] ?>">

                                    <select name="status" class="form-select mb-2">
                                            <option value="pending">En attente</option>
                                            <option value="confirmed">Confirmée</option>
                                            <option value="cancelled">Annulée</option>
                                    </select>

                                    <button type="submit" class="btn btn-primary btn-sm">
                                        Modifier le statut
                                    </button>

                                </form>
                            </td>
                        </tr>

                    <?php endwhile; ?>
                </tbody>

            </table>

        <?php else: ?>

            <p>Aucune réservation reçue pour le moment</p>

        <?php endif; ?>

    </div>

</body>
</html>