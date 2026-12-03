<!-- AFFICHAGE DE TOUS LES HOTELS DE LA BASE DE DONNEES -->


<!DOCTYPE html>
<html lang="fr">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel='stylesheet' href="<?php echo url('/'); ?>/style/style.css" />
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    </head>
    <body>
        <!-- HEADER : logo + nav + bouton réserver -->
         <header class="header">
            <div class="header-container">
                <a href="<?php echo url('/'); ?>" class="logo">
                    <span class="logo-brit">BRIT</span>
                    <span class="logo-hotel">HOTEL</span>
                </a>
                <nav class="nav">
                <ul class="nav-list">
                    <?php if(session('client')) { ?>
                    <li><strong>Connecté <?php echo e(session('client')->nom); ?></strong></li>

                    <?php } else { ?>
                        <li><strong>Déconnecté</strong></li>

                    <?php } ?>


                    <li><a href=<?php echo url('/');?>/>Accueil</a></li>
                    <li><a href=<?php echo url('/');?>/consulter>Nos hôtels</a></li>
                    <li><a href=<?php echo url('/');?>/rechercher>Rechercher un Hôtel</a></li>

                    <?php if (session('client')) { ?> 
                        <li><a href=<?php echo url('/'); ?>/lesreservations>Voir mes réservations</a></li>
                        <li><a href=<?php echo url('/'); ?>/deconnexion>Déconnexion</a></li>
                    <?php } else { ?>

                        <li><a href=<?php echo url('/'); ?>/client>Créer un compte</a></li>
                        <li><a href=<?php echo url('/'); ?>/connexion>Se connecter</a></li>

                    <?php } ?> 
                </ul>
            </nav>
                <div class="header-actions">
                    <?php if (session('client')): ?>
                        <!-- Client connecté : accès à la réservation -->
                        <a href=<?php echo url('/reservation'); ?> class="btn btn-outline">Réserver</a>
                    <?php else: ?>
                        <!-- Visiteur : possibilité de créer un compte -->
                        <a href=<?php echo url('/connexion'); ?> class="btn btn-outline">Réserver</a>
                    <?php endif; ?>
                </div>
            </div>
        </header>

        <main class="page-wrapper">
            <h1 class="titre">Cherchez votre hôtel</h1>
            <p class="sous-titre">Sélectionnez un établissement Brit Hotel pour découvrir ses disponibilités</p>

            <form action="" method="get" class="form-hotel">
                <input type="hidden" name="_token" value="<?php echo csrf_token() ?>"/>

                <div class="form-group">
                    <label class="form-label">Type :</label>
                    <select name="cbohotel" class="form-select">
                        <?php
                        foreach($enregAll as $uneligne)
                            echo "<option value=$uneligne->id>$uneligne->nom</option>";
                        ?>
                    </select>
                </div>

                <input type="submit" value="valider" class="form-submit">
            </form>

            <?php
                if ($unhotel) {

                    echo "Prix pour une nuit par personne : " . $unhotel->prix . " € <br>";
                    echo "Adresse : " . $unhotel->rue1 . " " . $unhotel->cp . " " . $unhotel->ville; 

                    foreach ($unhotel->equipements as $unequipement)
                        {
                            echo "<img class='equipement-img' src=images/$unequipement->logo alt='équipement'>";
                        }

                    foreach ($unhotel->photos as $unephoto)
                        {
                            echo "<img class='photo-hotel' src=images/$unephoto->nomfichier alt='photo hôtel'>";
                        }
                }
            ?>

        </main>

        <footer class="footer">
            <div class="footer-content">
                <div class="footer-brand">
                    <span class="footer-logo-brit">BRIT</span>
                    <span class="footer-logo-hotel">HOTEL</span>
                    <p>Souriez, c'est un Brit Hotel.</p>
                </div>
                <div class="footer-col">
                    <h4>Navigation</h4>
                    <ul>
                        <li><a href="#">Accueil</a></li>
                        <li><a href="#">Nos hôtels</a></li>
                        <li><a href="#">Offres</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Informations</h4>
                    <ul>
                        <li><a href="#">Mentions légales</a></li>
                        <li><a href="#">Confidentialité</a></li>
                        <li><a href="#">Contact</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 Brit Hotel. Tous droits réservés.</p>
            </div>
        </footer>
    </body>
</html>