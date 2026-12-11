<?php

/* PHP Projet 02 - AppWeb - RPNI 01 */

$niveau = "../../../";
$strCodeOperation = "";
$strCodeErreur = "00000";
$strMessageErreur = "";
$strEnteteH1 = "";

include($niveau . 'assets/inc/config.inc.php');

$intIdUtilisateur = isset($_GET['idUtilisateur']) ? (int)$_GET['idUtilisateur'] : 1;
$intIdListe = isset($_GET['idListe']) ? (int)$_GET['idListe'] : 0;

$strFichierTexte = file_get_contents($niveau . 'assets/js/objJSONMessages.json');
$jsonMessagesErreur = json_decode($strFichierTexte);

$arrMessagesErreur = array();
$arrListe = array();

$arrMessagesErreur['nom_liste'] = "";
$arrMessagesErreur['couleurs'] = "";

switch (true) {
    case isset($_GET['btn_modifier']);
        $strCodeOperation = "modifier";
        break;
    case isset($_GET['btn_nouveau']);
        $strCodeOperation = "nouveau";
        $strEnteteH1 = "Ajout d'une nouvelle liste";
        break;
    case isset($_GET['btn_ajouter']);
        $strCodeOperation = "ajouter";
        $strEnteteH1 = "Ajouter une liste";
        break;
    case isset($_GET['btn_supprimer']);
        $strCodeOperation = "supprimer";
        $strEnteteH1 = "Suppression de la liste";
        break;
    case isset($_GET['btn_annuler']);
        $strCodeOperation = "annuler";
        break;
    default:
        $strCodeOperation = "afficher";
}

/* SI NOUVELLE LISTE - BOUTON CRÉER UNE NOUVELLE LISTE */
if ($strCodeOperation === "ajouter") {
    $arrListe['id_liste'] = $intIdListe;
    $arrListe['nom_liste'] = "";
    $arrListe['id_couleur'] = 0;
    $arrListe['id_utilisateur'] = $intIdUtilisateur;
    $strEnteteH1 = "Création d'une nouvelle liste";
}

/* MODIFICATION D'UNE LISTE - BOUTON ÉDITER */
if ($strCodeOperation === "afficher") {
    $strRequete = "SELECT *
                FROM t_liste 
                WHERE id_liste = :idListe AND id_utilisateur = :idUtilisateur";

    $pdosResultat = $pdoConnexion->prepare($strRequete);
    $pdosResultat->bindValue(':idListe', $intIdListe);
    $pdosResultat->bindValue(':idUtilisateur', $intIdUtilisateur);
    $pdosResultat->execute();
    $arrListe = $pdosResultat->fetch(PDO::FETCH_ASSOC);
    $pdosResultat->closecursor();
    $strEnteteH1 = "Modification de la liste $arrListe[nom_liste]";
}

/* CONDITIONS ET REQUETES POUR VALIDER ET METTRE À JOUR */
if ($strCodeOperation === "modifier" || $strCodeOperation === "nouveau" || $strCodeOperation === "supprimer") {
    $arrListe['id_liste'] = (int)$_GET['idListe'];
    $arrListe['nom_liste'] = $_GET['nom_liste'];
    $arrListe['id_couleur'] = isset($_GET['idCouleur']) ? (int)$_GET['idCouleur'] : 0;
    $arrListe['id_utilisateur'] = (int)$_GET['idUtilisateur'];
    $strEnteteH1 = "Modification de la liste $arrListe[nom_liste]";

    if ((validerNom() && validerIdCouleur()) || $strCodeOperation === "supprimer") {
        if ($strCodeOperation === "modifier") {
            $strRequeteSQL = "UPDATE t_liste
                        SET nom_liste = :nomListe, id_couleur = :idCouleur
                        WHERE id_liste = :idListe AND id_utilisateur = :idUtilisateur";
        } elseif ($strCodeOperation === "nouveau") {
            $strRequeteSQL = "INSERT INTO t_liste (nom_liste, id_couleur, id_utilisateur)
                        VALUES (:nomListe, :idCouleur, :idUtilisateur)";
        } elseif ($strCodeOperation === "supprimer") {
            $strRequeteSQL = "DELETE FROM t_liste
                        WHERE id_liste = :idListe AND id_utilisateur = :idUtilisateur";
        }

        $pdosResultat = $pdoConnexion->prepare($strRequeteSQL);

        if ($strCodeOperation !== "supprimer") {
            $pdosResultat->bindParam(':nomListe', $arrListe['nom_liste'], PDO::PARAM_STR);
            $pdosResultat->bindParam(':idCouleur', $arrListe['id_couleur'], PDO::PARAM_INT);
        }

        if ($strCodeOperation !== "nouveau") {
            $pdosResultat->bindParam(':idListe', $arrListe['id_liste'], PDO::PARAM_INT);
        }

        $pdosResultat->bindParam(':idUtilisateur', $arrListe['id_utilisateur'], PDO::PARAM_INT);

        $pdosResultat->execute();
        $strCodeErreur = $pdosResultat->errorCode();
    }
}

