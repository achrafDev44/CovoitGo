*CovoitGo*

    Application web de covoiturage réalisée avec PHP, MySQLi, MySQL et Bootstrap. CovoitGo permet aux visiteurs de rechercher des trajets et aux utilisateurs inscrits de publier des trajets, réserver des places et gérer leurs réservations.

*Objectif du projet*

    L'objectif de CovoitGo est de mettre en relation des conducteurs qui proposent des trajets et des passagers qui souhaitent réserver des places.

*Technologies utilisées*

    - PHP : traitement des formulaires et logique de l'application.
    - MySQL : stockage des utilisateurs, trajets, réservations et avis.
    - MySQLi : connexion à la base de données et requêtes préparées.
    - HTML / CSS / Bootstrap : structure et mise en forme des pages.

*Structure principale du projet*

    CovoitGo/
├── assets/
│   └── css/
├── config/
│   └── database.php
├── pages/
│   ├── ajouter-trajet.php
│   ├── connexion.php
│   ├── deconnexion.php
│   ├── inscription.php
│   ├── laisser-avis.php
│   ├── mes-reservations.php
│   ├── mes-trajets.php
│   ├── reservations-recues.php
│   └── trajets.php
└── README.md

*Installation et lancement*

    1. Cloner le dépôt:

        git clone https://github.com/achrafDev44/CovoitGo.git
        cd CovoitGo

    2. Ouvrir l'application dans le navigateur:

        http://localhost:8080/pages/trajets.php

*Auteur*

    Achraf Ghani