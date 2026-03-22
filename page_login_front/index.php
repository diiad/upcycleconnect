<?php
require_once 'traitements/login.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Connexion - UpcycleConnect</title>
</head>
<body>
    <div class="connexion">
        <div class="connexion__contenu">
            <div class="connexion__image">
                <img src="assets/img/logo-recyclage.png" alt="Logo UpcycleConnect">
            </div>

            <div class="connexion__formulaires">
                <form action="" method="post" class="connexion__inscription visible" id="connexion-form">
                    <h1 class="connexion__titre">Connexion</h1>

                    <div class="connexion__onglets">
                        <span class="connexion__onglet actif" data-type="particulier">PARTICULIER</span>
                        <span class="connexion__onglet" data-type="pro">PROFESSIONNEL</span>
                        <span class="connexion__onglet" data-type="salarie">SALARIÉ</span>
                    </div>
                    <input type="hidden" id="type-utilisateur" value="particulier">

                    <?php if ($erreur): ?>
                        <p class="connexion__erreur"><?= htmlspecialchars($erreur) ?></p>
                    <?php endif; ?>

                    <div class="connexion__zone">
                        <i class='bx bx-envelope connexion__icone'></i>
                        <input type="email" name="email" placeholder="Votre email" class="connexion__champ">
                    </div>

                    <div class="connexion__zone">
                        <i class='bx bx-lock-alt connexion__icone'></i>
                        <input type="password" name="mdp" placeholder="Mot de passe" class="connexion__champ">
                    </div>

                    <a href="#" class="connexion__oublie" id="mot-de-passe-oublie">Mot de passe oublié ?</a>

                    <button type="submit" class="connexion__bouton">SE CONNECTER</button>

                    <div>
                        <span class="connexion__compte">Pas encore de compte ?</span>
                        <span class="connexion__inscription-lien" id="creer-compte">S'inscrire</span>
                    </div>
                </form>

                <form action="" class="connexion__creation cache" id="creation-form">
                    <h1 class="connexion__titre">Créer un compte</h1>

                    <div class="connexion__onglets">
                         <span class="connexion__onglet actif" data-type="particulier">PARTICULIER</span>
                         <span class="connexion__onglet" data-type="pro">PROFESSIONNEL</span>
                         <span class="connexion__onglet" data-type="salarie">SALARIÉ</span>
                    </div>
                     <input type="hidden" id="type-inscription" value="particulier">

                    <div class="connexion__zone">
                        <i class='bx bx-user connexion__icone'></i>
                        <input type="text" placeholder="Nom complet" class="connexion__champ">
                    </div>

                    <div class="connexion__zone">
                        <i class='bx bx-envelope connexion__icone'></i>
                        <input type="email" placeholder="Email" class="connexion__champ">
                    </div>

                    <div class="connexion__zone">
                        <i class='bx bx-lock-alt connexion__icone'></i>
                        <input type="password" placeholder="Mot de passe" class="connexion__champ">
                    </div>

                    <button type="submit" class="connexion__bouton">S'INSCRIRE</button>

                    <div>
                        <span class="connexion__compte">Déjà un compte ?</span>
                        <span class="connexion__connexion-lien" id="connecter">Se connecter</span>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="assets/js/http.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>
