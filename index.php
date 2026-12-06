<?php
session_start();

// Ici on déclare le tableau $persons : une liste de tableaux associatifs (nom, prenom, points)
// (tableaux vus dans les slides 63 et 64)
$persons = array(
    array("nom" => "nom1", "prenom" => "prenom1", "points" => 5),
    array("nom" => "nom2", "prenom" => "prenom2", "points" => 10),
    array("nom" => "nom3", "prenom" => "prenom3", "points" => 15)
);

// Ici on teste avec isset (slide 130) et l'opérateur NON "!" (slide 66) si la session contient déjà le tableau
if (!isset($_SESSION["persons"])) {
    // Première visite : on stocke le tableau initial dans la session (vu dans le slide 125)
    $_SESSION["persons"] = $persons;
}

// Ici on relit toujours le tableau depuis la session, car une autre page (addPerson.php, deletePerson.php)
// a pu le modifier (sessions vues dans les slides 117 à 128)
$persons = $_SESSION["persons"];

// Ici on calcule le nombre de lignes avec la fonction native count (vue dans le slide 65)
$lignes = count($persons);

// Ici on calcule le total des points avec une boucle foreach (vue dans le slide 69)
$points = 0;
foreach ($persons as $p) {
    $points = $points + $p["points"]; // opérateur arithmétique + (vu dans le slide 66)
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Gestion des personnes</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">

        <!-- Ici le PHP est mélangé avec du HTML pour construire le tableau (vu dans les slides 27 et 28) -->
        <table>
            <tr>
                <th>N°</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Points</th>
                <th>Select</th>
            </tr>
            <?php
            // Ici on parcourt le tableau $persons avec foreach (vu dans le slide 69)
            // Le numéro de ligne est calculé dynamiquement (compteur $numero)
            $numero = 1;
            foreach ($persons as $p) {
                // Ici on affiche chaque ligne avec echo et la concaténation "." (vus dans les slides 60 et 61)
                // On accède aux cases d'un tableau associatif avec $p["nom"] (vu dans le slide 64)
                // htmlspecialchars est une fonction native qui protège l'affichage (fonctions natives, slide 130)
                echo '<tr class="row">';
                echo '<td class="col_number">' . $numero . '</td>';
                echo '<td class="col_text">' . htmlspecialchars($p["nom"]) . '</td>';
                echo '<td class="col_text">' . htmlspecialchars($p["prenom"]) . '</td>';
                echo '<td class="col_number">' . $p["points"] . '</td>';
                echo '<td class="col_chkbox"><input type="checkbox"></td>';
                echo '</tr>';
                $numero = $numero + 1;
            }
            ?>
        </table>

        <!-- Ici on affiche le résumé : les variables PHP sont insérées avec echo (vu dans les slides 27 et 61) -->
        <div class="summary">
            <span id="p1"><?php echo $lignes; ?> ligne(s)</span>
            <span id="p3">Total point(s)= <?php echo $points; ?></span>
        </div>

        <!-- Ici chaque bouton est un petit formulaire : l'attribut action indique la page cible (slide 83)
             et l'attribut method indique la méthode HTTP GET (slide 84) -->
        <div class="buttons">
            <form action="dataJson.php" method="GET">
                <button type="submit" class="btn btn-console">Console Tableau</button>
            </form>
            <form action="formDelete.php" method="GET">
                <button type="submit" class="btn btn-delete">Supprimer</button>
            </form>
            <form action="formAdd.php" method="GET">
                <button type="submit" class="btn btn-add">Ajouter</button>
            </form>
        </div>

    </div>
</body>
</html>