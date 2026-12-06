<?php
session_start();

// Ici on récupère un éventuel message d'erreur laissé dans la session par deletePerson.php
// (isset : slide 130, $_SESSION : slide 125, condition if : slide 67)
$erreur = "";
if (isset($_SESSION["erreur"])) {
    $erreur = $_SESSION["erreur"];
    unset($_SESSION["erreur"]); // on supprime le message pour ne l'afficher qu'une seule fois
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Supprimer une personne</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container form-page">
        <h2>Supprimer une personne</h2>

        <?php
        // Ici on affiche l'erreur seulement s'il y en a une (condition vue dans le slide 67)
        if ($erreur != "") {
            echo '<p class="erreur">' . htmlspecialchars($erreur) . '</p>';
        }
        ?>

        <!-- Ici l'attribut action envoie les données vers deletePerson.php (slide 83)
             avec la méthode POST (slides 91 et 92) ; l'attribut name="id" sera la clé dans $_POST -->
        <form action="deletePerson.php" method="POST">
            <label>ID:</label>
            <input type="text" name="id"><br>

            <button type="submit" class="btn btn-delete">Supprimer</button>
            <!-- Bouton Annuler : simple lien HTML qui retourne vers index.php sans rien envoyer -->
            <a href="index.php" class="btn btn-cancel">Annuler</a>
        </form>

    </div>
</body>
</html>