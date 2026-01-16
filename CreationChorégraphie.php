<?php
session_start();

$token = rand(0, 1000000);
$_SESSION['token'] = $token;

// Partie Ajout son

if (!isset($_SESSION['sons'])) { /* Permet d'avoir ua moins une card qui s'affiche au démarrage */
    // 1 son par défaut au chargement de la page
    $_SESSION['sons'] = [['volume' => '']];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') { /* Permet de sauvegarder quand j'appuie pour ajouter ou supprimer une card*/
    if (isset($_POST['volume'])) {
        $_SESSION['sons'] = [];
        foreach ($_POST['volume'] as $v) {
            $_SESSION['sons'][] = ['volume' => $v];
        }
    }
}

if (isset($_POST['add_son'])) { /* Ajout d'un son dans un tableau*/
    $_SESSION['sons'][] = ['volume' => ''];
}

if (isset($_POST['delete_son'])) { /* Supprime le son + re index quand ca supprime : array_values*/
    $i = (int)$_POST['delete_son'];
    unset($_SESSION['sons'][$i]);
    $_SESSION['sons'] = array_values($_SESSION['sons']);
}


// Partie affichage ecran (idem ci-dessus)
if (!isset($_SESSION['affichages'])) {
    $_SESSION['affichages'] = [
            [
                    'texte' => '',
                    'duree' => ''
            ]
    ];
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {  // REQUEST_METHOD : façon dont la page est appelé
    if (isset($_POST['description'], $_POST['duree_description'])) {

        $_SESSION['affichages'] = [];

        foreach ($_POST['description'] as $i => $texte) {
            $_SESSION['affichages'][] = [
                    'texte' => $texte,
                    'duree' => $_POST['duree_description'][$i] ?? ''
            ];
        }
    }
}

if (isset($_POST['add_affich'])) {
    $_SESSION['affichages'][] = [
            'texte' => '',
            'duree' => ''
    ];
}

if (isset($_POST['delete_affich'])) {
    $i = (int)$_POST['delete_affich'];
    unset($_SESSION['affichages'][$i]);
    $_SESSION['affichages'] = array_values($_SESSION['affichages']);
}

//partie mouvement

if (!isset($_SESSION['mouvements'])) {
    $_SESSION['mouvements'] = [
            [
                    'angle' => '',
                    'vitesse' => ''
            ]
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['angle'], $_POST['duree_mouvement'])) {

        $_SESSION['mouvements'] = [];

        foreach ($_POST['angle'] as $i => $angle) {
            $_SESSION['mouvements'][] = [
                    'angle' => $angle,
                    'vitesse' => $_POST['duree_mouvement'][$i] ?? ''
            ];
        }
    }
}

if (isset($_POST['add_mouvement'])) {
    $_SESSION['mouvements'][] = [
            'angle' => '',
            'vitesse' => ''
    ];
}

if (isset($_POST['delete_mouvement'])) {
    $i = (int)$_POST['delete_mouvement'];
    unset($_SESSION['mouvements'][$i]);
    $_SESSION['mouvements'] = array_values($_SESSION['mouvements']);
}


include_once "config.php";

$pdo = new PDO(
        'mysql:host=' . config::HOST . ';dbname=' . config::DBNAME,
        config::USER,
        config::PASSWORD
);

