<?php
    include'connexion.php';
    if(isset($_POST['submit'])){
        $point_depart=$_POST['point_départ'];
        $point_arriver=$_POST['point_arriver']; 
        $date=$_POST['date'];
        $status=$_POST['status'];
        $img=$_FILES['img']['name'];
        $extention=explode(".", $img);
        $vraiExtention=strtolower(end($extention));
        $tablrExt=['jpg','jpeg','png','gif'];

        if(in_array($vraiExtention,$tablrExt)){
            $nomFichier=date('Y-m-d')."_".date('H-i-s');
            $vraiNomFichier=$nomFichier.".".$vraiExtention;
            
            // Créer le dossier image s'il n'existe pas
            $dossierImage = __DIR__ . "/image";
            if (!is_dir($dossierImage)) {
                mkdir($dossierImage, 0777, true);
            }
            
            $cheminComplet = $dossierImage . "/" . $vraiNomFichier;
            $chemin = "image/" . $vraiNomFichier;
            $fichierTemp = $_FILES['img']['tmp_name'];
            $upload = move_uploaded_file($fichierTemp, $cheminComplet);

            if ($upload) {
                $requete="INSERT INTO courses(point_depart,point_arrivee,date_heure,statut,image_vehicule) 
                VALUES('$point_depart','$point_arriver','$date','$status','$chemin')";
                $execute=mysqli_query($connexion,$requete);
                
                if($execute){
                    echo "Enregistrement effectué";
                }else{
                    echo mysqli_error($connexion);
                }
            } else {
                echo "Erreur lors du téléchargement de l'image";
            }
        }
?>