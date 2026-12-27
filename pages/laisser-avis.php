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

// Récupérer l'identifiant du trajet depuis l'URL
$trip_id = "";

if (isset($_GET['trip_id'])) {
    $trip_id = $_GET['trip_id'];
}

// Vérifier si le formulaire a été envoyé
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Récupérer les identifiants
    $trip_id = (int) $_POST['trip_id'];
    $user_id = $_SESSION['user_id'];

    // Vérifier la réservation, son statut et la date du trajet
    $sql = "SELECT reservations.id
            FROM reservations
            INNER JOIN trips ON reservations.trip_id = trips.id
            WHERE reservations.user_id = ?
            AND reservations.trip_id = ?
            AND reservations.status = 'confirmed'
            AND trips.trip_date < CURDATE()";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $user_id, $trip_id);
    $stmt->execute();

    $result_review = $stmt->get_result();

    if ($result_review->num_rows > 0) {

        // Récupérer la note et le commentaire
        $rating = (int) $_POST['rating'];
        $comment = $_POST['comment'];

        // Vérifier que la note est entre 1 et 5
        if ($rating >= 1 && $rating <= 5) {

            // Enregistrer l'avis dans la base de données
            $sql_insert = "INSERT INTO reviews (user_id, trip_id, rating, comment)
                        VALUES (?, ?, ?, ?)";

            $stmt_insert = $conn->prepare($sql_insert);
            $stmt_insert->bind_param("iiis", $user_id, $trip_id, $rating, $comment);
            $stmt_insert->execute();

            echo "Avis enregistré avec succès ";

        } else {
            echo "La note doit être entre 1 et 5.";
        }

} else {
    echo "Vous devez avoir une réservation confirmée et le trajet doit etre passé.";
}
}

// Récupérer tous les avis de ce trajet
$sql_reviews = "SELECT reviews.rating, reviews.comment, users.name
                FROM reviews
                INNER JOIN users ON reviews.user_id = users.id
                WHERE reviews.trip_id = ?";

$stmt_reviews = $conn->prepare($sql_reviews);
$stmt_reviews->bind_param("i", $trip_id);
$stmt_reviews->execute();

$reviews_result = $stmt_reviews->get_result();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Laisser un avis - CovoitGo</title>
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

        <h2>Laisser un avis</h2>

        <form method="POST">

            <!-- Envoyer l'identifiant du trajet -->
            <input type="hidden" name="trip_id"
                   value="<?= htmlspecialchars($trip_id) ?>">

            <!-- Note de 1 à 5 -->
            <div class="mb-3">
                <label>Votre note (de 1 à 5)</label>
                <input type="number" name="rating"
                       class="form-control"
                       min="1" max="5" required>
            </div>

            <!-- Commentaire -->
            <div class="mb-3">
                <label>Votre commentaire</label>
                <textarea name="comment"
                          class="form-control"
                          rows="4" required></textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Envoyer mon avis
            </button>
        </form>
        <!-- Afficher les avis du trajet -->
        <h3 class="mt-5">Avis des passagers</h3>

        <?php if ($reviews_result->num_rows > 0): ?>

            <?php while ($review = $reviews_result->fetch_assoc()): ?>

                <div class="card mb-3">
                    <div class="card-body">

                        <h5><?= htmlspecialchars($review['name']) ?></h5>

                        <p>
                          Note : <?= htmlspecialchars($review['rating']) ?>/5
                        </p>

                        <p>
                          <?= htmlspecialchars($review['comment']) ?>
                        </p>

                    </div>
                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p>Aucun avis pour le moment.</p>

        <?php endif; ?>

    </div>

</body>
</html>