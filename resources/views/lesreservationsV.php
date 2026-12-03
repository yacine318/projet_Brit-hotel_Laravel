<!-- RESERVATION DU CLIENT CONNECTÉ -->

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brit Hotel - Souriez, c'est un Brit Hotel</title>
    <link rel="stylesheet" href="<?php echo url('/'); ?>/style/style.css">
    <!-- Google Fonts pour une typographie propre -->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>

    <!-- En-tête / Navigation -->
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
        <main>
           <?php
                if ($lesReservations->isEmpty()) {
                    echo "<p class='no-reservation'>Vous n'avez aucune réservation pour le moment.</p>";
                } else {
                    foreach ($lesReservations as $uneR) {
                        echo "<div class='reservation-card'>";
                        echo "<p><strong>Hôtel :</strong> " . $uneR->hotel->nom . " — " . $uneR->hotel->rue1 . ", " . $uneR->hotel->cp . " " . $uneR->hotel->ville . "</p>";
                        echo "<p><strong>Séjour :</strong> Du " . $uneR->datedebut . " au " . $uneR->datefin . "</p>";
                        echo "<p><strong>Chambres :</strong> ";
                        foreach ($uneR->chambres as $uneC) {
                            echo "n°" . $uneC->numero . " ";
                        }
                        echo "</p>";
                        echo "</div>";
                    }
                }
            ?>
        </main>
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