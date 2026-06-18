<?php
session_start();
require_once 'Http.php';
require_once '../traitements/session_info.php';
if (($user['role'] ?? '') !== 'admin') {
    header('Location: ../index.php');
    exit;
}


$succes = $_GET['succes'] ?? null;
$erreur = $_GET['erreur'] ?? null;

// formules abo
$responseAbos = Http::get('http://localhost:8080/type-abonnements', [], $_SESSION['token'] ?? null);
$formules = $responseAbos['data'] ?? [];
if (!is_array($formules)) $formules = [];

// params globaux
$fichierConfig = __DIR__ . '/config_params.php';
$config = [
    'validation_auto'     => false,
    'max_objets_par_user' => 10,
    'taille_max_photo_mo' => 5,
];
if (file_exists($fichierConfig)) {
    $lu = require $fichierConfig;
    if (is_array($lu)) $config = array_merge($config, $lu);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Configuration - UpcycleConnect</title>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>

    <main class="principal">
        <div class="admin-dashboard">
            <?php include 'includes/sidebar.php'; ?>

            <div class="admin-main">

                <?php if ($succes === 'abo_cree'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Formule créée avec succès.</div>
                <?php elseif ($succes === 'abo_modifie'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Formule mise à jour.</div>
                <?php elseif ($succes === 'abo_supprime'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Formule supprimée.</div>
                <?php elseif ($succes === 'config_sauvegardee'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Paramètres sauvegardés.</div>
                <?php elseif ($erreur === 'api'): ?>
                    <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Erreur lors de la communication avec l'API.</div>
                <?php elseif ($erreur === 'champs'): ?>
                    <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Veuillez remplir tous les champs obligatoires.</div>
                <?php elseif ($erreur === 'ecriture'): ?>
                    <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Impossible d'écrire le fichier de configuration (vérifiez les permissions).</div>
                <?php endif; ?>


                <div class="config-section">
                    <h2 class="config-section__titre">
                        <i class='bx bx-credit-card'></i> Formules d'abonnement
                    </h2>

                    <div style="display:flex; justify-content:flex-end; margin-bottom:1rem;">
                        <button class="btn-action btn-action--edit" id="btn-creer-formule" style="padding:.5rem 1rem; font-size:.9rem;">
                            <i class='bx bx-plus'></i>
                        </button>
                    </div>

                    <?php if (empty($formules)): ?>
                        <p class="vide-msg">Aucune formule d'abonnement configurée.</p>
                    <?php else: ?>
                    <div style="overflow-x:auto;">
                        <table class="table-formules">
                            <thead>
                                <tr>
                                    <th>Libellé</th>
                                    <th>Prix / mois</th>
                                    <th>Quota / mois</th>
                                    <th>Commission</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($formules as $f): ?>
                                <?php $quota = (int)($f['quota_mensuel'] ?? 1); ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($f['libelle'] ?? '') ?></strong></td>
                                    <td><span class="prix-badge"><?= number_format((float)($f['prix'] ?? 0), 2, ',', ' ') ?> €</span></td>
                                    <td><?= $quota === -1 ? '∞ illimité' : $quota ?></td>
                                    <td><?= number_format((float)($f['taux_commission'] ?? 5), 2, ',', '') ?> %</td>
                                    <td class="desc-cell"><?= htmlspecialchars($f['description'] ?? '—') ?></td>
                                    <td class="actions-cell">
                                        <button class="btn-action btn-action--edit btn-modifier-formule"
                                            data-id="<?= htmlspecialchars($f['id_type_abo'] ?? '') ?>"
                                            data-libelle="<?= htmlspecialchars($f['libelle'] ?? '') ?>"
                                            data-prix="<?= htmlspecialchars($f['prix'] ?? '0') ?>"
                                            data-quota="<?= $quota ?>"
                                            data-commission="<?= htmlspecialchars($f['taux_commission'] ?? '5') ?>"
                                            data-description="<?= htmlspecialchars($f['description'] ?? '') ?>">
                                            <i class='bx bx-edit'></i> Modifier
                                        </button>
                                        <button class="btn-action btn-action--delete btn-supprimer-formule"
                                            data-id="<?= htmlspecialchars($f['id_type_abo'] ?? '') ?>"
                                            data-libelle="<?= htmlspecialchars($f['libelle'] ?? '') ?>">
                                            <i class='bx bx-trash'></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </div>

                
                <div class="config-section">
                    <h2 class="config-section__titre">
                        <i class='bx bx-slider-alt'></i> Paramètres généraux (WIP)
                    </h2>

                    <form method="POST" action="traitements/config_save.php">

                        <div class="toggle-row">
                            <div class="toggle-row__info">
                                <strong>Validation automatique des annonces</strong>
                                <span>Si activé, les objets déposés sont directement publiés sans validation manuelle.</span>
                            </div>
                            <label class="toggle">
                                <input type="checkbox" name="validation_auto" <?= $config['validation_auto'] ? 'checked' : '' ?>>
                                <span class="toggle__slider"></span>
                            </label>
                        </div>

                        <div class="toggle-row">
                            <div class="toggle-row__info">
                                <strong>Nombre max d'objets par utilisateur</strong>
                                <span>Limite le nombre d'annonces actives qu'un utilisateur peut avoir simultanément.</span>
                            </div>
                            <input type="number" name="max_objets_par_user" class="input-inline"
                                   value="<?= (int)$config['max_objets_par_user'] ?>" min="1" max="999">
                        </div>

                        <div class="toggle-row">
                            <div class="toggle-row__info">
                                <strong>Taille maximale des photos (Mo)</strong>
                                <span>Poids maximum autorisé pour les images uploadées par les utilisateurs.</span>
                            </div>
                            <input type="number" name="taille_max_photo_mo" class="input-inline"
                                   value="<?= (int)$config['taille_max_photo_mo'] ?>" min="1" max="50">
                        </div>

                        <button type="submit" class="btn-save">
                            <i class='bx bx-save'></i> Sauvegarder les paramètres
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </main>

    <!-- modal creer formule -->
    <div id="modal-creer-formule" class="modal" style="display:none;">
        <div class="modal__contenu">
            <span class="modal__fermer" data-modal="modal-creer-formule">&times;</span>
            <h2><i class='bx bx-plus-circle'></i> Nouvelle formule</h2>
            <form method="POST" action="traitements/type_abo_create.php">
                <div class="champ-groupe">
                    <i class='bx bx-badge'></i>
                    <input type="text" name="libelle" placeholder="Libellé * (ex: Starter, Premium…)" required>
                </div>
                <div class="champ-groupe">
                    <i class='bx bx-euro'></i>
                    <input type="number" name="prix" placeholder="Prix mensuel (€) *" step="0.01" min="0" required>
                </div>
                <div class="champ-groupe">
                    <i class='bx bx-bar-chart'></i>
                    <input type="number" name="quota_mensuel" placeholder="Quota achats/mois (-1 = illimité) *" value="1" min="-1" required>
                </div>
                <div class="champ-groupe">
                    <i class='bx bx-purchase-tag'></i>
                    <input type="number" name="taux_commission" placeholder="Commission (%) *" step="0.01" min="0" max="100" value="5" required>
                </div>
                <div class="champ-groupe" style="grid-template-columns:max-content 1fr;">
                    <i class='bx bx-align-left' style="align-self:flex-start; margin-top:.1rem;"></i>
                    <textarea name="description" placeholder="Description de la formule…"></textarea>
                </div>
                <button type="submit" class="btn-submit"><i class='bx bx-check'></i> Créer la formule</button>
            </form>
        </div>
    </div>

    <!-- modal modifier formule -->
    <div id="modal-modifier-formule" class="modal" style="display:none;">
        <div class="modal__contenu">
            <span class="modal__fermer" data-modal="modal-modifier-formule">&times;</span>
            <h2><i class='bx bx-edit'></i> Modifier la formule</h2>
            <form method="POST" action="traitements/type_abo_update.php">
                <input type="hidden" name="id" id="edit-id">
                <div class="champ-groupe">
                    <i class='bx bx-badge'></i>
                    <input type="text" name="libelle" id="edit-libelle" placeholder="Libellé *" required>
                </div>
                <div class="champ-groupe">
                    <i class='bx bx-euro'></i>
                    <input type="number" name="prix" id="edit-prix" placeholder="Prix mensuel (€) *" step="0.01" min="0" required>
                </div>
                <div class="champ-groupe">
                    <i class='bx bx-bar-chart'></i>
                    <input type="number" name="quota_mensuel" id="edit-quota" placeholder="Quota achats/mois (-1 = illimité) *" min="-1" required>
                </div>
                <div class="champ-groupe">
                    <i class='bx bx-purchase-tag'></i>
                    <input type="number" name="taux_commission" id="edit-commission" placeholder="Commission (%) *" step="0.01" min="0" max="100" required>
                </div>
                <div class="champ-groupe" style="grid-template-columns:max-content 1fr;">
                    <i class='bx bx-align-left' style="align-self:flex-start; margin-top:.1rem;"></i>
                    <textarea name="description" id="edit-description" placeholder="Description…"></textarea>
                </div>
                <button type="submit" class="btn-submit"><i class='bx bx-save'></i> Enregistrer</button>
            </form>
        </div>
    </div>

    <?php require_once 'includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
    <script>
    function ouvrirModal(id) { document.getElementById(id).style.display = 'flex'; }
    function fermerModal(id) { document.getElementById(id).style.display = 'none'; }

    document.querySelectorAll('.modal__fermer[data-modal]').forEach(btn =>
        btn.addEventListener('click', () => fermerModal(btn.dataset.modal))
    );
    window.addEventListener('click', e => {
        ['modal-creer-formule', 'modal-modifier-formule'].forEach(id => {
            const m = document.getElementById(id);
            if (m && e.target === m) fermerModal(id);
        });
    });

    document.getElementById('btn-creer-formule')
        ?.addEventListener('click', () => ouvrirModal('modal-creer-formule'));

    document.querySelectorAll('.btn-modifier-formule').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('edit-id').value          = btn.dataset.id;
            document.getElementById('edit-libelle').value     = btn.dataset.libelle;
            document.getElementById('edit-prix').value        = btn.dataset.prix;
            document.getElementById('edit-quota').value       = btn.dataset.quota;
            document.getElementById('edit-commission').value  = btn.dataset.commission;
            document.getElementById('edit-description').value = btn.dataset.description;
            ouvrirModal('modal-modifier-formule');
        });
    });

    document.querySelectorAll('.btn-supprimer-formule').forEach(btn => {
        btn.addEventListener('click', () => {
            if (confirm(`Supprimer la formule "${btn.dataset.libelle}" ?\nLes abonnements existants liés à cette formule ne pourront plus être supprimés.`)) {
                window.location.href = 'traitements/type_abo_delete.php?id=' + encodeURIComponent(btn.dataset.id);
            }
        });
    });
    </script>
</body>
</html>
