<?php
/* deletePerson.php : traitement de la suppression
   Balise PHP : slide 58 */
session_start();   // slide 125

if ($_SERVER['REQUEST_METHOD'] === 'POST') {            // slide 77 + slides 90-93
    $saisie = isset($_POST['id']) ? trim($_POST['id']) : '';   // slide 130 : trim + isset
    $persons = $_SESSION['persons'];                    // slide 76 : $_SESSION
    $total   = count($persons);                         // slide 65

    // On accepte "2" ou "1,3" : explode est une fonction native de chaîne (même famille que substr/strlen, slide 130)
    $morceaux = explode(',', $saisie);
    $ids = [];
    $erreur = false;

    foreach ($morceaux as $m) {                         // slide 69 : foreach
        $m = trim($m);
        // Numéro valide = entier compris entre 1 et le nombre de lignes (opérateurs slide 66, is_numeric : famille is_* slide 130)
        if (is_numeric($m) && $m >= 1 && $m <= $total) {
            $ids[] = (int) $m;                          // slide 62 : cast
        } else {
            $erreur = true;
        }
    }

    if ($erreur || count($ids) === 0) {                 // slide 67
        $_SESSION['flash'] = ['type' => 'error', 'text' => "ID invalide : choisissez un numéro entre 1 et $total."];
        header('Location: formDelete.php');
        exit;
    }

    $ids = array_unique($ids);                          // slide 65 : supprime les doublons
    rsort($ids);                                        // slide 65 : tri décroissant => on supprime de la fin vers le début
                                                        // pour que les numéros restants ne soient pas décalés pendant la boucle
    foreach ($ids as $id) {
        array_splice($persons, $id - 1, 1);             // slide 65 : array_splice supprime ET réindexe le tableau
    }

    $_SESSION['persons'] = $persons;                    // on sauvegarde en session
    $_SESSION['flash'] = ['type' => 'success', 'text' => count($ids) . ' ligne(s) supprimée(s) 🗑️'];
}

header('Location: index.php');                          // énoncé slide 9
exit;