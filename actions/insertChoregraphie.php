<?php
session_start();
$tokenServeur = $_SESSION['token'];
$tokenRecu = filter_input(INPUT_POST, 'token', FILTER_DEFAULT);
// On récupère les données du post

if($tokenRecu != $tokenServeur){
    die('erreur');
}

$id = filter_input(INPUT_POST, 'id', FILTER_DEFAULT);
$description= filter_input(INPUT_POST, 'description', FILTER_DEFAULT);
$mouvement= filter_input(INPUT_POST, 'mouvement', FILTER_DEFAULT);
$duree= filter_input(INPUT_POST, 'duree', FILTER_DEFAULT);


include "../config.php";
$pdo = new PDO('mysql:host=' . config::HOST . ';dbname=' . config::DBNAME ,  config::USER ,  config::PASSWORD);


// avec ci-dessous on enlève les possibilités d'injections SQL
$req = $pdo->prepare("INSERT INTO choregraphie (id,description,mouvement,duree)VALUES (:id,:description,:mouvement,:duree)");
$req->bindParam(':id', $id);
$req->bindParam(':description', $description);
$req->bindParam(':mouvement', $mouvement);
$req->bindParam(':duree', $duree);
$req->execute();



// retour à la page d'accueil
header('Location: ../index.php');
