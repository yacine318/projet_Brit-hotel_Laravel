<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <link rel='stylesheet' href="<?php echo url('/'); ?>/style/style.css" />
    
</head>
<body>
<div id="pagewidth">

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

    <!-- Colonne principale : tableau des hôtels -->
    <div id="maincol">
        <h2>Hôtels BRIT HOTEL</h2>

        <?php
        // Ouvre le tableau et affiche la ligne d'en-tête
        echo "<table>";
        echo "<tr><th>Nom Hôtel</th><th>Adresse</th><th>Téléphone</th><th>Équipements</th></tr>";

        // Une boucle pour chaque hôtel envoyé par le contrôleur
        foreach ($lesHotels as $unHotel) {

            // Ligne 1 : informations de l'hôtel
            echo "<tr>";
            echo "<td><span class='bleu'>" . $unHotel->nom . "</span></td>";
            echo "<td>" . $unHotel->rue1 . " " . $unHotel->cp . " " . $unHotel->ville . "</td>";
            echo "<td>" . $unHotel->telephone . "</td>";

            // Logos des équipements de l'hôtel (relation belongsToMany)
            echo "<td>";
            foreach ($unHotel->equipements as $unEquipement) {
                echo "<img src='" . asset('images/' . $unEquipement->logo) . "' alt='" . $unEquipement->libelle . "' title='" . $unEquipement->libelle . "' height='20'> ";
            }
            echo "</td>";
            echo "</tr>";

            // Ligne 2 : photos de l'hôtel, sur toute la largeur (colspan='4')
            echo "<tr><td colspan='4'>";
            foreach ($unHotel->photos as $uneP) {
                echo "<img src='" . asset('images/' . $uneP->nomfichier) . "' width='100' height='75' style='object-fit:cover'> ";
            }
            echo "</td></tr>";
        }

        echo "</table>";
        ?>

    </div>

    <footer class="footer">
        <div class="container footer-content">
            <div class="footer-brand">
                <span class="logo-brit">BRIT</span> <span class="logo-hotel">HOTEL</span>
                <p>Souriez, c'est un Brit Hotel.</p>
            </div>
            <div class="footer-links">
                <h4>Navigation</h4>
                <ul>
                    <li><a href="indexV.php">Accueil</a></li>
                    <li><a href="#">Nos hôtels</a></li>
                    <li><a href="#">Rechercher un Hôtel</a></li>
                </ul>
            </div>
            <div class="footer-links">
                <h4>Informations</h4>
                <ul>
                    <li><a href="#">Mentions légales</a></li>
                    <li><a href="#">Politique de confidentialité</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>
            <div class="footer-contact">
                <h4>Contact</h4>
                <p>Brit Hotel Développement</p>
                <p>Loudéac, France</p>
                <p><a href="mailto:contact@brithotel.fr">contact@brithotel.fr</a></p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2026 Brit Hotel. Tous droits réservés.</p>
        </div>
    </footer>
</div>
</body>
</html>