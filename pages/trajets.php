<?php

session_start();

require_once '../config/database.php';

// Vérifier si le formulaire de réservation a été envoyé
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Vérifier si l'utilisateur est connecté
    if (!isset($_SESSION['user_id'])) {

        echo "Vous devez vous connecter pour réserver.";

    } else {

        // Récupérer les identifiants
        $trip_id = $_POST['trip_id'];
        $user_id = $_SESSION['user_id'];

        // Récupérer le conducteur du trajet
        $sql_trip = "SELECT user_id, seats_available FROM trips WHERE id = ?";
        $stmt_trip = $conn->prepare($sql_trip);
        $stmt_trip->bind_param("i", $trip_id);
        $stmt_trip->execute();

        $result_trip = $stmt_trip->get_result();

        // Vérifier si le trajet existe
        if ($result_trip->num_rows > 0) {

            $trip = $result_trip->fetch_assoc();

            // Vérifier que l'utilisateur n'est pas le conducteur
           if ($trip['user_id'] == $user_id) {

    echo "Vous ne pouvez pas réserver votre propre trajet.";

} else {

    // Récupérer le nombre de places déjà réservées
    $sql_reservations = "SELECT COALESCE(SUM(seats_booked), 0) AS total_reserved
        FROM reservations
        WHERE trip_id = ? AND status != 'cancelled'";

    $stmt_reservations = $conn->prepare($sql_reservations);
    $stmt_reservations->bind_param("i", $trip_id);
    $stmt_reservations->execute();

    $result_reservations = $stmt_reservations->get_result();
    $reservation = $result_reservations->fetch_assoc();

    // Calculer les places restantes
    $places_restantes = $trip['seats_available'] - $reservation['total_reserved'];

    // Récupérer le nombre de places demandé
    $seats_booked = (int) $_POST['seats_booked'];

    // Vérifier le nombre demandé
    if ($seats_booked < 1) {
        echo "Choisissez au moins une place.";
    } elseif ($seats_booked > $places_restantes) {
        echo "il ne reste pas  des places";
    } else {

    // Préparer l'ajout de la réservation
    $sql_insert = "INSERT INTO reservations
                    (user_id, trip_id, status, seats_booked)
                   VALUES (?, ?, ?, ?)";

    $stmt_insert = $conn->prepare($sql_insert);

    // Définir le statut initial
    $status = "pending";

    // Associer les valeurs à la requête
    $stmt_insert->bind_param(
        "iisi",
        $user_id,
        $trip_id,
        $status,
        $seats_booked
    );

    // Enregistrer la réservation
    $stmt_insert->execute();

    echo "Réservation enregistrée avec succès ";
}

}

        } else {

            echo "Trajet introuvable.";

        }
    }
}
// Récupérer la ville de départ
$ville_depart = "";
if (isset($_GET['ville_depart'])) {
    $ville_depart = $_GET['ville_depart'];
}

// Récupérer la ville d'arrivée
$ville_arrivee = "";
if (isset($_GET['ville_arrivee'])) {
    $ville_arrivee = $_GET['ville_arrivee'];
}

//recuperer tous ls trajets
$sql="SELECT * FROM trips 
      WHERE ville_depart LIKE ?
      AND ville_arrivee LIKE ?";

$stmt= $conn->prepare($sql);

//ajouter les valeurs recherchees
$depart = "%" . $ville_depart . "%";
$arrivee = "%" . $ville_arrivee . "%";

$stmt->bind_param("ss",$depart,$arrivee);

//exécuter la requette
$stmt->execute();

$result = $stmt->get_result();






?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Liste des trajets - CovoitGo</title>

    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body>

    <div class="container py-5">

        <h1 class="text-center mb-5">Liste des trajets</h1>

        <!-- Formulaire de recherche -->
        <form method="GET" action="trajets.php" class="mb-5">

            <div class="row g-3">

                <div class="col-md-5">
                    <input type="text" name="ville_depart"
                           class="form-control"
                           placeholder="Ville de départ">
                </div>

                <div class="col-md-5">
                    <input type="text" name="ville_arrivee"
                           class="form-control"
                           placeholder="Ville d'arrivée">
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        Rechercher
                    </button>
                </div>

            </div>
        </form>

        <!-- Afficher les trajets -->
        <?php if ($result->num_rows > 0): ?>

            <div class="row g-4">

                <?php while ($trip = $result->fetch_assoc()): ?>

                    <div class="col-md-6 col-lg-4">

                        <div class="card h-100">

                            <div class="card-body">

                                <h4>
                                    <?= htmlspecialchars($trip['ville_depart']) ?>
                                    ->
                                    <?= htmlspecialchars($trip['ville_arrivee']) ?>
                                </h4>

                                <p class="text-primary fw-bold">
                                    <?= htmlspecialchars($trip['price']) ?> DH
                                </p>

                                <!-- Formulaire pour réserver des places -->
                                <form method="POST">

                                    <!-- Envoyer l'identifiant du trajet -->
                                    <input type="hidden" name="trip_id"
                                        value="<?= $trip['id'] ?>">

                                    <div class="mb-3">
                                        <label>Nombre de places</label>
                                        <input type="number" name="seats_booked"
                                             class="form-control" min="1" required>
                                    </div>

                                    <button type="submit" class="btn btn-success">
                                         Réserver
                                    </button>

                                </form>

                            </div>
                        </div>
                    </div>

                <?php endwhile; ?>

            </div>

        <?php else: ?>

            <p class="text-center">Aucun trajet</p>

        <?php endif; ?>

    </div>

</body>
</html>  

<?php if ($result->num_rows >0): ?>
    <div class="row g-4">
        <?php while ($trip = $result->fetch_assoc()): ?>
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 ">
                    <div class="card-body">
                        <!--afficher les villes du trajets -->
                        <h4>
                            <?= htmlspecialchars($trip['ville_depart']) ?>
                            ->
                            <?= htmlspecialchars($trip['ville_arrivee']) ?>
                        </h4>
                        <!--afficher le prix-->
                        <p class="text-primary fw-bold">
                            <?= htmlspecialchars($trip['price']) ?> DH
                        </p>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>    
    </div>
<?php else: ?>
        <p class="text-center">Aucun trajet</p>

<?php endif; ?>   