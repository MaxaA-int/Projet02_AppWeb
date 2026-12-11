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
                <div class="nav__search-containeur flex">
                    <input type="search" value="" id="nav__search" name="nav__search" placeholder="Rechercher..."
                           class="nav__search visually-hidden" aria-label="Rechercher une liste">
                    <label for="nav__search">
                        <svg aria-hidden="true" width="40" height="40" viewBox="0 0 33 33" fill="currentColor"
                             xmlns="http://www.w3.org/2000/svg">
                            <path d="M20.5597 22.5472C18.0321 24.5668 14.8272 25.5419 11.6031 25.2722C8.37909 25.0026 5.38066 23.5086 3.22368 21.0973C1.06671 18.6859 -0.0850736 15.5402 0.0049008 12.3061C0.0948752 9.07205 1.41977 5.99519 3.70748 3.70748C5.99519 1.41977 9.07205 0.0948752 12.3061 0.0049008C15.5402 -0.0850736 18.6859 1.06671 21.0973 3.22368C23.5087 5.38066 25.0026 8.37909 25.2722 11.6031C25.5419 14.8272 24.5668 18.0321 22.5472 20.5597L32.2147 30.2253C32.3529 30.3541 32.4637 30.5093 32.5405 30.6818C32.6174 30.8543 32.6587 31.0405 32.6621 31.2293C32.6654 31.4182 32.6306 31.6057 32.5599 31.7808C32.4892 31.9559 32.3839 32.115 32.2504 32.2485C32.1169 32.382 31.9578 32.4873 31.7827 32.558C31.6076 32.6288 31.42 32.6635 31.2312 32.6602C31.0424 32.6568 30.8562 32.6155 30.6837 32.5387C30.5112 32.4618 30.3559 32.351 30.2272 32.2128L20.5597 22.5472ZM5.70031 19.6184C4.32414 18.2421 3.38685 16.4887 3.0069 14.5799C2.62695 12.671 2.82139 10.6924 3.56565 8.894C4.30991 7.09562 5.57058 5.55823 7.18834 4.47613C8.8061 3.39403 10.7083 2.81578 12.6546 2.81447C14.6009 2.81316 16.5039 3.38885 18.1232 4.46877C19.7424 5.5487 21.0051 7.08439 21.7518 8.88176C22.4985 10.6791 22.6956 12.6575 22.3182 14.5669C21.9408 16.4763 21.0059 18.2309 19.6316 19.6091L19.6222 19.6184L19.6128 19.6259C17.7661 21.4684 15.2636 22.5024 12.655 22.501C10.0464 22.4996 7.54503 21.4628 5.70031 19.6184Z"
                                  fill-rule="evenodd" clip-rule="evenodd" fill="currentColor"/>
                        </svg>
                    </label>
                </div>
            </li>
            <li class="nav__item">
                <details>
                    <summary class="notification__resume" aria-label="Accédez à vos notification">
                        <svg aria-hidden="true" width="45" height="45" viewBox="0 0 45 45" fill="currentColor"
                             xmlns="http://www.w3.org/2000/svg">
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