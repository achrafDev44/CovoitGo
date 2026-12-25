<?php
require_once '../config/database.php';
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

<!-- Formulaire de recherche des trajets -->
<form method="GET" action="trajets.php" class="mb-5">

    <div class="row g-3">

        <!-- Ville de départ -->
        <div class="col-md-5">
            <input type="text" name="ville_depart"
                   class="form-control"
                   placeholder="Ville de départ">
        </div>

        <!-- Ville d'arrivée -->
        <div class="col-md-5">
            <input type="text" name="ville_arrivee"
                   class="form-control"
                   placeholder="Ville d'arrivée">
        </div>

        <!-- Bouton rechercher -->
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">
                Rechercher
            </button>
        </div>

    </div>

</form>

    <link rel="stylesheet" href="../assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

    <div class="container py-5">

        <h1 class="text-center mb-5">Liste des trajets</h1>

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