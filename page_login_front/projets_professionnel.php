<?php
session_start();
require_once 'traitements/session_info.php';
if (($user['role'] ?? '') !== 'pro') {
    header('Location: index.php');
    exit;
}


$id_user = $_SESSION['id_user'] ?? '';
$token   = $_SESSION['token']   ?? null;

// détail projet
$projet_id = trim($_GET['projet'] ?? '');
if ($projet_id) {
    $rProjet  = Http::get('http://localhost:8080/projets/' . urlencode($projet_id), [], $token);
    $rEtapes  = Http::get('http://localhost:8080/projets/' . urlencode($projet_id) . '/etapes', [], $token);

    $projet = $rProjet['data'] ?? null;
    $etapes = is_array($rEtapes['data'] ?? null) ? $rEtapes['data'] : [];

    // sécurité : le projet appartient bien au pro connecté
    if (!$projet || ($projet['id_user'] ?? '') !== $id_user) {
        header('Location: projets_professionnel.php');
        exit;
    }

    $nb_total = count($etapes);
    $nb_fait  = count(array_filter($etapes, fn($e) => !empty($e['est_fait'])));
    $termine  = $nb_total > 0 && $nb_fait === $nb_total;
    $pct      = $nb_total > 0 ? round($nb_fait / $nb_total * 100) : 0;

    $edit_projet = isset($_GET['editer']);
}

