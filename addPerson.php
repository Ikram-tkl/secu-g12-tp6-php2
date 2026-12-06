<?php
session_start();

// Ici on vérifie que la page est bien appelée par un formulaire POST ($_SERVER : slides 76 et 77)
// Sinon on redirige vers index.php (redirection demandée dans l'énoncé du TP, slide 8 du PDF du TP)
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header('Location: index.php');
    exit;
}

// Ici on récupère les données envoyées avec POST (vu dans les slides 91 à 93)
// isset (slide 130) évite une erreur si un champ est absent, et trim (slide 130) enlève les espaces autour
$nom = "";
if (isset($_POST["nom"])) {
    $nom = trim($_POST["nom"]);
}
$prenom = "";
if (isset($_POST["prenom"])) {
    $prenom = trim($_POST["prenom"]);
}
$pointsBrut = "";
if (isset($_POST["points"])) {
    $pointsBrut = trim($_POST["points"]);
}

// Ici on valide les données côté serveur : conditions if / elseif (slide 67), opérateurs logiques || et ! (slide 66)
// strlen est une fonction native (slide 130), is_numeric est une fonction native de test de type comme is_int (slides 62 et 130)
$erreur = "";
if ($nom == "" || $prenom == "") {
    $erreur = "Le nom et le prénom sont obligatoires.";
} elseif (strlen($nom) > 50 || strlen($prenom) > 50) {
    $erreur = "Le nom et le prénom ne doivent pas dépasser 50 caractères.";
} elseif (!is_numeric($pointsBrut) || (int)$pointsBrut != $pointsBrut || $pointsBrut < 0) {
    // (int) est un casting vu dans le slide 62
    $erreur = "Les points doivent être un nombre entier positif ou nul.";
}

if ($erreur != "") {
    // Données invalides : on garde le message dans la session (slide 125) et on revient au formulaire
    $_SESSION["erreur"] = $erreur;
    header('Location: formAdd.php');
    exit;
}

// Données valides : on ajoute la personne à la fin du tableau stocké en session
// (ajout avec [] vu dans le slide 63, casting (int) vu dans le slide 62)
$_SESSION["persons"][] = array(
    "nom" => $nom,
    "prenom" => $prenom,
    "points" => (int)$pointsBrut
);

// Ici on redirige vers index.php (redirection de l'énoncé du TP, slide 8 du PDF du TP)
header('Location: index.php');
exit;