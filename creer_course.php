<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ENREGISTREMENT D'UNE COURSE</title>
    <link rel="stylesheet" href="rapido/css/bootstrap.min.css">
</head>
<body>
    <div class="body">
        <form action="traitement.php" method="post" enctype="multipart/form-data">

            <div class="form">
                <label for="point_départ">Point de départ:</label>
                <input type="text" name="point_départ" id="">

                <label for="point_arriver">point d'arriver:</label>
                <input type="text" name="point_arriver" id="">

                <label for="Date">Date heure :</label>
                <input type="date" name="date" id="">

                <label for="status">Statut</label>
                <select name="status" id="">
                    <option value="Disponible">Disponible</option>
                    <option value="Indisponible">Indisponible</option>
                    <option value="En_course">En_course</option>
                    <option value="Terminé">Terminé</option>
                </select>           

                <label for="img">image du vehicule</label>
                <input type="file" name="img" id="">

                <button type="submit" name="submit">Enregistrer</button>

            </div>
        </form>
    </div>

</body>
</html>