// vue liste
if (!$projet_id) {
    $rProjets = Http::get('http://localhost:8080/users/' . urlencode($id_user) . '/projets', [], $token);
    $projets  = is_array($rProjets['data'] ?? null) ? $rProjets['data'] : [];

    // étapes + progression
    $progressions = [];
    foreach ($projets as $p) {
        $rE = Http::get('http://localhost:8080/projets/' . urlencode($p['id_projet']) . '/etapes', [], $token);
        $et = is_array($rE['data'] ?? null) ? $rE['data'] : [];
        $total = count($et);
        $fait  = count(array_filter($et, fn($e) => !empty($e['est_fait'])));
        $progressions[$p['id_projet']] = ['total' => $total, 'fait' => $fait];
    }

    usort($projets, fn($a, $b) =>
        strtotime($b['date_creation'] ?? '0') - strtotime($a['date_creation'] ?? '0')
    );
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Mes Projets - UpcycleConnect Pro</title>
    <style>
        /* --- liste projets --- */
        .projets-grille {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1.25rem;
        }
        .projet-carte {
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 2px 10px rgba(0,0,0,0.07);
            padding: 1.4rem;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            transition: box-shadow 0.2s, transform 0.2s;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            border: 2px solid transparent;
        }
        .projet-carte:hover { box-shadow: 0 6px 20px rgba(0,0,0,0.12); transform: translateY(-2px); }
        .projet-carte.termine { border-color: #4caf50; }
        .projet-carte__titre { font-size: 1.05rem; font-weight: 700; color: #1a1a1a; margin: 0; }
        .projet-carte__badge {
            display: inline-flex; align-items: center; gap: 0.3rem;
            padding: 0.2rem 0.7rem; border-radius: 2rem;
            font-size: 0.75rem; font-weight: 600;
        }
        .badge-encours { background: #fff3e0; color: #e65100; }
        .badge-termine { background: #e8f5e9; color: #2e7d32; }
        .badge-vide    { background: #f5f5f5; color: #888; }
        .progress-bar-wrap {
            background: #eee;
            border-radius: 2rem;
            height: 8px;
            overflow: hidden;
        }
        .progress-bar-fill {
            height: 100%;
            border-radius: 2rem;
            background: linear-gradient(90deg, #66bb6a, #2e7d32);
            transition: width 0.4s ease;
        }
        .progress-label { font-size: 0.8rem; color: #888; display: flex; justify-content: space-between; }
        .projet-carte__desc { font-size: 0.85rem; color: #666; }
        .projet-carte__actions { display: flex; gap: 0.5rem; margin-top: auto; padding-top: 0.5rem; border-top: 1px solid #f0f0f0; }
        .projet-carte--promo { border-color: var(--premiere-couleur); border-width: 2px; }
        .bouton--xs { font-size: 0.8rem; padding: 0.3rem 0.7rem; display: inline-flex; align-items: center; gap: 0.3rem; border-radius: 0.5rem; border: none; cursor: pointer; }

        /* --- vue détail / checklist --- */
        .checklist-wrap { max-width: 640px; }
        .checklist-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.85rem 1rem;
            background: #fff;
            border-radius: 0.75rem;
            box-shadow: 0 1px 6px rgba(0,0,0,0.06);
            margin-bottom: 0.6rem;
            transition: background 0.2s;
        }
        .checklist-item.fait { background: #f1f8f1; }
        .checklist-item__titre {
            flex: 1;
            font-size: 0.95rem;
            font-weight: 500;
            color: #222;
        }
        .checklist-item.fait .checklist-item__titre {
            text-decoration: line-through;
            color: #aaa;
        }
        .checklist-checkbox {
            width: 22px; height: 22px; flex-shrink: 0;
            accent-color: #4caf50;
            cursor: pointer;
        }
        .add-etape-form {
            display: flex; gap: 0.6rem; align-items: center;
            margin-top: 1rem;
        }
        .add-etape-form input[type="text"] {
            flex: 1;
            padding: 0.65rem 0.9rem;
            border: 1.5px solid #ddd;
            border-radius: 0.6rem;
            font-size: 0.95rem;
        }
        .add-etape-form input[type="text"]:focus { border-color: #4caf50; outline: none; }
        .projet-entete {
            display: flex; align-items: center; gap: 1rem;
            flex-wrap: wrap; margin-bottom: 1.5rem;
        }
        .progress-cercle {
            width: 60px; height: 60px; border-radius: 50%;
            background: conic-gradient(#4caf50 calc(var(--pct) * 1%), #eee 0);
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .progress-cercle span {
            font-size: 0.8rem; font-weight: 700; color: #2e7d32;
            background: #fff; border-radius: 50%;
            width: 44px; height: 44px;
            display: flex; align-items: center; justify-content: center;
        }
        /* modal */
        .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.45); z-index: 999; align-items: center; justify-content: center; }
        .modal-overlay.ouvert { display: flex; }
        .modal-boite { background: #fff; border-radius: 1rem; padding: 2rem; width: 100%; max-width: 480px; box-shadow: 0 16px 48px rgba(0,0,0,0.2); }
        .modal-boite h3 { margin: 0 0 1.25rem; font-size: 1.1rem; }
        .form-champ { display: flex; flex-direction: column; gap: 0.3rem; margin-bottom: 1rem; }
        .form-champ label { font-size: 0.85rem; font-weight: 600; color: #444; }
        .form-champ input, .form-champ select, .form-champ textarea {
            padding: 0.6rem 0.8rem; border: 1.5px solid #ddd; border-radius: 0.5rem;
            font-size: 0.95rem; width: 100%; box-sizing: border-box;
        }
        .form-champ input:focus, .form-champ textarea:focus { border-color: #4caf50; outline: none; }
        .form-champ textarea { resize: vertical; min-height: 80px; }
        .form-actions { display: flex; gap: 0.75rem; justify-content: flex-end; margin-top: 0.5rem; }
    </style>
</head>
<body>
    <?php require_once 'includes/professionnel_header.php'; ?>

    <main class="principal">

        <?php $succes = $_GET['succes'] ?? ''; $erreur = $_GET['erreur'] ?? ''; ?>
        <?php if ($succes === 'projet_cree'):   ?><div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Projet créé !</div>
        <?php elseif ($succes === 'projet_modifie'): ?><div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Projet mis à jour.</div>
        <?php elseif ($succes === 'projet_supprime'): ?><div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Projet supprimé.</div>
        <?php elseif ($succes === 'etape_ajoutee'): ?><div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Étape ajoutée.</div>
        <?php elseif ($succes === 'promo'): ?><div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Vitrine mise à jour.</div>
        <?php elseif ($succes === 'etape_cochee'): ?><!-- silencieux -->
        <?php elseif ($erreur !== ''): ?><div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Une erreur est survenue.</div>
        <?php endif; ?>

        <?php if ($projet_id && $projet): ?>
        <!-- ============ VUE DÉTAIL ============ -->
        <div class="accueil__section">

            <!-- Fil d'ariane -->
            <p style="margin-bottom:1rem; font-size:0.9rem; color:#888;">
                <a href="projets_professionnel.php" style="color:#4caf50;">← Mes projets</a>
            </p>

            <!-- Entête projet -->
            <div class="projet-entete">
                <div class="progress-cercle" style="--pct:<?= $pct ?>;">
                    <span><?= $pct ?>%</span>
                </div>
                <div>
                    <h2 style="margin:0; font-size:1.4rem;"><?= htmlspecialchars($projet['titre']) ?></h2>
                    <?php if (!empty($projet['description'])): ?>
                        <p style="margin:0.3rem 0 0; color:#666; font-size:0.9rem;"><?= htmlspecialchars($projet['description']) ?></p>
                    <?php endif; ?>
                    <div style="margin-top:0.5rem; display:flex; gap:0.5rem; flex-wrap:wrap; align-items:center;">
                        <?php if ($termine): ?>
                            <span class="projet-carte__badge badge-termine"><i class='bx bx-check-circle'></i> Terminé</span>
                        <?php elseif ($nb_total === 0): ?>
                            <span class="projet-carte__badge badge-vide"><i class='bx bx-list-ul'></i> Sans étape</span>
                        <?php else: ?>
                            <span class="projet-carte__badge badge-encours"><i class='bx bx-loader-alt'></i> En cours — <?= $nb_fait ?>/<?= $nb_total ?> étape<?= $nb_total > 1 ? 's' : '' ?></span>
                        <?php endif; ?>
                        <?php if (!empty($projet['categorie'])): ?>
                            <span style="font-size:0.8rem; color:#888;"><i class='bx bx-tag'></i> <?= htmlspecialchars($projet['categorie']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
                <div style="margin-left:auto; display:flex; gap:0.5rem;">
                    <button class="bouton bouton--petit bouton--secondaire" onclick="ouvrirModal('modal-editer')">
                        <i class='bx bx-edit'></i> Modifier
                    </button>
                    <form method="GET" action="traitements/projet_delete.php"
                          onsubmit="return confirm('Supprimer ce projet et toutes ses étapes ?')">
                        <input type="hidden" name="id" value="<?= htmlspecialchars($projet_id) ?>">
                        <button type="submit" class="bouton bouton--petit bouton--danger">
                            <i class='bx bx-trash'></i> Supprimer
                        </button>
                    </form>
                </div>
            </div>

            <!-- Checklist -->
            <div class="checklist-wrap">
                <h3 style="margin:0 0 1rem; font-size:1rem; color:#444;">
                    <i class='bx bx-list-check'></i> Étapes du projet
                </h3>

                <?php if (empty($etapes)): ?>
                    <p style="color:#bbb; font-style:italic; margin-bottom:1rem;">Aucune étape pour l'instant. Ajoutez-en une ci-dessous.</p>
                <?php else: ?>
                    <?php foreach ($etapes as $e): ?>
                        <?php $fait = !empty($e['est_fait']); ?>
                        <div class="checklist-item <?= $fait ? 'fait' : '' ?>">
                            <!-- Toggle -->
                            <form method="POST" action="traitements/etape_toggle.php" style="display:contents;">
                                <input type="hidden" name="id"       value="<?= htmlspecialchars($e['id_etape']) ?>">
                                <input type="hidden" name="id_projet" value="<?= htmlspecialchars($projet_id) ?>">
                                <input type="hidden" name="titre"    value="<?= htmlspecialchars($e['titre']) ?>">
                                <input type="hidden" name="est_fait" value="<?= $fait ? '0' : '1' ?>">
                                <button type="submit" style="background:none;border:none;padding:0;cursor:pointer;display:flex;align-items:center;">
                                    <i class='bx <?= $fait ? "bx-check-circle" : "bxs-circle" ?>'
                                       style="font-size:1.4rem; color:<?= $fait ? '#4caf50' : '#ddd' ?>;"></i>
                                </button>
                            </form>
                            <span class="checklist-item__titre"><?= htmlspecialchars($e['titre']) ?></span>
                            <!-- Supprimer -->
                            <form method="GET" action="traitements/etape_delete.php"
                                  onsubmit="return confirm('Supprimer cette étape ?')" style="margin:0;">
                                <input type="hidden" name="id"        value="<?= htmlspecialchars($e['id_etape']) ?>">
                                <input type="hidden" name="id_projet" value="<?= htmlspecialchars($projet_id) ?>">
                                <button type="submit" style="background:none;border:none;cursor:pointer;color:#ccc;padding:0.2rem;" title="Supprimer">
                                    <i class='bx bx-x' style="font-size:1.2rem;"></i>
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <!-- Ajouter une étape -->
                <form method="POST" action="traitements/etape_create.php" class="add-etape-form">
                    <input type="hidden" name="id_projet" value="<?= htmlspecialchars($projet_id) ?>">
                    <input type="text" name="titre" placeholder="Nouvelle étape…" required maxlength="200" autocomplete="off">
                    <button type="submit" class="bouton bouton--primaire bouton--petit">
                        <i class='bx bx-plus'></i> Ajouter
                    </button>
                </form>
            </div>
        </div>

        <!-- Modal modifier projet -->
        <div class="modal-overlay" id="modal-editer">
            <div class="modal-boite">
                <h3><i class='bx bx-edit'></i> Modifier le projet</h3>
                <form method="POST" action="traitements/projet_update.php">
                    <input type="hidden" name="id" value="<?= htmlspecialchars($projet_id) ?>">
                    <div class="form-champ">
                        <label>Titre *</label>
                        <input type="text" name="titre" required maxlength="200"
                               value="<?= htmlspecialchars($projet['titre'] ?? '') ?>">
                    </div>
                    <div class="form-champ">
                        <label>Description</label>
                        <textarea name="description"><?= htmlspecialchars($projet['description'] ?? '') ?></textarea>
                    </div>
                    <div class="form-champ">
                        <label>Catégorie</label>
                        <input type="text" name="categorie" maxlength="100"
                               value="<?= htmlspecialchars($projet['categorie'] ?? '') ?>"
                               placeholder="ex: mobilier, textile, électronique…">
                    </div>
                    <div class="form-actions">
                        <button type="button" class="bouton bouton--secondaire" onclick="fermerModal('modal-editer')">Annuler</button>
                        <button type="submit" class="bouton bouton--primaire">Enregistrer</button>
                    </div>
                </form>
            </div>
        </div>

        <?php else: ?>
        <!-- ============ VUE LISTE ============ -->
        <div class="accueil__section">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1.5rem; flex-wrap:wrap; gap:1rem;">
                <h2 class="section__titre" style="margin:0;">Mes projets d'upcycling</h2>
                <div style="display:flex; gap:0.6rem; flex-wrap:wrap;">
                    <a href="vitrine_pro.php?id=<?= htmlspecialchars($id_user) ?>" target="_blank"
                       class="bouton bouton--secondaire bouton--petit">
                        <i class='bx bx-store'></i> Voir ma vitrine
                    </a>
                    <button class="bouton bouton--primaire" onclick="ouvrirModal('modal-creer')">
                        <i class='bx bx-plus'></i> Nouveau projet
                    </button>
                </div>
            </div>

            <?php if (empty($projets)): ?>
                <p style="color:#999; padding:1rem;">Vous n'avez pas encore de projet. Créez-en un pour commencer !</p>
            <?php else: ?>
                <div class="projets-grille">
                    <?php foreach ($projets as $p):
                        $pid    = $p['id_projet'];
                        $prog   = $progressions[$pid] ?? ['total' => 0, 'fait' => 0];
                        $total  = $prog['total'];
                        $fait   = $prog['fait'];
                        $pct_p  = $total > 0 ? round($fait / $total * 100) : 0;
                        $term   = $total > 0 && $fait === $total;
                    ?>
                        <div class="projet-carte <?= $term ? 'termine' : '' ?> <?= ($p['promo'] ?? 0) ? 'projet-carte--promo' : '' ?>">
                            <?php if ($p['promo'] ?? 0): ?>
                                <div style="font-size:0.72rem;font-weight:700;color:var(--premiere-couleur);display:flex;align-items:center;gap:0.3rem;margin-bottom:0.2rem;">
                                    <i class='bx bxs-star'></i> En vitrine
                                </div>
                            <?php endif; ?>
                            <a href="projets_professionnel.php?projet=<?= urlencode($pid) ?>"
                               style="text-decoration:none;color:inherit;display:flex;flex-direction:column;gap:0.6rem;flex:1;">
                                <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:0.5rem;">
                                    <h3 class="projet-carte__titre"><?= htmlspecialchars($p['titre']) ?></h3>
                                    <?php if ($term): ?>
                                        <span class="projet-carte__badge badge-termine"><i class='bx bx-check-circle'></i> Terminé</span>
                                    <?php elseif ($total === 0): ?>
                                        <span class="projet-carte__badge badge-vide">0 étape</span>
                                    <?php else: ?>
                                        <span class="projet-carte__badge badge-encours"><?= $fait ?>/<?= $total ?></span>
                                    <?php endif; ?>
                                </div>

                                <?php if (!empty($p['description'])): ?>
                                    <p class="projet-carte__desc"><?= htmlspecialchars(mb_strimwidth($p['description'], 0, 80, '…')) ?></p>
                                <?php endif; ?>

                                <?php if ($total > 0): ?>
                                    <div>
                                        <div class="progress-label">
                                            <span><?= $fait ?> étape<?= $fait > 1 ? 's' : '' ?> complétée<?= $fait > 1 ? 's' : '' ?></span>
                                            <span><?= $pct_p ?>%</span>
                                        </div>
                                        <div class="progress-bar-wrap" style="margin-top:0.3rem;">
                                            <div class="progress-bar-fill" style="width:<?= $pct_p ?>%;"></div>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($p['categorie'])): ?>
                                    <span style="font-size:0.78rem; color:#aaa;"><i class='bx bx-tag'></i> <?= htmlspecialchars($p['categorie']) ?></span>
                                <?php endif; ?>
                            </a>

                            <!-- Bouton promouvoir -->
                            <div style="padding-top:0.6rem;border-top:1px solid #f0f0f0;margin-top:auto;">
                                <?php if ($p['promo'] ?? 0): ?>
                                    <?php
                                        $fin = $p['date_fin_promo'] ?? null;
                                        $fin_fmt = $fin ? date('d/m/Y', strtotime($fin)) : null;
                                    ?>
                                    <p style="font-size:0.75rem; color:#2e7d32; text-align:center; margin:0 0 0.4rem;">
                                        <i class='bx bx-rocket'></i> Promu<?= $fin_fmt ? " jusqu'au $fin_fmt" : '' ?>
                                    </p>
                                    <form method="POST" action="traitements/projet_promo.php">
                                        <input type="hidden" name="id" value="<?= htmlspecialchars($pid) ?>">
                                        <input type="hidden" name="promo" value="0">
                                        <button type="submit" class="bouton bouton--xs bouton--secondaire" style="width:100%;justify-content:center;">
                                            <i class='bx bx-x'></i> Arrêter la promotion
                                        </button>
                                    </form>
                                <?php else: ?>
                                    <a href="payer_promo.php?id=<?= htmlspecialchars($pid) ?>"
                                       class="bouton bouton--xs bouton--principal"
                                       style="width:100%;justify-content:center;text-decoration:none;display:flex;align-items:center;gap:0.4rem;">
                                        <i class='bx bx-rocket'></i> Promouvoir — 5,00 €
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Modal créer un projet -->
        <div class="modal-overlay" id="modal-creer">
            <div class="modal-boite">
                <h3><i class='bx bx-plus-circle'></i> Nouveau projet d'upcycling</h3>
                <form method="POST" action="traitements/projet_create.php">
                    <div class="form-champ">
                        <label>Titre du projet *</label>
                        <input type="text" name="titre" required maxlength="200" placeholder="ex: Chaise en bois, Lampe de palettes…">
                    </div>
                    <div class="form-champ">
                        <label>Description <span style="color:#aaa;font-weight:400;">(optionnel)</span></label>
                        <textarea name="description" placeholder="Décrivez brièvement ce projet…"></textarea>
                    </div>
                    <div class="form-champ">
                        <label>Catégorie <span style="color:#aaa;font-weight:400;">(optionnel)</span></label>
                        <input type="text" name="categorie" maxlength="100" placeholder="ex: mobilier, textile, électronique…">
                    </div>
                    <div class="form-actions">
                        <button type="button" class="bouton bouton--secondaire" onclick="fermerModal('modal-creer')">Annuler</button>
                        <button type="submit" class="bouton bouton--primaire">Créer le projet</button>
                    </div>
                </form>
            </div>
        </div>
        <?php endif; ?>

    </main>

    <?php require_once 'includes/professionnel_footer.php'; ?>

    <script>
        function ouvrirModal(id) { document.getElementById(id).classList.add('ouvert'); }
        function fermerModal(id) { document.getElementById(id).classList.remove('ouvert'); }
        document.querySelectorAll('.modal-overlay').forEach(function(m) {
            m.addEventListener('click', function(e) { if (e.target === m) m.classList.remove('ouvert'); });
        });
    </script>
</body>
</html>
