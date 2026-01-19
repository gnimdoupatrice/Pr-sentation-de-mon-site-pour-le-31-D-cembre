<?php
require('../config/database.php');
// on fait appel a la conction definie dans la base de donnée

// connexion a la base de donnée

$connexion = connectDB();




// requette de selection de element de la table livres
$sql_livres = "SELECTE * FORM livres ";
// $connexion->query($sql_livres);
// execution
$result = $connexion->query($connexion,$sql_livres)


if ($result && $$result->num_row > 0) {
    while ($row = $result->fetch_assoc()) {
        
    }
}

echo "livre recuperere avec succes"



?>