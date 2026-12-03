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
    <!-- Colonne principale : formulaire d'inscription -->
    <div id="maincol">
        <h2>Créer un compte</h2>

        <div class="registration-form-container">
            <!-- Envoie les données en POST vers la route /client (méthode clientCreer) -->
            <form action="<?php echo url('/client'); ?>" method="POST" class="form-grid">

                <!-- Jeton de sécurité obligatoire pour un formulaire POST -->
                <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>" />

                <!-- Le name doit correspondre à $request->mail dans le contrôleur -->
                <label for="email">Identifiant (adresse mail)</label>
                <input type="email" id="email" name="mail" required>
                <br><br>

                <!-- Mot de passe (haché dans le contrôleur) -->
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required>
                <br><br>

                <label for="nom">Nom</label>
                <input type="text" id="nom" name="nom" required>
                <br><br>

                <!-- Lien pour les clients qui ont déjà un compte -->
                <div class="centre">
                    <p>Vous avez déjà un compte ?
                        <a href="<?php echo url('/connexion'); ?>">Se connecter</a>
                    </p>
                </div>

                <input type="submit" value="CRÉER COMPTE" class="submit-button">
            </form>
        </div>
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