<?php http_response_code(404); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page introuvable - UpcycleConnect</title>
    <link rel="stylesheet" href="/assets/css/styles.css">
    <style>
        .erreur-page { display:flex; flex-direction:column; align-items:center; justify-content:center; min-height:100vh; text-align:center; padding:2rem; }
        .erreur-code { font-size:6rem; font-weight:800; color:var(--premiere-couleur,#4caf50); line-height:1; }
        .erreur-titre { font-size:1.5rem; font-weight:700; margin:.5rem 0 1rem; }
        .erreur-desc { color:#888; margin-bottom:2rem; }
    </style>
</head>
<body>
    <div class="erreur-page">
        <p class="erreur-code">404</p>
        <h1 class="erreur-titre">Page introuvable</h1>
        <p class="erreur-desc">La page que vous cherchez n'existe pas ou a été déplacée.</p>
        <a href="/index.php" class="bouton bouton--principal">Retour à l'accueil</a>
    </div>
</body>
</html>
