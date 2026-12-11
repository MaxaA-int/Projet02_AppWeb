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
                    <summary class="notification__resume" aria-label="Accédez à vos notification">
                        <svg aria-hidden="true" width="45" height="45" viewBox="0 0 45 45" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                            <path d="M41.0625 35.1625L40.6375 34.7875C39.4321 33.7129 38.3768 32.481 37.5 31.125C36.5418 29.2536 35.9681 27.2092 35.8125 25.1125V18.9375C35.8208 15.6445 34.6263 12.4618 32.4534 9.98747C30.2806 7.51309 27.2789 5.91733 24.0125 5.5V3.8875C24.0125 3.44492 23.8367 3.02047 23.5237 2.70752C23.2108 2.39456 22.7863 2.21875 22.3438 2.21875C21.9012 2.21875 21.4767 2.39456 21.1638 2.70752C20.8508 3.02047 20.675 3.44492 20.675 3.8875V5.525C17.4378 5.97241 14.4725 7.57782 12.3282 10.0439C10.1839 12.5099 9.00591 15.6696 9.0125 18.9375V25.1125C8.85694 27.2092 8.28317 29.2536 7.325 31.125C6.4636 32.4779 5.42524 33.7097 4.2375 34.7875L3.8125 35.1625V38.6875H41.0625V35.1625Z"
                                  fill="currentColor"/>
                            <path d="M19.1499 40C19.2595 40.7923 19.6521 41.5183 20.2553 42.0437C20.8584 42.5691 21.6313 42.8586 22.4312 42.8586C23.231 42.8586 24.0039 42.5691 24.607 42.0437C25.2102 41.5183 25.6028 40.7923 25.7124 40H19.1499Z"
                                  fill="currentColor"/>
                        </svg>
                    </summary>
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
                         alt="Accédez à votre compte"></a>
            </li>
        </div>
    </ul>
</nav>