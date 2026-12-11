/* JS POUR LE MODAL */

// Variables globales
const dialog = document.getElementById('confirmDialog');
const dialogDesc = document.getElementById('dialogDesc');
const cancelBtn = document.getElementById('cancelBtn');
const confirmBtn = document.getElementById('confirmBtn');
const statusMessage = document.getElementById('statusMessage');
const openButtons = document.querySelectorAll('.btn-open-modal');

const refSuccessSummary = document.getElementById('successSummary');
const refSuccessSummaryText = document.getElementById('successSummaryText');

let triggerButton = null;
let targetElementId = null;


// Écouteurs d'événement
openButtons.forEach((btn) => {
    btn.addEventListener('click', ouvrirModale);
})

if (cancelBtn) {
    cancelBtn.addEventListener('click', fermerModale);
    dialog.addEventListener('click', clicExterieur);
    dialog.addEventListener('close', restituerFocus);
}


// 1. Ouvrir la modale
function ouvrirModale() {
    // Empêche le comportement par défaut du bouton (soumission du formulaire)
    triggerButton = this; // "this" contient la référence du bouton Supprimer cliqué
    console.log(triggerButton)
    targetElementId = this.dataset.itemId;
    const itemName = this.dataset.itemName;

    dialogDesc.innerHTML = 'Êtes-vous sûr de vouloir supprimer <strong>« ' + itemName + ' »</strong> ? Cette action est irréversible.';
    dialog.showModal();
    cancelBtn.focus();
}

// 2. Fermer via le bouton Annuler
function fermerModale() {
    dialog.close();
}

// 3. Fermer en cliquant sur l'arrière-plan (backdrop)
function clicExterieur(event) {
    if (event.target === dialog) {
        dialog.close();
    }
}

// 4. Replacer le focus sur le bouton d'origine à la fermeture
function restituerFocus() {
    if (triggerButton && document.body.contains(triggerButton)) {
        triggerButton.focus();
    }
}

// 5. Confirmer la suppression
function confirmerSuppression() {
    const itemName = triggerButton.dataset.itemName;

    const refHiddenIdListe = document.getElementById('hiddenIdListe');
    refHiddenIdListe.value = triggerButton.dataset.itemId;

    dialog.close();

    refSuccessSummaryText.textContent = '✅ La liste « ' + itemName + ' » a été supprimée avec succès.';
    statusMessage.textContent = 'L\'élément « ' + itemName + ' » a été supprimé.';
    statusMessage.style.display = 'block';
}

if (confirmBtn) {
    confirmBtn.addEventListener('click', confirmerSuppression);
}


/* JS POUR LA VALIDATION DE FORMULAIRE */


const refForm = document.getElementById('form-maj-liste');
const refInputName = document.getElementById('nom_liste');
const refInputNameErreur = document.getElementById('nom_liste_champ-erreur');
const arrInputCouleur = document.querySelectorAll('input[name="idCouleur"]');
const refInputCouleurErreur = document.getElementById('id_couleur_champ-erreur');

const refErrorSummary = document.getElementById('errorSummary');
const refErrorSummaryText = document.getElementById('errorSummaryText');

if (window.location.pathname.includes("/pages/liste/maj/index.php")) {
    console.log("Page de MAJ");

    refForm.addEventListener('submit', validerFormulaire);
    refInputName.addEventListener('input', verifierChampNom);
    refInputName.addEventListener('blur', verifierChampNom);
}

function verifierChampNom() {
    let regexNom = /^[a-zA-ZÀ-ÿ0-9 '\-#]{1,55}$/u;
    let strValeur = refInputName.value.trim();

    if (strValeur === '') {
        refInputNameErreur.textContent = "⚠️ Le nom de la liste est obligatoire.";
        return false;
    }

    if (!regexNom.test(strValeur)) {
        refInputNameErreur.textContent = "⚠️ Le nom de la liste ne doit pas dépasser 55 caractères et ne peut contenir que des lettres, des chiffres, des espaces, des apostrophes, des tirets et le caractère #.";
        return false;
    }

    refInputNameErreur.textContent = "";
    return true;
}

function verifierChampCouleur() {
    let isChecked = false;
    arrInputCouleur.forEach((input) => {
        if (input.checked) {
            isChecked = true;
        }
    });

    if (!isChecked) {
        refInputCouleurErreur.textContent = "⚠️ Veuillez sélectionner une couleur.";
        return false;
    }

    refInputCouleurErreur.textContent = "";
    return true;
}

function validerFormulaire(event) {

    if (event.submitter && event.submitter.name === 'btn_annuler') {
        return;
    }

    if (!verifierChampNom() || !verifierChampCouleur()) {
        event.preventDefault();
        refErrorSummaryText.textContent = "Le formulaire contient des erreurs. Veuillez corriger les champs indiqués.";
        refErrorSummary.hidden = false;

        if (!verifierChampNom()) {
            refInputName.focus();
        } else if (!verifierChampCouleur()) {
            arrInputCouleur[0].focus();
        }
    } else {
        const strNomSaisi = refInputName.value.trim();
        refSuccessSummaryText.textContent = '✅ La liste « ' + strNomSaisi + ' » a été créée avec succès.';
    }
}

/* JAVASCRIPT BARRE DE RECHERCHE */

const refSearchInput = document.getElementById('nav__search');
const refSearchIcon = document.querySelector(".nav__search-containeur label");

if (refSearchIcon) {
    refSearchIcon.addEventListener('click', function () {
        if (refSearchInput.classList.contains('visually-hidden')) {
            refSearchInput.classList.remove('visually-hidden');
            refSearchInput.focus();
        } else {
            refSearchInput.classList.add('visually-hidden');
        }
    });
}

