<?php

// Démarrer la session
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {

    // envoyer automatiquement le visiteur vers la page de connexion
    header('Location: connexion.php');
    exit();

}

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Mon profil - CovoitGo</title>
</head>

<body>

    <h1>Bienvenue dans votre profil !</h1>

</body>

</html>