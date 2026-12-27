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


// Vérifier si le formulaire a été envoyé
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Récupérer les informations du formulaire
    $ville_depart = $_POST['ville_depart'];
    $ville_arrivee = $_POST['ville_arrivee'];
    $trip_date = $_POST['trip_date'];
    $trip_time = $_POST['trip_time'];
    $price = $_POST['price'];
    $seats_available = $_POST['seats_available'];

    // Récupérer l'identifiant du conducteur connecté
    $user_id = $_SESSION['user_id'];


    // Préparer la requête SQL pour ajouter le trajet
    $sql = "INSERT INTO trips
            (ville_depart, ville_arrivee, trip_date, trip_time, price, seats_available, user_id)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    // Associer les valeurs aux points d'interrogation
    $stmt->bind_param(
        "ssssdii",
        $ville_depart,
        $ville_arrivee,
        $trip_date,
        $trip_time,
        $price,
        $seats_available,
        $user_id
    );

    // Exécuter la requête
    $stmt->execute();

    echo "Trajet publié avec succès ";


}


?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Publier un trajet - CovoitGo</title>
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
        <h2>Publier un trajet</h2>

        <form method="POST">

            <div class="mb-3">
                <label>Ville de départ</label>
                <input type="text" name="ville_depart" class="form-control">
            </div>

            <div class="mb-3">
                <label>Ville d'arrivée</label>
                <input type="text" name="ville_arrivee" class="form-control">
            </div>

            <div class="mb-3">
                <label>Date du trajet</label>
                <input type="date" name="trip_date" class="form-control">
            </div>

            <div class="mb-3">
                <label>Heure du trajet</label>
                <input type="time" name="trip_time" class="form-control">
            </div>

            <div class="mb-3">
                <label>Prix (DH)</label>
                <input type="number" name="price" class="form-control">
            </div>

            <div class="mb-3">
                <label>Nombre de places</label>
                <input type="number" name="seats_available" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">
                Publier le trajet
            </button>

        </form>
    </div>

</body>
</html>
