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
                    <input type="hidden" id="type-utilisateur" name="role" value="particulier">

                    <?php if (isset($_GET['succes']) && $_GET['succes'] === 'inscrit'): ?>
                        <p class="connexion__succes">Compte créé avec succès ! Vous pouvez vous connecter.</p>
                    <?php endif; ?>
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

                <form action="traitements/inscription.php" method="POST" class="connexion__creation cache" id="creation-form">
                    <h1 class="connexion__titre">Créer un compte</h1>

                    <div class="connexion__onglets">
                         <span class="connexion__onglet actif" data-type="particulier">PARTICULIER</span>
                         <span class="connexion__onglet" data-type="pro">PROFESSIONNEL</span>
                    </div>
                    <input type="hidden" id="type-inscription" name="role" value="particulier">

                    <?php
                    $erreur_inscription = $_GET['erreur_inscription'] ?? null;
                    $messages_erreur = [
                        'champs'       => 'Veuillez remplir tous les champs.',
                        'email'        => 'Adresse email invalide.',
                        'mdp'          => 'Le mot de passe doit faire au moins 6 caractères.',
                        'api'          => 'Une erreur est survenue, veuillez réessayer.',
                        'email_exists' => 'Un compte particulier ou professionnel existe déjà avec cette adresse email.',
                    ];
                    if ($erreur_inscription && isset($messages_erreur[$erreur_inscription])): ?>
                        <p class="connexion__erreur"><?= $messages_erreur[$erreur_inscription] ?></p>
                    <?php endif; ?>

                    <div class="connexion__zone">
                        <i class='bx bx-user connexion__icone'></i>
                        <input type="text" name="nom" placeholder="Nom" class="connexion__champ" required>
                    </div>

                    <div class="connexion__zone">
                        <i class='bx bx-user connexion__icone'></i>
                        <input type="text" name="prenom" placeholder="Prénom" class="connexion__champ" required>
                    </div>

                    <div class="connexion__zone">
                        <i class='bx bx-envelope connexion__icone'></i>
                        <input type="email" name="email" placeholder="Email" class="connexion__champ" required>
                    </div>

                    <div class="connexion__zone">
                        <i class='bx bx-lock-alt connexion__icone'></i>
                        <input type="password" name="mdp" placeholder="Mot de passe (6 caractères min.)" class="connexion__champ" required>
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

    <script>
        const hash = window.location.hash;
        if (hash === '#inscription') {
            const connexionForm = document.getElementById('connexion-form');
            const creationForm = document.getElementById('creation-form');
            if (connexionForm && creationForm) {
                connexionForm.classList.remove('visible');
                connexionForm.classList.add('cache');
                creationForm.classList.remove('cache');
                creationForm.classList.add('visible');
            }
        }

        const ongletsConnexion = document.querySelectorAll('#connexion-form .connexion__onglet');
        const typeUtilisateur = document.getElementById('type-utilisateur');

        const ongletsCreation = document.querySelectorAll('#creation-form .connexion__onglet');
        const typeInscription = document.getElementById('type-inscription');

        function activerOnglet(onglets, champCache, ongletChoisi) {
            onglets.forEach(onglet => {
                onglet.classList.remove('actif');
            });
            ongletChoisi.classList.add('actif');
            if (champCache) {
                champCache.value = ongletChoisi.getAttribute('data-type');
            }
        }

        if (ongletsConnexion.length > 0 && typeUtilisateur) {
            ongletsConnexion.forEach(onglet => {
                onglet.addEventListener('click', function() {
                    activerOnglet(ongletsConnexion, typeUtilisateur, this);
                });
            });
        }

        if (ongletsCreation.length > 0 && typeInscription) {
            ongletsCreation.forEach(onglet => {
                onglet.addEventListener('click', function() {
                    activerOnglet(ongletsCreation, typeInscription, this);
                });
            });
        }

        const creerCompte = document.getElementById('creer-compte');
        const connecter = document.getElementById('connecter');
        const connexionForm = document.getElementById('connexion-form');
        const creationForm = document.getElementById('creation-form');
        const motDePasseOublie = document.getElementById('mot-de-passe-oublie');

        if (creerCompte) {
            creerCompte.addEventListener('click', () => {
                connexionForm.classList.remove('visible');
                connexionForm.classList.add('cache');
                creationForm.classList.remove('cache');
                creationForm.classList.add('visible');
            });
        }

        if (connecter) {
            connecter.addEventListener('click', () => {
                creationForm.classList.remove('visible');
                creationForm.classList.add('cache');
                connexionForm.classList.remove('cache');
                connexionForm.classList.add('visible');
            });
        }

        if (motDePasseOublie) {
            motDePasseOublie.addEventListener('click', (e) => {
                e.preventDefault();
                alert('Fonctionnalité "Mot de passe oublié" en cours de développement.');
            });
        }
    </script>
    <script src="assets/js/http.js"></script>
    <script src="assets/js/main.js"></script>
</body>
</html>