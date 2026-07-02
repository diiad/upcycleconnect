<?php
// Dev local SANS Docker (MAMP) : copier ce fichier en stripe_config.local.php
// et y mettre la vraie clé Stripe. Ne JAMAIS committer stripe_config.local.php
// (il est dans .gitignore).
//
// Avec Docker : ne pas créer ce fichier — définir STRIPE_SECRET_KEY dans .env,
// docker-compose.yml la passe au conteneur front automatiquement.
define('STRIPE_SECRET_KEY', 'sk_test_VOTRE_CLE_ICI');
