<?php

include("connexion.php");

/* REQUÊTE */

$sql = "SELECT * FROM frais_academique";

$resultat = mysqli_query($conn,$sql);

/* TEST ERREUR SQL */

if(!$resultat){

die("Erreur SQL : ".mysqli_error($conn));

}

?>

<!DOCTYPE html>

<html lang="fr">

<head>

<meta charset="UTF-8">

<title>Frais Académiques</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<h1 class="titre-tableau">

TABLEAU DES PAIEMENTS

</h1>

<table border="1" width="100%">

<tr>

<th>Étudiant</th>

<th>Filière</th>

<th>Promotion</th>

<th>Type de frais</th>

<th>Montant</th>

<th>Date</th>

</tr>

<?php

while($row = mysqli_fetch_assoc($resultat)){

?>

<tr>

<td><?php echo $row['nom']; ?></td>

<td><?php echo $row['filiere']; ?></td>

<td><?php echo $row['promotion']; ?></td>

<td><?php echo $row['type_frais']; ?></td>

<td><?php echo $row['montant']; ?> $</td>

<td><?php echo $row['date_paiement']; ?></td>

</tr>

<?php

}

?>

</table>

</body>

</html>