/* Requête pour les couleurs */
$strRequete = "SELECT * 
                FROM t_couleur";
$pdosResultat = $pdoConnexion->prepare($strRequete);
$pdosResultat->execute();
$arrListeCouleurs = $pdosResultat->fetchAll();
$pdosResultat->closecursor();

/**
 * Valide que le nom et le prénom ne sont pas vides et ne dépassent pas 50 caractères
 * @return bool
 */
function validerNom()
{
    global $strCodeErreur;
    global $jsonMessagesErreur;
    global $arrMessagesErreur;
    $motif = "/^[a-zA-ZÀ-ÿ0-9 '\-#]{1,55}$/u";

    if (trim($_GET['nom_liste']) == "") {
        $strCodeErreur = "-1";
        $arrMessagesErreur['nom_liste'] = $jsonMessagesErreur->nom_liste->erreurs->vide;
        return false;
    }

    if (!preg_match($motif, $_GET['nom_liste'])) {
        $strCodeErreur = "-1";
        $arrMessagesErreur['nom_liste'] = $jsonMessagesErreur->nom_liste->erreurs->motif;
        return false;
    }

    return true;
}

/**
 * Valide que le sexe est soit M ou F
 * @return bool
 */

function validerIdCouleur()
{
    global $jsonMessagesErreur;
    global $strCodeErreur;
    global $arrMessagesErreur;

    if (!isset($_GET['idCouleur']) || $_GET['idCouleur'] == 0) {
        $strCodeErreur = "-1";
        $arrMessagesErreur['couleurs'] = $jsonMessagesErreur->couleurs->erreurs->vide;
        return false;
    }

    return true;
}

/**
 * @param $p_couleur
 * @return false|string
 */
function simplifierTexte($p_couleur)
{
    $resultat = mb_strtolower($p_couleur, 'UTF-8');
    $resultat = str_replace(" ", "-", $resultat);
    return Transliterator::create('Any-latin; Latin-ASCII')->transliterate($resultat);
}

/**
 * @param $valeurRadio
 * @param $nomRadio
 * @return string
 */
function ecrireChecked($valeurRadio, $nomRadio)
{
    $strCocher = "";
    global $arrListe;
    if ((int)$valeurRadio == $arrListe[$nomRadio]) {
        $strCocher = 'checked="checked"';
    }
    return $strCocher;
}

if ($strCodeErreur !== "00000") {
    $strMessageErreur = "Une erreur est survenue lors de l'opération. Veuillez vérifier les champs et réessayer.";
} else {
    if ($strCodeOperation !== "afficher" && $strCodeOperation !== "ajouter") {
        header('Location:' . $niveau . "index.php?strCodeOperation=$strCodeOperation");
    }
}

?>

<!doctype html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
    <link rel="icon" type="image/x-icon" href="<?php echo $niveau ?>assets/img/favicon.svg">
    <title>AppWeb - Projet 02</title>

    <?php
    include($niveau . "assets/inc/fragments/head_links.php");
    include($niveau . "assets/inc/fragments/balises_script.php");
    ?>
</head>

<body>
<header>
    <?php
    include($niveau . "assets/inc/fragments/navigation.php");
    ?>
</header>

