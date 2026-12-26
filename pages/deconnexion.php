<?php

// Démarrer la session
session_start();

// supprimer la session de l'utilisateur
session_destroy();

header('Location: connexion.php');
exit();

?>