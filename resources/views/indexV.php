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
    <!-- Section Héro -->
    <section class="hero">
        <div class="container hero-content">
            <h1>Bienvenue chez Brit Hotel</h1>
            <p>Un réseau d'hôtels indépendants français, ancré en Bretagne et à travers toute la France. 2, 3 et 4 étoiles pour un séjour sur mesure.</p>
            <div class="hero-buttons">
                <a href="#" class="btn btn-primary">Trouver un hôtel</a>
                <a href="#" class="btn btn-secondary">Découvrir nos gammes</a>
            </div>
        </div>
    </section>

    <!-- Section Gammes -->
    <section class="gamme-section">
        <div class="container">
            <h2 class="section-title">Trois gammes, un même esprit</h2>
            <div class="gamme-grid">
                <!-- Carte Essentiel -->
                <article class="gamme-card">
                    <div class="gamme-icon essentiel-icon">★</div>
                    <h3>Brit Hotel Essentiel</h3>
                    <p>L'essentiel pour bien dormir. Des hôtels 2 étoiles économiques, confortables et pratiques pour les voyageurs attentifs à leur budget.</p>
                    <a href="#" class="gamme-link">En savoir plus →</a>
                </article>

                <!-- Carte Confort -->
                <article class="gamme-card">
                    <div class="gamme-icon confort-icon">★★</div>
                    <h3>Brit Hotel Confort</h3>
                    <p>Le bon équilibre entre confort et prix. Des établissements 2 et 3 étoiles avec des services pensés pour un séjour agréable.</p>
                    <a href="#" class="gamme-link">En savoir plus →</a>
                </article>

                <!-- Carte Privilège -->
                <article class="gamme-card">
                    <div class="gamme-icon privilege-icon">★★★</div>
                    <h3>Brit Hotel Privilège</h3>
                    <p>L'excellence à la française. Des hôtels 3 et 4 étoiles avec des prestations haut de gamme pour un séjour inoubliable.</p>
                    <a href="#" class="gamme-link">En savoir plus →</a>
                </article>
            </div>
        </div>
    </section>

    <!-- Section Pourquoi Brit Hotel -->
    <section class="why-section">
        <div class="container why-container">
            <div class="why-text">
                <h2>Pourquoi choisir Brit Hotel ?</h2>
                <ul class="why-list">
                    <li><strong>Un ancrage breton :</strong> Né en Bretagne, Brit Hotel cultive l'authenticité et la convivialité.</li>
                    <li><strong>Des hôtels indépendants :</strong> Chaque établissement garde son caractère unique.</li>
                    <li><strong>Un réseau national :</strong> Plus de 150 hôtels partout en France.</li>
                    <li><strong>La garantie d'un accueil chaleureux :</strong> « Souriez, c'est un Brit Hotel ».</li>
                </ul>
            </div>
            <div class="why-visual">
                <div class="visual-badge">
                    <span class="badge-number">150+</span>
                    <span class="badge-label">Hôtels en France</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Section Recherche / CTA -->
    <section class="cta-section">
        <div class="container cta-container">
            <h2>Prêt à réserver votre prochain séjour ?</h2>
            <p>Trouvez l'hôtel Brit Hotel idéal parmi notre réseau.</p>
            <a href="#" class="btn btn-primary btn-large">Rechercher un hôtel</a>
        </div>
    </section>

    <!-- Pied de page -->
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

</body>
</html>