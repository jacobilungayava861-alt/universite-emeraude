<?php

include("connexion.php");

if(isset($_POST['enregistrer'])){

$enseignant = $_POST['enseignant'];

$cours = $_POST['cours'];

$filiere = $_POST['filiere'];

$promotion = $_POST['promotion'];

$volume = $_POST['volume'];

$sql = "INSERT INTO charges(

enseignant,
cours,
filiere,
promotion,
volume

)

VALUES(

'$enseignant',
'$cours',
'$filiere',
'$promotion',
'$volume'

)";

mysqli_query($conn,$sql);

echo "Charge horaire enregistrée";

}

?>

<!DOCTYPE html>

<html lang="fr">

<head>

<meta charset="UTF-8">

<title>Charges Horaires</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<h1>

Charges Horaires des Enseignants

</h1>

<form method="POST">

<input type="text"
name="enseignant"
placeholder="Nom Enseignant">

<br><br>

<input type="text"
name="cours"
placeholder="Cours">

<br><br>

<select name="filiere">

<option>Informatique</option>

<option>Commerciale</option>

<option>Technique</option>

<option>Arts et Métiers</option>

</select>

<br><br>

<select name="promotion">

<option>L1</option>

<option>L2</option>

<option>L3</option>

</select>

<br><br>

<input type="number"
name="volume"
placeholder="Volume Horaire">

<br><br>

<button type="submit"
name="enregistrer">

Enregistrer

</button>

</form>

</body>
</html>

