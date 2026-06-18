<?php
// Page publique, pas de session requise
session_start();
require_once 'lang/lang.php';
$succes = false;
$erreur = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = __('mdp_erreur');
    } else {
        // Appel API de réinitialisation si la route existe
        require_once 'back/Http.php';
        $response = Http::post('http://localhost:8080/reset-password', ['email' => $email]);
        // On affiche toujours le succès pour ne pas révéler si l'email existe
        $succes = true;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Mot de passe oublié - UpcycleConnect</title>
    <style>
        .reset-container { max-width: 500px; margin: 0 auto; }
        .reset-card {
            background: white;
            border-radius: 1rem;
            padding: 2rem;
            border: 1px solid var(--couleur-bordure);
            text-align: center;
        }
        .reset-icon {
            width: 5rem; height: 5rem;
            background: var(--premiere-couleur-claire);
            border-radius: 50%;
            display: flex;
            align-items: center; justify-content: center;
            margin: 0 auto 1.5rem;
        }
        .reset-icon i { font-size: 2.5rem; color: var(--premiere-couleur); }
        .reset-title { font-size: 1.3rem; font-weight: 700; margin-bottom: 0.5rem; }
        .reset-desc { color: #666; margin-bottom: 1.5rem; }
        .reset-form .form-group { margin-bottom: 1rem; text-align: left; }
        .reset-form label { display: block; font-weight: 600; margin-bottom: 0.5rem; }
        .reset-form input {
            width: 100%; padding: 0.8rem;
            border: 1px solid var(--couleur-bordure);
            border-radius: 0.5rem; outline: none;
            box-sizing: border-box;
        }
        .reset-form input:focus { border-color: var(--premiere-couleur); }
        .btn-reset {
            width: 100%; background: var(--premiere-couleur);
            color: white; border: none;
            padding: 0.8rem; border-radius: 0.5rem;
            font-weight: 600; cursor: pointer; margin-top: 0.5rem;
        }
        .btn-reset:hover { background: var(--premiere-couleur-foncee); }
        .back-link { display: inline-block; margin-top: 1rem; color: var(--premiere-couleur); text-decoration: none; }
        .msg-succes {
            background: #e8f5e9; color: #2e7d32;
            padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;
        }
        .msg-erreur {
            background: #fdecea; color: #c62828;
            padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem;
        }
    </style>
</head>
<body>
    <main class="principal" style="display:flex; align-items:center; justify-content:center; min-height:calc(100vh - 5rem);">
        <div class="reset-container">
            <div class="reset-card">
                <div class="reset-icon"><i class='bx bx-lock-alt'></i></div>
                <h1 class="reset-title"><?= __('mdp_titre') ?></h1>
                <p class="reset-desc"><?= __('mdp_desc') ?></p>

                <?php if ($succes): ?>
                    <div class="msg-succes">
                        <i class='bx bx-check-circle'></i> <?= __('mdp_succes') ?>
                    </div>
                    <a href="index.php" class="back-link"><i class='bx bx-arrow-back'></i> <?= __('mdp_retour') ?></a>
                <?php else: ?>
                    <?php if ($erreur): ?>
                        <div class="msg-erreur"><i class='bx bx-error-circle'></i> <?= htmlspecialchars($erreur) ?></div>
                    <?php endif; ?>
                    <form class="reset-form" method="POST">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="<?= __('mdp_email_ph') ?>" required>
                        </div>
                        <button type="submit" class="btn-reset"><i class='bx bx-send'></i> <?= __('mdp_envoyer') ?></button>
                    </form>
                    <a href="index.php" class="back-link"><i class='bx bx-arrow-back'></i> <?= __('mdp_retour') ?></a>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <footer class="pied-page" style="margin-top:0;">
        <div class="pied-page__copyright">
            <p>© 2025 UpcycleConnect - Tous droits réservés</p>
        </div>
    </footer>
</body>
</html>
