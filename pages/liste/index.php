<?php

$niveau = "../../";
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

/* Requête info de la liste */
$strRequete = "SELECT t_liste.*, t_couleur.nom_couleur_fr, COUNT(t_item.id_item) AS nb_items
                FROM t_liste
                INNER JOIN t_couleur ON t_liste.id_couleur = t_couleur.id_couleur
                LEFT JOIN t_item ON t_liste.id_liste = t_item.id_liste
                WHERE id_utilisateur = :idUtilisateur AND id_liste = :idListe
                GROUP BY t_liste.id_liste, t_couleur.nom_couleur_fr";

$pdosResultat = $pdoConnexion->prepare($strRequete);
$pdosResultat->bindValue(':idUtilisateur', $intIdUtilisateur);
$pdosResultat->bindValue(':idListe', $intIdListe);
$pdosResultat->execute();
$arrListe = $pdosResultat->fetch(PDO::FETCH_ASSOC);
$pdosResultat->closeCursor();

/* Requête Items de la liste */
$strRequete = "SELECT t_item.*, t_couleur.hexadecimale
                FROM t_liste
                INNER JOIN t_item ON t_liste.id_liste = t_item.id_liste
                INNER JOIN t_couleur ON t_liste.id_couleur = t_couleur.id_couleur
                WHERE t_liste.id_utilisateur = :idUtilisateur AND t_liste.id_liste = :idListe
                ORDER BY t_item.echeance ASC";

$pdosResultat = $pdoConnexion->prepare($strRequete);
$pdosResultat->bindParam(':idUtilisateur', $intIdUtilisateur, PDO::PARAM_INT);
$pdosResultat->bindParam(':idListe', $intIdListe, PDO::PARAM_INT);
$pdosResultat->execute();
$arrItems = $pdosResultat->fetchAll(PDO::FETCH_ASSOC);
$pdosResultat->closeCursor();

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

        <a href="<?php echo $niveau ?>" class="lien-retour">Retour à l'accueil</a>

        <h1>Affichage de la liste <?php $arrListe['nom_liste']?></h1>


    </div>
</main>

<footer class="footer">
    <?php include($niveau . "assets/inc/fragments/bas-de-page.php"); ?>
</footer>
</body>



