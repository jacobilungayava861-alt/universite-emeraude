<?php

include("connexion.php");

if(isset($_POST['enregistrer'])){

    $nom = $_POST['nom'];
    $postnom = $_POST['postnom'];
    $prenom = $_POST['prenom'];
    $filiere = $_POST['filiere'];
    $promotion = $_POST['promotion'];

    $sql = "INSERT INTO etudiants
    (nom,postnom,prenom,filiere,promotion)

    VALUES

    ('$nom','$postnom','$prenom','$filiere','$promotion')";

    mysqli_query($conn,$sql);

    header("Location: bienvenue.php?nom=$nom&postnom=$postnom&prenom=$prenom&filiere=$filiere&promotion=$promotion");
    exit();
}
?>


<!DOCTYPE html>

<html lang="fr">

<head>

<meta charset="UTF-8">

<title>Inscription</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<h1>Formulaire d’Inscription</h1>

<form action="inscription.php" method="POST">

<input type="text"
name="nom"
placeholder="Nom">

<br><br>

<input type="text"
name="postnom"
placeholder="Postnom">

<br><br>

<input type="text"
name="prenom"
placeholder="Prénom">

<br><br>

<select name="filiere">

<option>Informatique de gestion</option>

<option>Reseaux et telecommunications</option>

<option>genie logiciel</option>

<option>Design et multimedia</option>

<option>Programmation</option>

<option>Marketing</option>

<option>Fiscalité</option>

<option>Douanes et Accises</option>

<option>Comptabilité</option>

<option>Entreprenariat</option>

<option>Banque et Assurance</option>

<option>Électricité Industrielle</option>

<option>Elecronique</option>

<option>Electromecanique</option>

<option>Géomine</option>

<option>Technique d'haabillement</option>

<option>GHRT</option>

<option>Esthetique</option>

<option>Modélisme</option>

<option>Droit public</option>

<option>Droit privé Judiciaire</option>

<option>Droit economique</option>

<option>medeecine generale</option>

<option>Technique de Laboratoire</option>

<option>Nutrition et Dietetique</option>

<option>Sage-femme</option>

<option> sciences infirmiere</option>


</select>

<br><br>

<select name="promotion">

<option>L1</option>

<option>L2</option>

<option>L3</option>

</select>

<br><br>

<button type="submit"
name="enregistrer">

S’inscrire

</button>

</form>

</body>
</html>
