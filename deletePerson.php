<?php
session_start();

// Ici on vérifie que la page est bien appelée par un formulaire POST ($_SERVER : slides 76 et 77)
// et que le tableau existe dans la session (isset : slide 130). Sinon redirection vers index.php
// (redirection demandée dans l'énoncé du TP, slide 9 du PDF du TP)
if ($_SERVER["REQUEST_METHOD"] != "POST" || !isset($_SESSION["persons"])) {
    header('Location: index.php');
    exit;
}

// Ici on récupère l'id envoyé avec POST (vu dans les slides 91 à 93), nettoyé avec trim (slide 130)
$id = "";
if (isset($_POST["id"])) {
    $id = trim($_POST["id"]);
}

// Ici on valide l'id côté serveur : doit être un entier compris entre 1 et le nombre de lignes
// (if / elseif : slide 67, opérateurs logiques et de comparaison : slide 66,
//  count : slide 65, is_numeric : fonction native de test de type comme is_int, slides 62 et 130, casting (int) : slide 62)
$erreur = "";
if ($id == "") {
    $erreur = "L'ID est obligatoire.";
} elseif (!is_numeric($id) || (int)$id != $id) {
    $erreur = "L'ID doit être un nombre entier.";
} elseif ($id < 1 || $id > count($_SESSION["persons"])) {
    $erreur = "Aucune ligne avec cet ID.";
}

if ($erreur != "") {
    // ID invalide : on garde le message dans la session (slide 125) et on revient au formulaire
    $_SESSION["erreur"] = $erreur;
    header('Location: formDelete.php');
    exit;
}

// ID valide : le numéro affiché commence à 1, mais les index du tableau commencent à 0 (slide 63)
$index = (int)$id - 1;

// Ici on supprime la case du tableau avec unset
unset($_SESSION["persons"][$index]);

// Ici on réorganise les index (0, 1, 2...) avec array_values (vue dans le slide 65)
// pour que les numéros restent continus après la suppression
$_SESSION["persons"] = array_values($_SESSION["persons"]);

// Ici on redirige vers index.php (redirection de l'énoncé du TP, slide 9 du PDF du TP)
header('Location: index.php');
exit;