$req = $pdo->prepare("SELECT * FROM choregraphie");
$req->execute();
$collier = $req->fetchAll();
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <!-- GROSSE CARD -->
            <div class="card">
                <div class="card-header">Ajouter une chorégraphie</div>
                <div class="card-body">
                    <div class="btn-group">
                        <!-- BOUTON AJOUT -->
                        <form method="post" class="mb-3 me-2">
                            <button type="submit" name="add_son" class="btn btn-secondary">
                                + Ajouter un son
                            </button>
                        </form>
                        <form method="post" class="mb-3 me-2">
                            <button type="submit" name="add_affich" class="btn btn-secondary">
                                + Ajouter un affichage
                            </button>
                        </form>
                        <form method="post" class="mb-3 me-2">
                            <button type="submit" name="add_mouvement" class="btn btn-secondary">
                                + Ajouter un mouvement
                            </button>
                        </form>
                    </div>


                    <!-- PETITE CARD 1 -->
                    <?php foreach ($_SESSION['sons'] as $i => $son): ?>
                        <div class="card mb-3">
                            <!-- BOUTON SUPPRIMER -->
                            <form method="post" class="position-absolute top-0 end-0 m-2">
                                <button type="submit" name="delete_son" value="<?= $i ?>"
                                        class="btn btn-sm btn-outline-danger">
                                    ✕
                                </button>
                            </form>

                            <div class="card-header">Son MP3 n°<?= $i + 1 ?></div>
                            <div class="card-body">
                                <div class="dropdown">
                                    <button class="btn btn-secondary dropdown-toggle" type="button"
                                            data-bs-toggle="dropdown" aria-expanded="false">
                                        Choisissez un son
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item" href="#">Action</a></li>
                                        <li><a class="dropdown-item" href="#">Another action</a></li>
                                        <li><a class="dropdown-item" href="#">Something else here</a></li>
                                    </ul>
                                </div>
                                <div class="row align-items-center">
                                    <div class="col-auto">
                                        <label for="range1" class="form-label">Volume</label>
                                    </div>
                                    <div class="col">
                                        <input type="range" class="form-range" id="range1">
                                    </div>
                                </div>
                                <button class="btn btn-primary">Ecouter</button>
                            </div> <!-- fin de la body -->
                        </div>
                    <?php endforeach; ?>

                    <!-- PETITE CARD 2 -->
                    <?php foreach ($_SESSION['affichages'] as $i => $aff): ?>
                        <div class="card mb-3">
                            <!-- BOUTON SUPPRIMER -->
                            <form method="post" class="position-absolute top-0 end-0 m-2">
                                <button type="submit" name="delete_affich" value="<?= $i ?>"
                                        class="btn btn-sm btn-outline-danger">
                                    ✕
                                </button>
                            </form>
                            <div class="card-header">Affichage écran n°<?= $i + 1 ?></div>
                            <div class="card-body">
                                <input
                                        class="form-control"
                                        type="text"
                                        placeholder="Saisissez votre texte"
                                        name="description"
                                >
                                <div class="input-group mt-3">
                                            <span class="input-group-text">
                                                Durée
                                            </span>
                                    <input type="text" class="form-control" placeholder="en ms"
                                           name="duree_description">
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

                    <!-- PETITE CARD 3 -->
                    <?php foreach ($_SESSION['mouvements'] as $i => $mouv): ?>
                        <div class="card mb-3">
                            <form method="post" class="position-absolute top-0 end-0 m-2">
                                <button type="submit" name="delete_mouvement" value="<?= $i ?>"
                                        class="btn btn-sm btn-outline-danger">
                                    ✕
                                </button>
                            </form>
                            <div class="card-header">Mouvement n°<?= $i + 1 ?></div>
                            <div class="card-body">
                                <div class="input-group mt-3">
                                            <span class="input-group-text">
                                                Angle (0-180)
                                            </span>
                                    <input type="text" class="form-control" name="angle">
                                </div>
                                <div class="input-group mt-3">
                                            <span class="input-group-text">
                                                Vitesse (ms)
                                            </span>
                                    <input type="text" class="form-control" name="duree_mouvement">
                                </div>


                            </div>
                        </div>
                    <?php endforeach; ?>

                    <!-- ACTIONS -->
                    <form method="post" action="actions/insertChoregraphie.php">
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <input type="submit" class="btn btn-primary" value="OK">
                        </div>
                        <input type="hidden" name="token" value="<?php echo $token; ?>">
                    </form>
                </div>
            </div>

        </div>


    </div>
</div>

