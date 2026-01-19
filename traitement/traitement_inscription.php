<?php
require('../config/database.php');
// on fait appel a la conction definie dans la base de donnée

// connexion a la base de donnée

$connexion = connectDB();

// declaration des variable des eleùents du formilaire d'Inscription

$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$email = $_POST['email'];
$mot_de_passe = $_POST['mot_de_passe'];
$confirmer_mot_de_passe = $_POST['confirmer_mot_de_passe'];



// requette sql

// $sql_lecteurs = "INSERT INTO lecteurs(id,nom,prenom,email) VALUE (NULL'$nom','$prenom','$email')";
// requette pour executer le code sql qu'on vient d'ecrire
// $connexion->query($sql_lecteurs);



$sql = "INSERT INTO utilisateurs(id,nom,prenom,email,mot_de_passe,confirmer_mot_de_passe) VALUE ('NULL', '$nom','$prenom', '$email','$mot_de_passe','$confirmer_mot_de_passe')";

$connexion->query($sql);


echo " Merci de vous etre inscrit sur  RECY-HUB OGO"








?>