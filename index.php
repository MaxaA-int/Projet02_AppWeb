<?php

$niveau = "";
$strMessageConfirmation = "";

include($niveau . 'assets/inc/config.inc.php');

$intIdUtilisateur = isset($_GET['idUtilisateur']) ? (int)$_GET['idUtilisateur'] : 1;

/* Requete pour l'utilisateur */
$strRequete = "SELECT *
                FROM t_utilisateur
                WHERE id_utilisateur = :id_utilisateur";

$pdosResultat = $pdoConnexion->prepare($strRequete);
$pdosResultat->bindValue(':id_utilisateur', $intIdUtilisateur);
$pdosResultat->execute();
$arrUtilisateur = $pdosResultat->fetch(PDO::FETCH_ASSOC);
$pdosResultat->closeCursor();

/* Requete Suppression liste */
if (isset($_GET['btn_suppression'])) {
    $strRequete = "DELETE FROM t_liste 
                    WHERE id_liste = :idListe AND id_utilisateur = :idUtilisateur";

    $pdosResultat = $pdoConnexion->prepare($strRequete);
    $pdosResultat->bindParam(':idListe', $_GET['idListe'], PDO::PARAM_INT);
    $pdosResultat->bindParam(':idUtilisateur', $intIdUtilisateur, PDO::PARAM_INT);
    $pdosResultat->execute();
    $pdosResultat->closeCursor();
    $strMessageConfirmation = "La liste a été supprimée avec succès.";
}

if (isset($_GET['strCodeOperation'])) {
    if ($_GET['strCodeOperation'] === "nouveau") {
        $strMessageConfirmation = "La liste a été créée avec succès.";
    } else if ($_GET['strCodeOperation'] === "modifier") {
        $strMessageConfirmation = "La liste a été modifiée avec succès.";
    }
}

/* Requete des listes de l'utilisateur */
$strRequete = "SELECT t_liste.*, t_couleur.nom_couleur_fr, COUNT(t_item.id_item) AS nb_items
                FROM t_liste
                INNER JOIN t_couleur ON t_liste.id_couleur = t_couleur.id_couleur
                LEFT JOIN t_item ON t_liste.id_liste = t_item.id_liste
                WHERE id_utilisateur = :id_utilisateur
                GROUP BY t_liste.id_liste, t_couleur.nom_couleur_fr";

$pdosResultat = $pdoConnexion->prepare($strRequete);
$pdosResultat->bindValue(':id_utilisateur', $intIdUtilisateur);
$pdosResultat->execute();
$arrListes = $pdosResultat->fetchAll(PDO::FETCH_ASSOC);
$pdosResultat->closeCursor();

/* Requete Items Urgents */
$strRequeteSQL = "SELECT t_item.*, t_couleur.hexadecimale
                FROM t_liste
                INNER JOIN t_item ON t_liste.id_liste = t_item.id_liste
                INNER JOIN t_couleur ON t_liste.id_couleur = t_couleur.id_couleur
                WHERE t_liste.id_utilisateur = :idUtilisateur AND t_item.echeance IS NOT NULL AND t_item.est_complete = 0
                ORDER BY t_item.echeance ASC
                LIMIT 3";

$pdosResultat = $pdoConnexion->prepare($strRequeteSQL);
$pdosResultat->bindParam(':idUtilisateur', $intIdUtilisateur, PDO::PARAM_INT);
$pdosResultat->execute();
$arrItemsUrgents = $pdosResultat->fetchAll(PDO::FETCH_ASSOC);
$pdosResultat->closeCursor();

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

?>

<!doctype html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Content-type" content="text/html; charset=UTF-8">
    <link rel="icon" type="image/x-icon" href="<?php echo $niveau ?>assets/img/favicon.svg">
    <title>Accueil - AppWeb</title>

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

        <?php if (!empty($strMessageConfirmation)) { ?>
            <div id="successSummary" class="alert-success" role="status" aria-live="polite">
                <p id="successSummaryText"><?php echo $strMessageConfirmation ?></p>
            </div>
        <?php } ?>

        <h1>Bienvenue <?php echo $arrUtilisateur['prenom'] ?> !</h1>

        <div class="liste__haut flex">
            <h2>Vos listes :</h2>
            <form action="pages/liste/maj/index.php" method="get">
                <button class="btn-principal" type="submit" name="btn_ajouter" value="ajouter">Créer une nouvelle
                    liste
                </button>
            </form>
        </div>

        <div class="liste__containeur">

            <ul class="flex">

                <?php
                foreach ($arrListes as $liste) { ?>
                    <li class="liste__item liste-<?php echo simplifiertexte($liste['nom_couleur_fr']) ?>">
                        <div class="liste-titre__containeur flex">
                            <p class="gros-texte item__titre"><?php echo $liste['nom_liste'] ?></p>
                            <a href="pages/liste/index.php?idListe=<?php echo $liste['id_liste'] ?>">Consulter la
                                liste</a>
                        </div>
                        <div class="item__contenu flex">
                            <p><?php echo $liste['nb_items'] ?> items</p>
                            <div class="item__controle flex">
                                <form action="pages/liste/maj/index.php" method="get">
                                    <input type="hidden" name="idListe" value="<?php echo $liste['id_liste'] ?>">
                                    <input type="submit" name="btn_afficher" value=""
                                           aria-label="Editer la liste <?php echo $liste['nom_liste'] ?>">
                                </form>

                                <input type="button" name="btn_suppression"
                                       class="btn-open-modal"
                                       data-item-id="<?php echo $liste['id_liste'] ?>" value=""
                                       data-item-name="<?php echo $liste['nom_liste'] ?>"
                                       aria-label="Supprimer la liste <?php echo $liste['nom_liste'] ?>">
                            </div>
                        </div>
                        </a>
                    </li>

                <?php } ?>

            </ul>

        </div>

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

                    <form action="index.php" method="get">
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
    <?php include($niveau . "assets/inc/fragments/bas-de-page.php") ?>
</footer>
</body>
