<?php
session_start();
require_once 'traitements/session_info.php';
if (($user['role'] ?? '') !== 'pro') {
    header('Location: index.php');
    exit;
}

$token   = $_SESSION['token'] ?? null;
$id_user = $_SESSION['id_user'] ?? '';

$succes = $_GET['succes'] ?? null;
$erreur = $_GET['erreur'] ?? null;

$rPubs = Http::get("http://localhost:8080/users/{$id_user}/publicites", [], $token);
$pubs  = is_array($rPubs['data'] ?? null) ? $rPubs['data'] : [];

function badgePub(string $s): array {
    return match($s) {
        'validee'    => ['actif',    'bx-check-circle', 'Validée — paiement requis'],
        'refusee'    => ['inactif',  'bx-x-circle',     'Refusée'],
        'active'     => ['dispo',    'bx-broadcast',    'Active'],
        default      => ['en-cours', 'bx-time',         'En attente'],
    };
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Mes publicités - UpcycleConnect</title>
    <style>
        .pub-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 1.25rem; }
        .pub-card {
            background: white; border-radius: 1rem;
            border: 1px solid var(--couleur-bordure); overflow: hidden;
        }
        .pub-img { width: 100%; height: 140px; object-fit: cover; background: #f0f0f0; display: block; }
        .pub-img-placeholder {
            width: 100%; height: 140px; background: #f5f5f5;
            display: flex; align-items: center; justify-content: center;
            color: #ccc; font-size: 2rem;
        }
        .pub-body { padding: 1rem; }
        .pub-lien { font-size: .78rem; color: #888; word-break: break-all; margin: .25rem 0 .75rem; }
        .pub-actions { display: flex; gap: .5rem; flex-wrap: wrap; margin-top: .75rem; }
        .btn-payer-pub {
            display: inline-flex; align-items: center; gap: .35rem;
            padding: .45rem 1rem; border-radius: .6rem;
            background: var(--premiere-couleur); color: white;
            font-weight: 700; font-size: .82rem; border: none; cursor: pointer;
            text-decoration: none; transition: background .2s;
        }
        .btn-payer-pub:hover { background: var(--premiere-couleur-foncee); }
        .btn-suppr-pub {
            display: inline-flex; align-items: center; gap: .35rem;
            padding: .45rem .75rem; border-radius: .6rem;
            background: #fdecea; color: #c62828;
            font-weight: 600; font-size: .82rem; border: none; cursor: pointer;
            transition: background .2s;
        }
        .btn-suppr-pub:hover { background: #ffcdd2; }
        .prix-badge {
            display: inline-flex; align-items: center; gap: .3rem;
            padding: .2rem .65rem; border-radius: 2rem;
            background: #fff8e1; color: #f57f17;
            font-size: .75rem; font-weight: 700;
        }
    </style>
</head>
<body>
    <?php require_once 'includes/professionnel_header.php'; ?>
    <main class="principal">

        <div class="accueil__bienvenue carte">
            <div>
                <h1 class="accueil__titre">Mes publicités</h1>
                <p style="margin:0; color:#666;">Créez une bannière publicitaire visible par tous les membres.</p>
            </div>
            <i class='bx bx-broadcast' style="font-size:2.5rem; color:var(--premiere-couleur);"></i>
        </div>

        <?php if ($succes === 'cree'): ?>
            <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Demande envoyée. Elle sera visible une fois validée par un admin et payée.</div>
        <?php elseif ($succes === 'paye'): ?>
            <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Paiement confirmé ! Votre bannière est maintenant active.</div>
        <?php elseif ($succes === 'supprime'): ?>
            <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Publicité supprimée.</div>
        <?php elseif ($erreur === 'upload'): ?>
            <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Erreur lors de l'upload de l'image.</div>
        <?php elseif ($erreur === 'api'): ?>
            <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Erreur de communication avec l'API.</div>
        <?php elseif ($erreur === 'champs'): ?>
            <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Veuillez remplir tous les champs.</div>
        <?php endif; ?>

        <!-- Explications -->
        <div class="carte" style="margin-bottom:1.5rem;">
            <div style="display:grid; grid-template-columns:repeat(auto-fit,minmax(180px,1fr)); gap:1rem; text-align:center;">
                <div>
                    <i class='bx bx-upload' style="font-size:1.8rem; color:var(--premiere-couleur);"></i>
                    <p style="margin:.4rem 0 0; font-size:.85rem; font-weight:600;">1. Soumettez</p>
                    <p style="margin:0; font-size:.78rem; color:#888;">Image + lien de destination</p>
                </div>
                <div>
                    <i class='bx bx-check-shield' style="font-size:1.8rem; color:#1976d2;"></i>
                    <p style="margin:.4rem 0 0; font-size:.85rem; font-weight:600;">2. Validation admin</p>
                    <p style="margin:0; font-size:.78rem; color:#888;">Sous 24-48h</p>
                </div>
                <div>
                    <i class='bx bx-credit-card' style="font-size:1.8rem; color:#2e7d32;"></i>
                    <p style="margin:.4rem 0 0; font-size:.85rem; font-weight:600;">3. Payez <span class="prix-badge">100–500 €</span></p>
                    <p style="margin:0; font-size:.78rem; color:#888;">Prix fixé par l'admin</p>
                </div>
                <div>
                    <i class='bx bx-tv' style="font-size:1.8rem; color:#e65100;"></i>
                    <p style="margin:.4rem 0 0; font-size:.85rem; font-weight:600;">4. En ligne !</p>
                    <p style="margin:0; font-size:.78rem; color:#888;">Visible sur l'accueil</p>
                </div>
            </div>
        </div>

        <!-- Bouton créer -->
        <div style="display:flex; justify-content:flex-end; margin-bottom:1.25rem;">
            <button class="bouton bouton--primaire" id="btn-creer-pub">
                <i class='bx bx-plus'></i> Nouvelle publicité
            </button>
        </div>

        <!-- Liste -->
        <?php if (empty($pubs)): ?>
            <div class="carte" style="text-align:center; padding:3rem 1rem; color:#aaa;">
                <i class='bx bx-broadcast' style="font-size:3rem; display:block; margin-bottom:.75rem;"></i>
                <p>Aucune publicité pour l'instant. Créez votre première bannière !</p>
            </div>
        <?php else: ?>
        <div class="pub-grid">
            <?php foreach ($pubs as $p):
                [$cls, $ico, $lbl] = badgePub($p['statut'] ?? 'en_attente');
            ?>
            <div class="pub-card">
                <?php if (!empty($p['image_url'])): ?>
                    <img src="<?= htmlspecialchars($p['image_url']) ?>" alt="Bannière" class="pub-img">
                <?php else: ?>
                    <div class="pub-img-placeholder"><i class='bx bx-image'></i></div>
                <?php endif; ?>
                <div class="pub-body">
                    <span class="badge-statut <?= $cls ?>"><i class='bx <?= $ico ?>'></i> <?= $lbl ?></span>
                    <?php if (!empty($p['lien'])): ?>
                    <p class="pub-lien"><i class='bx bx-link-external'></i> <?= htmlspecialchars($p['lien']) ?></p>
                    <?php endif; ?>
                    <?php $px = (float)($p['prix'] ?? 0); ?>
                    <p style="font-size:.85rem; font-weight:700; color:var(--premiere-couleur); margin:.25rem 0 .5rem;">
                        <?= $px > 0 ? number_format($px, 2, ',', ' ') . ' €' : '<span style="color:#aaa;font-weight:500;">Prix à définir par l\'admin</span>' ?>
                    </p>
                    <div class="pub-actions">
                        <?php if (($p['statut'] ?? '') === 'validee'): ?>
                            <form method="POST" action="traitements/publicite_stripe_checkout.php">
                                <input type="hidden" name="id_pub" value="<?= htmlspecialchars($p['id_pub'] ?? '') ?>">
                                <input type="hidden" name="prix"   value="<?= htmlspecialchars((string)$px) ?>">
                                <button type="submit" class="btn-payer-pub">
                                    <i class='bx bx-credit-card'></i> Payer <?= number_format($px, 2, ',', ' ') ?> €
                                </button>
                            </form>
                        <?php endif; ?>
                        <?php if (($p['statut'] ?? '') !== 'active'): ?>
                            <form method="POST" action="traitements/publicite_delete.php"
                                  onsubmit="return confirm('Supprimer cette publicité ?')">
                                <input type="hidden" name="id_pub" value="<?= htmlspecialchars($p['id_pub'] ?? '') ?>">
                                <button type="submit" class="btn-suppr-pub"><i class='bx bx-trash'></i></button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

    </main>

    <!-- Modal créer -->
    <div id="modal-pub" class="modal" style="display:none;">
        <div class="modal__contenu">
            <span class="modal__fermer" id="fermer-pub">&times;</span>
            <h2><i class='bx bx-broadcast'></i> Nouvelle publicité</h2>
            <form method="POST" action="traitements/publicite_create.php" enctype="multipart/form-data">
                <span class="modal-label">Image de la bannière *</span>
                <div class="champ-groupe" style="grid-template-columns:max-content 1fr;">
                    <i class='bx bx-image'></i>
                    <input type="file" name="image" accept="image/jpeg,image/png,image/webp,image/gif" required>
                </div>
                <p style="font-size:.75rem; color:#888; margin:.3rem 0 .75rem;">Format recommandé : 1200×300 px, JPG/PNG/WEBP — max 2 Mo</p>

                <span class="modal-label">Lien de destination</span>
                <div class="champ-groupe">
                    <i class='bx bx-link'></i>
                    <input type="url" name="lien" placeholder="https://monsite.com (optionnel)">
                </div>

                <p style="font-size:.78rem; color:#888; background:#f5f5f5; border-radius:.5rem; padding:.6rem .75rem; margin:.25rem 0 .75rem;">
                    <i class='bx bx-info-circle'></i> Le prix sera fixé par l'administration en fonction de la durée souhaitée (entre <strong>100 €</strong> et <strong>500 €</strong>).
                </p>

                <div class="champ-row">
                    <div>
                        <span class="modal-label">Date de début souhaitée</span>
                        <div class="champ-groupe">
                            <i class='bx bx-calendar'></i>
                            <input type="date" name="date_debut" min="<?= date('Y-m-d') ?>">
                        </div>
                    </div>
                    <div>
                        <span class="modal-label">Date de fin souhaitée</span>
                        <div class="champ-groupe">
                            <i class='bx bx-calendar-check'></i>
                            <input type="date" name="date_fin" min="<?= date('Y-m-d') ?>">
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn-submit"><i class='bx bx-send'></i> Soumettre la demande</button>
            </form>
        </div>
    </div>

    <?php require_once 'includes/professionnel_footer.php'; ?>
    <script src="assets/js/main.js"></script>
    <script>
    const btnCreer = document.getElementById('btn-creer-pub');
    const modal    = document.getElementById('modal-pub');
    const fermer   = document.getElementById('fermer-pub');
    btnCreer.addEventListener('click', () => modal.style.display = 'flex');
    fermer.addEventListener('click',   () => modal.style.display = 'none');
    window.addEventListener('click', e => { if (e.target === modal) modal.style.display = 'none'; });

    </script>
</body>
</html>
