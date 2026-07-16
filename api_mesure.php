<?php

require "connexion.php";


if(isset($_POST['bpm']) && isset($_POST['etat'])){


    $bpm = $_POST['bpm'];
    $etat = $_POST['etat'];


    $sql = "INSERT INTO mesure(bpm,etat_sante)
            VALUES(?,?)";


    $stmt = $pdo->prepare($sql);


    $stmt->execute([
        $bpm,
        $etat
    ]);


    echo "DONNEES ENREGISTREES";


}else{


    echo "DONNEES MANQUANTES";


}

?>