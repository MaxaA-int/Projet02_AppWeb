<?php
/* Requete Items Urgents */
$strRequeteSQL = "SELECT t_item.*, t_couleur.nom_couleur_fr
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
?>

<nav class="navigation-principale">
    <a href="#main" class="screen-reader-only focusable">Aller au contenu</a>
    <ul class="flex nav__list">
        <li class="nav__item">
            <a href="<?php echo $niveau ?>index.php" class="nav__link nav__link--active" aria-current="page">
                <img src="<?php echo $niveau ?>assets/img/logo_app.svg" alt="Logo AppWeb"></a>
        </li>

        <div class="nav__user flex">
            <li class="nav__item">
                <details>
                    <summary class="notification__resume"><img
                                src="<?php echo $niveau ?>assets/img/icons/notification.svg"
                                alt="Icon de notification - Ouvrir les notifications"></summary>
                    <ul class="notification__liste flex">
                        <li class="notification__item">
                            <h2>Notifications</h2>
                        </li>
                        <?php if (count($arrItemsUrgents) > 0) { ?>
                            <?php foreach ($arrItemsUrgents as $arrItemUrgent) { ?>
                                <li class="notification__item">
                                    <a href="<?php echo $niveau ?>pages/liste/index.php?idListe=<?php echo $arrItemUrgent['id_liste'] ?>"
                                       class="notification__item--link">
                                        <span class="notification__item--color liste-<?php echo simplifiertexte($arrItemUrgent['nom_couleur_fr']) ?>"></span>
                                        <span class="notification__item--text"><?php echo htmlspecialchars($arrItemUrgent['item']) ?></span>
                                        <span class="notification__item--date"><?php echo date('d/m/Y', strtotime($arrItemUrgent['echeance'])) ?></span>
                                    </a>
                                </li>
                            <?php }
                        } ?>
                    </ul>
                </details>
            </li>

            <li class="nav__item">
                <a href="<?php echo $niveau ?>pages/connexion/compte/index.php" class="nav__link compte__link">
                    <img src="<?php echo $niveau ?>assets/img/icons/compte.svg"
                         alt="Icon du compte - Accédez à votre compte"></a>
            </li>
        </div>
    </ul>
</nav>