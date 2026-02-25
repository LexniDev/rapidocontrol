<?php
include 'connexion.php';

if (isset($_POST['submit'])) {

    $point_depart = mysqli_real_escape_string($connexion, trim($_POST['point_depart']));
    $point_arrivee = mysqli_real_escape_string($connexion, trim($_POST['point_arrivee']));
    $date_heure = mysqli_real_escape_string($connexion, $_POST['date_heure']);

    $chemin = ""; // valeur par défaut

    if (!empty($_FILES['image_vehicule']['name'])) {

        $image_vehicule = $_FILES['image_vehicule']['name'];
        $extension = explode(".", $image_vehicule);
        $vraiExtension = strtolower(end($extension));
        $tablrExt = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($vraiExtension, $tablrExt)) {

            $nomFichier = date("Y-m-d") . "_" . date("H-i-s");
            $vrainomFichier = $nomFichier . "." . $vraiExtension;
            $chemin = "image/" . $vrainomFichier;
            $FichierTemp = $_FILES['image_vehicule']['tmp_name'];

            move_uploaded_file($FichierTemp, $chemin);
        }
    }

    // Vérification que les champs ne sont pas vides
    if (!empty($point_depart) && !empty($point_arrivee) && !empty($date_heure)) {

        $requete = "INSERT INTO courses 
                    (point_depart, point_arrivee, date_heure, statut, image_vehicule) 
                    VALUES 
                    ('$point_depart', '$point_arrivee', '$date_heure', 'en attente', '$chemin')";

        $execution = mysqli_query($connexion, $requete);

        if ($execution) {
            header("Location: ajouter_course.php?success=1");
            exit();
        } else {
            header("Location: ajouter_course.php?error=1");
            exit();
        }

    } else {
        header("Location: ajouter_course.php?error=empty");
        exit();
    }
}
?>