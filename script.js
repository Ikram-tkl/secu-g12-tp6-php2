/* ============================================================
   script.js : petites améliorations CÔTÉ CLIENT (index.php uniquement)
   La logique métier reste en PHP (addPerson / deletePerson / editPerson) ; ce fichier ne fait que
   détecter les actions de l'utilisateur (case "tout cocher", double-clic, lignes cochées)
   et envoyer ensuite un formulaire POST/GET vers le serveur (cf. slides 80-93 du cours).
   ============================================================ */

// 1) Case "Select" de l'en-tête : coche / décoche toutes les lignes
const checkAll = document.getElementById('checkAll');
checkAll.addEventListener('change', () => {
    document.querySelectorAll('tr.row input[type="checkbox"]').forEach(c => c.checked = checkAll.checked);
});

// 2) Bouton Supprimer : transmet les lignes cochées à formDelete.php via l'URL (méthode GET, slides 80-89)
const btnDelete = document.getElementById('btnDelete');
btnDelete.addEventListener('click', () => {
    const ids = [...document.querySelectorAll('tr.row input[type="checkbox"]:checked')].map(c => c.value);
    btnDelete.href = ids.length ? 'formDelete.php?id=' + ids.join(',') : 'formDelete.php';
});

// 3) Confirmation avant de réinitialiser les données (session_destroy côté PHP)
document.getElementById('btnReset').addEventListener('click', e => {
    if (!confirm('Réinitialiser le tableau aux 3 lignes de départ ?')) e.preventDefault();
});

// 4) FONCTION EN PLUS : modification par double-clic sur nom / prénom / points
document.querySelectorAll('td[data-champ]').forEach(td => {
    td.addEventListener('dblclick', () => startEdit(td));
});

function startEdit(td) {
    if (td.querySelector('input')) return;            // déjà en cours d'édition
    const ancien = td.textContent.trim();
    const input = document.createElement('input');
    input.className = 'inline-edit';
    input.type = td.dataset.champ === 'points' ? 'number' : 'text';
    if (input.type === 'number') input.min = 0;
    input.value = ancien;
    td.textContent = '';
    td.appendChild(input);
    input.focus();
    input.select();

    let termine = false;                               // évite le double envoi (Entrée puis blur)
    const finir = (valider) => {
        if (termine) return;
        termine = true;
        const nouveau = input.value.trim();
        if (valider && nouveau !== '' && nouveau !== ancien) {
            envoyer(td.dataset.id, td.dataset.champ, nouveau);   // -> editPerson.php (POST)
        } else {
            td.textContent = ancien;                   // annulation : on remet l'ancienne valeur
        }
    };
    input.addEventListener('keydown', e => {
        if (e.key === 'Enter') finir(true);            // Entrée = valider
        if (e.key === 'Escape') finir(false);          // Échap = annuler
    });
    input.addEventListener('blur', () => finir(true)); // clic ailleurs = valider
}

// Construit un formulaire POST invisible et l'envoie à editPerson.php (même mécanique que les slides 90-93)
function envoyer(id, champ, valeur) {
    const form = document.createElement('form');
    form.method = 'post';
    form.action = 'editPerson.php';
    Object.entries({ id, champ, valeur }).forEach(([name, value]) => {
        const h = document.createElement('input');
        h.type = 'hidden'; h.name = name; h.value = value;
        form.appendChild(h);
    });
    document.body.appendChild(form);
    form.submit();
}