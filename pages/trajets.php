<?php
require_once '../config/database.php';

//recuperer tous ls trajets
$sql="SELECT * FROM trips";
$result=$conn->query($sql);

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
        <p>class="text-center">Aucun trajet</p>

<?php endif; ?>   