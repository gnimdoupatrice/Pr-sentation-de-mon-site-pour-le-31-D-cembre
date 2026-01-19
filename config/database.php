<?php






function connectDB()
{
$connexion = new mysqli("localhost", "root", "", "recychub");

    if ($connexion->connect_error) {
    die("Erreur de connexion: " . $connexion->connect_error); 
}else {
//    echo " La connexion s'est bien passeé";
}
return $connexion;
}




?>