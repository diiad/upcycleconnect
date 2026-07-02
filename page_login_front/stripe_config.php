<?php
// Clé secrète Stripe : variable d'env STRIPE_SECRET_KEY (Docker, via .env)
// sinon fichier local stripe_config.local.php (dev sans Docker, gitignored).
if (!defined('STRIPE_SECRET_KEY')) {
    $envKey = getenv('STRIPE_SECRET_KEY');
    if ($envKey) {
        define('STRIPE_SECRET_KEY', $envKey);
    } elseif (file_exists(__DIR__ . '/stripe_config.local.php')) {
        require __DIR__ . '/stripe_config.local.php';
    } else {
        define('STRIPE_SECRET_KEY', null);
    }
}
