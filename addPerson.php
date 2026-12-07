<?php
/* addPerson.php : traitement de l'ajout (aucun affichage, uniquement de la logique puis redirection)
   Balise PHP : slide 58 */
session_start();   // slide 125

// Slide 77 : $_SERVER['REQUEST_METHOD'] => on n'accepte que les données envoyées en POST (slides 90-93)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {          // opérateur === : slide 66, if : slide 67

    // Récupération des champs ($_POST : slides 90-93). trim() et isset ternaire : slide 130
    $nom    = isset($_POST['nom'])    ? trim($_POST['nom'])    : '';
    $prenom = isset($_POST['prenom']) ? trim($_POST['prenom']) : '';
    $points = isset($_POST['points']) ? trim($_POST['points']) : '';

    // Validation : strlen (slide 130), famille is_* (slide 130 : is_int, is_string...), opérateurs logiques || (slide 66)
    if (strlen($nom) === 0 || strlen($prenom) === 0 || !is_numeric($points) || $points < 0) {
        // Erreur : on garde les valeurs saisies et un message dans la session, puis retour au formulaire
        $_SESSION['old']   = ['nom' => $nom, 'prenom' => $prenom, 'points' => $points];
        $_SESSION['flash'] = ['type' => 'error', 'text' => 'Champs invalides : nom et prénom obligatoires, points = nombre positif.'];
        header('Location: formAdd.php');
        exit;
    }

    // Slide 64 : nouvelle ligne = tableau associatif ; slide 62 : cast (int) pour stocker un entier
    // $_SESSION['persons'][] = ... ajoute à la fin du tableau (slides 63-64)
    $_SESSION['persons'][] = ['nom' => $nom, 'prenom' => $prenom, 'points' => (int) $points];
    $_SESSION['flash'] = ['type' => 'success', 'text' => "$prenom $nom a été ajouté(e) ✅"];   // chaîne entre guillemets doubles : slide 61
}

// Redirection vers index.php (énoncé slide 8) ; exit évite d'exécuter la suite du script
header('Location: index.php');
exit;