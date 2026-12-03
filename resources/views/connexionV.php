

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Brit Hotel</title>
    <link rel='stylesheet' href="<?php echo url('/'); ?>/style/style.css" />
</head>

<body>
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

    <!-- CONTENU PAGE CONNEXION -->
    <main class="connexion-wrapper">

        <h1 class="connexion-titre">Bienvenue !</h1>

        <p class="connexion-description">
            Connectez-vous à votre espace Brit Hotel.
        </p>

        <form class="connexion-form" action="" method="POST">
             <input type="hidden" name="_token" value="<?php echo csrf_token() ?>"/>
            <div class="connexion-group">
                <label for="email">Adresse e-mail</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    placeholder="exemple@email.com"
                    required
                >
            </div>

            <div class="connexion-group">
                <label for="password">Mot de passe</label>
                <input
                    type="password"
                    id="password"
                    name="password"
                    placeholder="Votre mot de passe"
                    required
                >
            </div>

            <div class="connexion-forgot">
                <a href="#">
                    Mot de passe oublié ?
                </a>
            </div>

            <button type="submit" class="connexion-submit">
                Se connecter
            </button>

        </form>

        <div class="connexion-retour">
            <a href=<?php echo url('/client')?>>Vous n'avez pas de compte ? Créez en un </a><br>
            <a href="<?php echo url('/'); ?>">
                ← Retour à l'accueil
            </a>
        </div>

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

</body>
</html>
