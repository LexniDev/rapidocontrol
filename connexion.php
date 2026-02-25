<?php
$hostname = "localhost";
$username ="root";
$password = "";
$database = "rapido";

$connexion = mysqli_connect($hostname, $username, $password, $database);

if($connexion) {
    echo "Connexion réussie à la base de données.";
} else {
    echo "Erreur de connexion à la base de données: " . mysqli_connect_error();
}