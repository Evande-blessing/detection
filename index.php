<?php

require "connexion.php";


$sql = "SELECT * FROM mesure 
        ORDER BY id DESC 
        LIMIT 10";


$stmt = $pdo->query($sql);


$mesures = $stmt->fetchAll();

?>


<!DOCTYPE html>

<html lang="fr">

<head>

<meta charset="UTF-8">

<title>Detection Smart Health</title>

<link rel="stylesheet" href="style.css">

</head>


<body>


<h1>SMART HEALTH DETECTION</h1>


<div class="card">

<h2>Dernières mesures</h2>


<table>


<tr>

<th>BPM</th>
<th>Etat</th>
<th>Date</th>

</tr>



<?php foreach($mesures as $m): ?>


<tr>

<td>
<?= $m['bpm'] ?> bpm
</td>


<td>
<?= $m['etat_sante'] ?>
</td>


<td>
<?= $m['date_mesure'] ?>
</td>


</tr>


<?php endforeach; ?>


</table>


</div>



<script src="script.js"></script>


</body>

</html>