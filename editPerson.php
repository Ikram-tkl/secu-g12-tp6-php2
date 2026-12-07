<?php
/* editPerson.php : (fonction en plus) modification d'une cellule après double-clic.
   Le double-clic est détecté côté client par script.js, qui envoie un formulaire POST ici.
   Même principe que addPerson.php / deletePerson.php : POST (slides 90-93) + session (slides 117-128). */
session_start();   // slide 125

if ($_SERVER['REQUEST_METHOD'] === 'POST') {            // slide 77
    $id     = isset($_POST['id'])     ? (int) $_POST['id'] : 0;      // slide 62 : cast ; slide 130 : isset + ternaire
    $champ  = isset($_POST['champ'])  ? $_POST['champ']    : '';
    $valeur = isset($_POST['valeur']) ? trim($_POST['valeur']) : ''; // trim : slide 130

    $total = count($_SESSION['persons']);               // slide 65

    // in_array (slide 65) : on n'accepte que les 3 attributs du tableau associatif (slide 64)
    $champValide  = in_array($champ, ['nom', 'prenom', 'points']);
    $idValide     = ($id >= 1 && $id <= $total);        // opérateurs : slide 66
    $valeurValide = strlen($valeur) > 0;                // slide 130 : strlen
    if ($champ === 'points') {                          // slide 67
        $valeurValide = is_numeric($valeur) && $valeur >= 0;   // famille is_* : slide 130
    }

    if ($champValide && $idValide && $valeurValide) {
        // Points = entier (cast, slide 62), nom/prénom = texte
        $_SESSION['persons'][$id - 1][$champ] = ($champ === 'points') ? (int) $valeur : $valeur;   // ternaire slide 130
        $_SESSION['flash'] = ['type' => 'success', 'text' => "Ligne $id modifiée ✏️"];
    } else {
        $_SESSION['flash'] = ['type' => 'error', 'text' => 'Modification refusée : valeur invalide.'];
    }
}

header('Location: index.php');
exit;