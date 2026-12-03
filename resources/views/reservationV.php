<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Réserver - Brit Hôtel</title>
    <link rel='stylesheet' href="<?php echo url('/'); ?>/style/style.css" />
</head>
<body>
<div id="pagewidth">

    <!-- En-tête avec le logo -->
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

    <div id="maincol">
        <h2>Réserver des chambres</h2>

        <!-- Formulaire 1 : choix de l'hôtel et de la période (GET) -->
        <form method="GET" action="<?php echo url('/reservation'); ?>">

            <!-- Liste déroulante alimentée par $lesHotels (envoyé par le contrôleur) -->
            <label for="hotel_id">Hôtel</label>
            <select name="hotel_id" id="hotel_id" required>
                <?php
                foreach ($lesHotels as $unHotel) {
                    // 'selected' garde l'hôtel choisi après l'envoi du formulaire
                    $selected = ($unHotel->id == request('hotel_id')) ? 'selected' : '';
                    echo "<option value='" . $unHotel->id . "' $selected>" . $unHotel->nom . "</option>";
                }
                ?>
            </select>
            <br><br>

            <!-- request('...') réaffiche la valeur saisie après l'envoi -->
            <label for="datedebut">Date de début</label>
            <input type="date" id="datedebut" name="datedebut" value="<?php echo request('datedebut'); ?>" required>
            <br><br>

            <label for="datefin">Date de fin</label>
            <input type="date" id="datefin" name="datefin" value="<?php echo request('datefin'); ?>" required>
            <br><br>

            <input type="submit" value="VOIR LES CHAMBRES DISPONIBLES">
        </form>

        <!-- Formulaire 2 : choix des chambres (POST), affiché seulement s'il y a des chambres libres -->
        <?php if (count($lesChambresDispos) > 0): ?>

            <h2>Chambres disponibles</h2>
            <p>
                Du <?php echo date('d/m/y', strtotime(request('datedebut'))); ?>
                au <?php echo date('d/m/y', strtotime(request('datefin'))); ?>
            </p>

            <!-- Envoie la réservation à reservationCreer -->
            <form method="POST" action="<?php echo url('/reservation'); ?>">

                <!-- Jeton de sécurité obligatoire en POST -->
                <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">

                <!-- Champs cachés : on renvoie l'hôtel et les dates choisis au 1er formulaire -->
                <input type="hidden" name="hotel_id" value="<?php echo request('hotel_id'); ?>">
                <input type="hidden" name="datedebut" value="<?php echo request('datedebut'); ?>">
                <input type="hidden" name="datefin" value="<?php echo request('datefin'); ?>">

                <p>Sélectionner des chambres</p>

                <!-- Une case à cocher par chambre libre.
                     chambre_ids[] envoie un tableau, lu par $request->input('chambre_ids') -->
                <?php foreach ($lesChambresDispos as $uneChambre): ?>
                    <label style="min-width:0; margin-right:10px;">
                        <input type="checkbox" name="chambre_ids[]" value="<?php echo $uneChambre->id; ?>">
                        <?php echo $uneChambre->numero; ?>
                    </label>
                <?php endforeach; ?>

                <br><br>
                <input type="submit" value="Enregistrer la réservation">
            </form>

        <!-- Un hôtel est choisi mais aucune chambre n'est libre -->
        <?php elseif (request('hotel_id')): ?>
            <p class="error">Aucune chambre disponible sur cette période.</p>
        <?php endif; ?>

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