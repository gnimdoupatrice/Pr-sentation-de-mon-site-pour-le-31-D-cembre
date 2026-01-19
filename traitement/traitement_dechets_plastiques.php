<?php
require('../config/database.php');
// on fait appel a la conction definie dans la base de donnée

// connexion a la base de donnée

$connexion = connectDB();

// declaration des variable des eleùents du formilaire d'Inscription
// $poid = $_POST['poid'];
// $photo = $_POST['photo'];
$poid = $_POST['poid'];
$region = $_POST['region'];
$commune = $_POST['commune'];
$canton = $_POST['canton'];
$quartier = $_POST['quartier'];
$numero_telephone = $_POST['numero_telephone'];
$photo = $_POST['photo'];




$sql_livres = "INSERT INTO dechets_plastiques(id,poid 
,region,commune,canton,quartier,numero_telephone,photo) VALUES (NULL,'$poid', '$region', '$commune', '$canton', '$quartier', '$numero_telephone', '$photo')";

$connexion->query($sql_livres);


echo " votre déclaration a été effectué avec succes le service de la mairie va passer chercher vos déchets d'ici la fin de la semaine"








?>