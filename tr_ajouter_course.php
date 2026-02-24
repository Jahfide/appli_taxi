<?php
include 'connexion.php';
if (isset($_POST['submit'])) {
	// Récupération et sécurisation des données du formulaire
	$point_depart = mysqli_real_escape_string($connexion, trim($_POST['point_depart']));
	$point_arrivee = mysqli_real_escape_string($connexion, trim($_POST['point_arrivee']));
	$date_heure = mysqli_real_escape_string($connexion, $_POST['date_heure']);
	$statut = mysqli_real_escape_string($connexion, $_POST['statut']);
	$image_vehicule = $_FILES['image_vehicule']['name'];
	$extention = explode(".", $image_vehicule);
	$vraiExtension = strtolower(end($extention));
	$tablrExt = ['jpg', 'jpeg', 'png', 'gif'];
	if (in_array($vraiExtension, $tablrExt)) {
		$nomFichier = date("Y-m-d") . "_" . date("H-m-s");
		$vrainomFichier = $nomFichier . "." . $vraiExtension;
		// Créer le dossier image s'il n'existe pas
		$dossierImage = __DIR__ . "/image";
		if (!is_dir($dossierImage)) {
			mkdir($dossierImage, 0777, true);
		}
		$cheminComplet = $dossierImage . "/" . $vrainomFichier;
		$chemin = "image/" . $vrainomFichier;
		$fichierTemp = $_FILES['image_vehicule']['tmp_name'];
		$upload = move_uploaded_file($fichierTemp, $cheminComplet);
		
		if ($upload) {
			// Vérification que les champs ne sont pas vides
			if (!empty($point_depart) && !empty($point_arrivee) && !empty($date_heure) && !empty($statut)) {
				// Insertion avec le statut sélectionné
				$requete = "INSERT INTO courses (point_depart, point_arrivee, date_heure, statut, image_vehicule)
VALUES ('$point_depart', '$point_arrivee', '$date_heure', '$statut', '$chemin')";
				$execution = mysqli_query($connexion, $requete);
				if ($execution) {
					// Redirection avec message de succes
					header("location: ajouter_courses.php?success=1");
				} else {
					header("location: ajouter_courses.php?error=1");
				}
			} else {
				header("location: ajouter_courses.php?error=1");
			}
		} else {
			// Erreur lors du téléchargement du fichier
			header("location: ajouter_courses.php?error=1");
		}
	} else {
		header("location: ajouter_courses.php?error=1");
	}
} else {
	header("location: ajouter_courses.php");
}
?>