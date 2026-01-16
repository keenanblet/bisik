<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bisik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">
<?php
require_once "config.php";
$pdo = new PDO('mysql:host=' . config::HOST . ';dbname=' . config::DBNAME ,  config::USER ,  config::PASSWORD);
$req = $pdo->prepare("SELECT * FROM choregraphie");
$req->execute();
$choregraphies = $req->fetchAll();

?>

<div class="container mt-5">

    <!-- Titre -->
    <div class="mb-4">
        <h1 class="fw-bold">Bisik</h1>
        <p class="text-muted">Bienvenue sur votre centre de chorégraphie</p>
    </div>

    <!-- Bouton action -->
    <div class="mb-3">
        <a href="CreationChorégraphie.php" class="btn btn-primary">
            + Ajouter une chorégraphie
        </a>
    </div>

    <!-- Tableau -->
    <div class="card shadow-sm">
        <div class="card-body p-0">

            <table class="table table-striped table-hover mb-0">
                <thead class="table-light">
                <tr>
                    <th>Description</th>
                    <th>Mouvement</th>
                    <th>Durée</th>
                    <th>Actions</th>
                </tr>
                </thead>

                <tbody>
                <?php
                foreach ($choregraphies as $choregraphy) {
                    ?>
                    <tr>
                        <td><?php echo $choregraphy["description"] ?></td>
                        <td><?php echo $choregraphy["mouvement"] ?></td>
                        <td><?php echo ($choregraphy["duree"])?></td>
                        <td>
                            <a href="modifierCollier.php?id=<?php echo $choregraphy["id"]?>" class="btn btn-primary"> Modifier</a>
                            <a href="supprimerCollier.php?id=<?php echo $choregraphy["id"]?>" class="btn btn-danger"> Supprimer</a>
                        </td>
                    </tr>
                    <?php
                }
                ?>


                </tbody>

            </table>

        </div>
    </div>

</div>

</body>
</html>
