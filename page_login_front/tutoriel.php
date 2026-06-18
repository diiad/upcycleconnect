<?php
session_start();
require_once 'traitements/session_info.php';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Tutoriel - UpcycleConnect</title>
    <style>
        .tutoriel-overlay {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background: rgba(0,0,0,0.85);
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .tutoriel-modal {
            background: white;
            border-radius: 1.5rem;
            max-width: 500px;
            width: 90%;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            animation: slideUp 0.3s ease;
        }
        @keyframes slideUp {
            from { transform: translateY(30px); opacity: 0; }
            to   { transform: translateY(0); opacity: 1; }
        }
        .tutoriel-modal__header {
            background: var(--premiere-couleur);
            color: white;
            padding: 1rem 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .tutoriel-modal__header h3 { margin: 0; font-size: 1.1rem; }
        .tutoriel-modal__close {
            background: none; border: none;
            color: white; font-size: 1.5rem; cursor: pointer;
        }
        .tutoriel-modal__body { padding: 1.5rem; }
        .tutoriel-step { display: none; }
        .tutoriel-step.active { display: block; }
        .tutoriel-step__title {
            font-weight: 700; font-size: 1.2rem;
            color: var(--premiere-couleur);
            margin-bottom: 1rem;
        }
        .tutoriel-step__image {
            background: var(--fond-clair);
            border-radius: 0.8rem;
            padding: 1rem;
            text-align: center;
            margin: 1rem 0;
        }
        .tutoriel-step__image i { font-size: 3rem; color: var(--premiere-couleur); }
        .tutoriel-step__content { line-height: 1.6; color: #444; }
        .tutoriel-modal__footer {
            padding: 1rem 1.5rem;
            border-top: 1px solid var(--couleur-bordure);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .tutoriel-progress { font-size: 0.8rem; color: #888; }
        .tutoriel-btn {
            background: var(--premiere-couleur);
            color: white; border: none;
            padding: 0.5rem 1.2rem;
            border-radius: 0.5rem;
            cursor: pointer; font-weight: 600;
        }
        .tutoriel-btn--skip { background: none; color: #999; }
        .btn-redemarrer {
            background: var(--premiere-couleur-claire);
            color: var(--premiere-couleur-foncee);
            border: none; padding: 0.5rem 1rem;
            border-radius: 0.5rem; cursor: pointer;
            font-weight: 600; margin-bottom: 1rem;
        }
    </style>
</head>
<body>

    <div class="tutoriel-overlay" id="tutoriel-overlay">
        <div class="tutoriel-modal">
            <div class="tutoriel-modal__header">
                <h3><i class='bx bx-rocket'></i> <?= __('tuto_bienvenue') ?></h3>
                <button class="tutoriel-modal__close" id="close-tutoriel">&times;</button>
            </div>
            <div class="tutoriel-modal__body">
                <div class="tutoriel-step active" data-step="1">
                    <div class="tutoriel-step__title"><?= __('tuto_e1_titre') ?></div>
                    <div class="tutoriel-step__image"><i class='bx bx-plus-circle'></i></div>
                    <div class="tutoriel-step__content">
                        <p><?= __('tuto_e1_p1') ?></p>
                        <p><?= __('tuto_e1_p2') ?></p>
                    </div>
                </div>
                <div class="tutoriel-step" data-step="2">
                    <div class="tutoriel-step__title"><?= __('tuto_e2_titre') ?></div>
                    <div class="tutoriel-step__image"><i class='bx bx-cube'></i></div>
                    <div class="tutoriel-step__content">
                        <p><?= __('tuto_e2_p1') ?></p>
                        <p><?= __('tuto_e2_p2') ?></p>
                    </div>
                </div>
                <div class="tutoriel-step" data-step="3">
                    <div class="tutoriel-step__title"><?= __('tuto_e3_titre') ?></div>
                    <div class="tutoriel-step__image"><i class='bx bx-calendar-event'></i></div>
                    <div class="tutoriel-step__content">
                        <p><?= __('tuto_e3_p1') ?></p>
                        <p><?= __('tuto_e3_p2') ?></p>
                    </div>
                </div>
                <div class="tutoriel-step" data-step="4">
                    <div class="tutoriel-step__title"><?= __('tuto_e4_titre') ?></div>
                    <div class="tutoriel-step__image"><i class='bx bx-leaf'></i></div>
                    <div class="tutoriel-step__content">
                        <p><?= __('tuto_e4_p1') ?></p>
                        <p><?= __('tuto_e4_p2') ?></p>
                    </div>
                </div>
            </div>
            <div class="tutoriel-modal__footer">
                <span class="tutoriel-progress"><?= __('tuto_etape') ?> <span id="current-step">1</span> / <span id="total-steps">4</span></span>
                <div>
                    <button class="tutoriel-btn tutoriel-btn--skip" id="skip-tutoriel"><?= __('tuto_passer') ?></button>
                    <button class="tutoriel-btn" id="next-tutoriel"><?= __('tuto_suivant') ?></button>
                </div>
            </div>
        </div>
    </div>

    <?php require_once 'includes/particulier_header.php'; ?>

    <main class="principal">

        <div class="accueil__bienvenue carte">
            <div class="accueil__bienvenue-texte">
                <h1 class="accueil__titre"><?= __('tuto_titre') ?></h1>
                <p><?= __('tuto_sous_titre') ?></p>
            </div>
            <i class='bx bx-help-circle' style="font-size:3rem; color:var(--premiere-couleur);"></i>
        </div>

        <div style="margin-bottom: 2rem;">
            <button class="btn-redemarrer" id="restart-tutoriel">
                <i class='bx bx-refresh'></i> <?= __('tuto_revoir') ?>
            </button>
        </div>

        <div class="accueil__section">
            <h2 class="section__titre"><?= __('tuto_guide') ?></h2>
            <div class="grille-cartes grille-cartes--deux">
                <div class="carte">
                    <i class='bx bx-purchase-tag' style="font-size:2rem; color:var(--premiere-couleur);"></i>
                    <h3 style="margin:0.5rem 0;"><?= __('tuto_c1_titre') ?></h3>
                    <p style="color:#666;"><?= __('tuto_c1_desc') ?></p>
                </div>
                <div class="carte">
                    <i class='bx bx-cube' style="font-size:2rem; color:var(--premiere-couleur);"></i>
                    <h3 style="margin:0.5rem 0;"><?= __('tuto_c2_titre') ?></h3>
                    <p style="color:#666;"><?= __('tuto_c2_desc') ?></p>
                </div>
                <div class="carte">
                    <i class='bx bx-calendar-event' style="font-size:2rem; color:var(--premiere-couleur);"></i>
                    <h3 style="margin:0.5rem 0;"><?= __('tuto_c3_titre') ?></h3>
                    <p style="color:#666;"><?= __('tuto_c3_desc') ?></p>
                </div>
                <div class="carte">
                    <i class='bx bx-leaf' style="font-size:2rem; color:var(--premiere-couleur);"></i>
                    <h3 style="margin:0.5rem 0;"><?= __('tuto_c4_titre') ?></h3>
                    <p style="color:#666;"><?= __('tuto_c4_desc') ?></p>
                </div>
            </div>
        </div>

    </main>

    <?php require_once 'includes/particulier_footer.php'; ?>
    <script src="assets/js/accueil.js"></script>
    <script>
        let currentStep = 1;
        const totalSteps = 4;
        const overlay   = document.getElementById('tutoriel-overlay');
        const steps     = document.querySelectorAll('.tutoriel-step');
        const nextBtn   = document.getElementById('next-tutoriel');
        const skipBtn   = document.getElementById('skip-tutoriel');
        const closeBtn  = document.getElementById('close-tutoriel');
        const restartBtn = document.getElementById('restart-tutoriel');

        document.getElementById('total-steps').textContent = totalSteps;

        function showStep(step) {
            steps.forEach((s, i) => s.classList.toggle('active', i + 1 === step));
            document.getElementById('current-step').textContent = step;
            nextBtn.textContent = step === totalSteps ? <?= json_encode(__('tuto_terminer')) ?> : <?= json_encode(__('tuto_suivant')) ?>;
        }

        function closeTutoriel() {
            overlay.style.display = 'none';
            fetch('traitements/tutoriel_vu.php', { method: 'POST' });
        }

        nextBtn.addEventListener('click', () => {
            if (currentStep < totalSteps) { currentStep++; showStep(currentStep); }
            else closeTutoriel();
        });
        skipBtn.addEventListener('click', closeTutoriel);
        closeBtn.addEventListener('click', closeTutoriel);
        restartBtn.addEventListener('click', () => {
            overlay.style.display = 'flex';
            currentStep = 1;
            showStep(1);
        });

        <?php if (($user['tutoriel_vu'] ?? 0) == 1): ?>
        overlay.style.display = 'none';
        <?php else: ?>
        showStep(1);
        <?php endif; ?>
    </script>
</body>
</html>
