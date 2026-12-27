<?php
//démarrer la session php
session_start();
// Connexion à la base de données
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD']=='POST') {
    $email=$_POST['email'];
    $password=$_POST['password'];
    // Rechercher l'utilisateur avec son email
    $sql = "SELECT * FROM users WHERE email = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("s", $email);

    $stmt->execute();
    // Récupérer le résultat
    $result = $stmt->get_result();
    // Vérifier si l'utilisateur existe
    if ($result->num_rows > 0) {
        // Récupérer les informations de l'utilisateur
        $user = $result->fetch_assoc();

        // Vérifier le mot de passe
        if (password_verify($password, $user['password'])) {
            // Enregistrer l'identifiant de l'utilisateur dans la session
            $_SESSION['user_id'] = $user['id'];
            
            echo "Connexion réussie !";

        } else {

            echo "Mot de passe incorrect.";

        }

    } else {

        echo "Email incorrect.";

    }
}

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Connexion - CovoitGo</title>

    <!-- Charger Bootstrap -->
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
            <a href="inscription.php" class="nav-link">Inscription</a>

        </div>

    </nav>

    <div class="container mt-5">

        <h2>Se connecter</h2>

        <form method="POST">

            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control">
            </div>

            <div class="mb-3">
                <label>Mot de passe</label>
                <input type="password" name="password" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">
                Se connecter
            </button>

        </form>

    </div>

</body>
</html>