<main class="main" id="main">
    <div class="main__containeur">

        <?php
        echo "<p>Message d'erreur : $strMessageErreur</p>";
        echo "<p>Code d'erreur : $strCodeErreur</p>";
        echo "<p>Code d'opération : $strCodeOperation</p> <br>";
        ?>

        <div id="errorSummary" class="alert-error" role="alert" hidden>
            <p id="errorSummaryText" class="message-erreur"></p>
        </div>

        <a href="<?php echo $niveau ?>" class="lien-retour">Retour à l'accueil</a>

        <h1><?php echo $strEnteteH1 ?></h1>

        <form action="index.php" method="get" class="form-maj-liste" id="form-maj-liste">
            <input type="hidden" name="idUtilisateur" value="<?php echo $intIdUtilisateur ?>">
            <input type="hidden" name="idListe" value="<?php echo $intIdListe ?>">

            <ul class="form__containeur flex">
                <li class="form__item">
                    <label for="nom_liste">Nom de la liste :</label>
                    <input type="text" name="nom_liste" id="nom_liste" value="<?php echo $arrListe['nom_liste'] ?>">
                    <span class="message-erreur"
                          id="nom_liste_champ-erreur"><?php echo $arrMessagesErreur["nom_liste"] ?></span>
                </li>

                <li class="form__item">
                    <p class="couleur-liste__label">Couleur de la liste :</p>

                    <ul class="liste__couleurs flex">
                        <?php foreach ($arrListeCouleurs as $couleur) { ?>
                            <li class="couleur__item">
                                <input type="radio"
                                        <?php echo ecrireChecked("$couleur[id_couleur]", "id_couleur") ?>
                                       aria-label="Couleur <?php echo $couleur['nom_couleur_fr'] ?>"
                                       class="visually-hidden liste-<?php echo simplifierTexte($couleur['nom_couleur_fr']) ?>"
                                       name="idCouleur" value="<?php echo $couleur['id_couleur'] ?>"
                                       id="couleur_<?php echo $couleur['id_couleur'] ?>">
                                <label for="couleur_<?php echo $couleur['id_couleur'] ?>"
                                       title="Couleur <?php echo $couleur['nom_couleur_fr'] ?>"
                                       class="fond-radio liste-<?php echo simplifierTexte($couleur['nom_couleur_fr']) ?>">
                                </label>
                            </li>
                        <?php } ?>
                    </ul>
                    <span class="message-erreur"
                          id="id_couleur_champ-erreur"><?php echo $arrMessagesErreur["couleurs"] ?></span>
                </li>

                <li class="form__item form__item--controle flex">
                    <input type="submit" class="btn-secondaire" name="btn_annuler" value="Annuler">

                    <?php
                    if ($strCodeOperation === "modifier" || $strCodeOperation === "afficher") { ?>

                        <input type="button" class="btn-secondaire btn-open-modal"
                               data-item-id="<?php echo $intIdListe ?>"
                               data-item-name="<?php echo $arrListe['nom_liste'] ?>"
                               aria-label="Supprimer la liste <?php echo $arrListe['nom_liste'] ?>" name="btn_supprimer"
                               value="Supprimer">

                        <input type="submit" class="btn-principal" name="btn_modifier"
                               value="Enregistrer les modifications">

                    <?php } else if ($strCodeOperation === "ajouter" || $strCodeOperation === "nouveau") { ?>

                        <input type="submit" class="btn-principal" name="btn_nouveau"
                               value="Créer la liste">

                    <?php } ?>
                </li>
            </ul>

        </form>

        <div id="statusMessage" role="status" aria-live="polite"></div>

        <dialog id="confirmDialog" class="modal-confirm" aria-labelledby="dialogTitle" aria-describedby="dialogDesc">
            <div class="modal-content">
                <div class="modal-header">
                    <span aria-hidden="true" style="font-size: 1.5rem;">⚠️</span>
                    <h2 id="dialogTitle">Confirmer la suppression</h2>
                </div>

                <p id="dialogDesc" class="modal-body">
                    Êtes-vous sûr de vouloir supprimer cet élément ? Cette action est irréversible.
                </p>

                <div class="modal-footer">
                    <button type="button" id="cancelBtn" class="btn">Annuler</button>

                    <form action="<?php echo $niveau ?>index.php" method="get">
                        <input type="hidden" name="idListe" id="hiddenIdListe" value="">
                        <input type="hidden" name="btn_suppression" value="">
                        <button type="submit" id="confirmBtn" class="btn btn-danger">Supprimer définitivement</button>
                    </form>
                </div>
            </div>
        </dialog>

    </div>
</main>

<footer class="footer">
    <?php include($niveau . "assets/inc/fragments/bas-de-page.php"); ?>
</footer>
</body>
