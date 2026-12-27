<?php

require_once '../config/database.php';

// Vérifier si le formulaire aenvoyé
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    // Récupérer les informations du formulaire
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];

// Vérifier si un champ est vide
if (empty($name) || empty($email) || empty($phone) || empty($password)) {

    echo "Veuillez remplir tous les champs.";

}else {

    // Vérifier si l'email existe déjà
    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "Cet email existe déjà.";
    } else {
        echo "Cet email est disponible.";


        // Crypter le mot de passe avant de l'enregistrer
        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        // Préparer la requête pour ajouter un utilisateur
        $sql = "INSERT INTO users (name, email, phone, password)
                VALUES (?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);
        // Associer les valeurs aux points d'interrogation
        $stmt->bind_param("ssss", $name, $email, $phone, $password_hash);

        // Exécuter la requête pour enregistrer l'utilisateur
        $stmt->execute();

        echo "Inscription réussie !";

    }

    }
}

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Inscription - CovoitGo</title>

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

        <h2>Créer un compte</h2>

        <form method="POST">

            <div class="mb-3">
                <label>Nom</label>
                <input type="text" name="name" class="form-control">
            </div>

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control">
            </div>

            <div class="mb-3">
                <label>Téléphone</label>
                <input type="tel" name="phone" class="form-control">
            </div>

            <div class="mb-3">
                <label>Mot de passe</label>
                <input type="password" name="password" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">
                S'inscrire
            </button>

        </form>

    </div>

</body>
</html>