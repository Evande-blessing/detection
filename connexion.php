<?php

$serveur = "localhost";
$nom_base = "detection";
$utilisateur = "root";
$mot_de_passe = "";

try {

    $pdo = new PDO(
        "mysql:host=$serveur;dbname=$nom_base;charset=utf8",
        $utilisateur,
        $mot_de_passe
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Connexion réussie

} catch(PDOException $e) {

    die("Erreur de connexion : " . $e->getMessage());

}

?>