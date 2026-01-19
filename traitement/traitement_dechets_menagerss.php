<?php
require('../config/database.php');
// on fait appel a la conction definie dans la base de donnée

// connexion a la base de donnée

$connexion = connectDB();

// declaration des variable des eleùents du formilaire d'Inscription

$region = $_POST['region'];
$commune = $_POST['commune'];
$canton = $_POST['canton'];
$quartier = $_POST['quartier'];
$maison = $_POST['maison'];
$numero_telephone = $_POST['numero_telephone'];

// requette sql

// $sql_lecteurs = "INSERT INTO lecteurs(id,nom,prenom,email) VALUE (NULL'$nom','$prenom','$email')";
// requette pour executer le code sql qu'on vient d'ecrire
// $connexion->query($sql_lecteurs);



$sql_livres = "INSERT INTO dechets_menagers(id,region,commune,canton,quartier,maison,numero_telephone) VALUES (NULL, '$region', '$commune', '$canton',  '$quartier', '$maison', '$numero_telephone')";

$connexion->query($sql_livres);


echo " votre déclaration a été effectué avec succes le service de la voirie va passer chercher vos déchets d'ici la fin de la semaine"








?>