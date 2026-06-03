<?php

$nom = $_GET['nom'] ?? '';
$postnom = $_GET['postnom'] ?? '';
$prenom = $_GET['prenom'] ?? '';
$filiere = $_GET['filiere'] ?? '';
$promotion = $_GET['promotion'] ?? '';

$message = "Bienvenue à l'Université Emeraude du Congo. Cher(e) $nom $postnom $prenom. Votre inscription a été effectuée avec succès. Vous êtes admis(e) en $promotion dans la filière $filiere. Toute la communauté universitaire vous souhaite la bienvenue et beaucoup de réussite dans votre parcours académique.";

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">

<title>Bienvenue</title>

<style>

body{
    background:#f4f7fb;
    font-family:Arial,sans-serif;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.carte{
    width:900px;
    background:white;
    padding:50px;
    border-radius:20px;
    box-shadow:0 5px 25px rgba(0,0,0,0.2);
    text-align:center;
}

h1{
    color:#004aad;
}

#texte{
    font-size:24px;
    line-height:1.8;
    margin-top:20px;
}

.cursor{
    border-right:3px solid blue;
    animation:clignote .7s infinite;
}

@keyframes clignote{
    50%{
        border-color:transparent;
    }
}

.btn{
    display:none;
    margin-top:30px;
    padding:15px 30px;
    background:#004aad;
    color:white;
    text-decoration:none;
    border-radius:10px;
}

</style>

</head>

<body>

<div class="carte">

<h1>UNIVERSITÉ EMERAUDE DU CONGO</h1>

<div id="texte" class="cursor"></div>

<a href="index.php" id="retour" class="btn">
Retour à l'accueil
</a>

</div>

<script>

let texte = <?php echo json_encode($message); ?>;

let i = 0;

function ecrire(){

    if(i < texte.length){

        document.getElementById("texte").innerHTML += texte.charAt(i);

        i++;

        setTimeout(ecrire,40);

    }else{

        document.getElementById("retour").style.display="inline-block";

        document.getElementById("texte").classList.remove("cursor");
    }
}

ecrire();

</script>

</body>
</html>





