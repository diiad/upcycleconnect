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

// Données
$responseActivites = Http::get('http://localhost:8080/activites',    [], $_SESSION['token'] ?? null);
$rReservations     = Http::get('http://localhost:8080/reservations', [], $_SESSION['token'] ?? null);
$rUsers            = Http::get('http://localhost:8080/users',        [], $_SESSION['token'] ?? null);
$toutes       = is_array($responseActivites['data'] ?? null) ? $responseActivites['data'] : [];
$reservations = is_array($rReservations['data']     ?? null) ? $rReservations['data']     : [];

$users_map = [];
foreach (is_array($rUsers['data'] ?? null) ? $rUsers['data'] : [] as $u) {
    $users_map[$u['id_user']] = $u;
}

// nb inscrits par activité
$inscrits_count = [];
foreach ($reservations as $r) {
    $ida = $r['id_activite'] ?? '';
    $inscrits_count[$ida] = ($inscrits_count[$ida] ?? 0) + 1;
}

// tri date
usort($toutes, fn($a, $b) => strtotime($a['date_activite'] ?? 0) - strtotime($b['date_activite'] ?? 0));

$now = time();

// Stats
$nb_total      = count($toutes);
$nb_formation  = count(array_filter($toutes, fn($a) => ($a['type_activite'] ?? '') === 'formation'));
$nb_atelier    = count(array_filter($toutes, fn($a) => ($a['type_activite'] ?? '') === 'atelier'));
$nb_evenement  = count(array_filter($toutes, fn($a) => ($a['type_activite'] ?? '') === 'evenement'));
$nb_a_venir    = count(array_filter($toutes, fn($a) => strtotime($a['date_activite'] ?? 0) >= $now));
$nb_passes     = $nb_total - $nb_a_venir;

// Filtre
$filtre_type = $_GET['type']   ?? 'tous';
$filtre_date = $_GET['quand']  ?? 'tous';

$liste = $toutes;
if ($filtre_type !== 'tous') {
    $liste = array_values(array_filter($liste, fn($a) => ($a['type_activite'] ?? '') === $filtre_type));
}
if ($filtre_date === 'avenir') {
    $liste = array_values(array_filter($liste, fn($a) => strtotime($a['date_activite'] ?? 0) >= $now));
} elseif ($filtre_date === 'passes') {
    $liste = array_values(array_filter($liste, fn($a) => strtotime($a['date_activite'] ?? 0) < $now));
}

// badge type
function badgeType(string $t): array {
    return match($t) {
        'formation' => ['classe' => 'en-cours',  'label' => 'Formation'],
        'atelier'   => ['classe' => 'actif',     'label' => 'Atelier'],
        'evenement' => ['classe' => 'dispo',     'label' => 'Événement'],
        default     => ['classe' => 'brouillon', 'label' => ucfirst($t)],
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
    <title>Événements & Formations - UpcycleConnect</title>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>

    <main class="principal">
        <div class="admin-dashboard">
            <?php include 'includes/sidebar.php'; ?>

            <div class="admin-main">

                <?php if ($succes === 'cree'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Activité créée avec succès.</div>
                <?php elseif ($succes === 'modifie'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Activité mise à jour.</div>
                <?php elseif ($succes === 'supprime'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Activité supprimée.</div>
                <?php elseif ($succes === 'validee'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Activité validée — elle est maintenant visible par les utilisateurs.</div>
                <?php elseif ($succes === 'refusee'): ?>
                    <div class="alerte alerte--avertissement"><i class='bx bx-x-circle'></i> Activité refusée.</div>
                <?php elseif ($erreur === 'api'): ?>
                    <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Erreur lors de la communication avec l'API.</div>
                <?php elseif ($erreur === 'champs'): ?>
                    <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Veuillez remplir tous les champs obligatoires.</div>
                <?php endif; ?>

                <!-- Stats -->
                <section class="admin-stats">
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-calendar-event'></i>
                        <div class="stat-admin-contenu"><h3>Total</h3><span class="stat-valeur"><?= $nb_total ?></span></div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-chalkboard' style="color:var(--couleur-info)"></i>
                        <div class="stat-admin-contenu"><h3>Formations</h3><span class="stat-valeur"><?= $nb_formation ?></span></div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-wrench' style="color:#2e7d32"></i>
                        <div class="stat-admin-contenu"><h3>Ateliers</h3><span class="stat-valeur"><?= $nb_atelier ?></span></div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-time' style="color:var(--premiere-couleur)"></i>
                        <div class="stat-admin-contenu"><h3>À venir</h3><span class="stat-valeur" style="color:var(--premiere-couleur)"><?= $nb_a_venir ?></span></div>
                    </div>
                </section>

                <!-- Liste -->
                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">Événements & Formations</h2>
                        <div class="filtre-bar">
                            <select class="filtre-select" id="filtre-type">
                                <option value="tous"      <?= $filtre_type === 'tous'      ? 'selected':'' ?>>Tous les types</option>
                                <option value="formation" <?= $filtre_type === 'formation' ? 'selected':'' ?>>Formations</option>
                                <option value="atelier"   <?= $filtre_type === 'atelier'   ? 'selected':'' ?>>Ateliers</option>
                                <option value="evenement" <?= $filtre_type === 'evenement' ? 'selected':'' ?>>Événements</option>
                            </select>
                            <select class="filtre-select" id="filtre-date">
                                <option value="tous"   <?= $filtre_date === 'tous'   ? 'selected':'' ?>>Toutes les dates</option>
                                <option value="avenir" <?= $filtre_date === 'avenir' ? 'selected':'' ?>>À venir</option>
                                <option value="passes" <?= $filtre_date === 'passes' ? 'selected':'' ?>>Passés</option>
                            </select>
                            <button class="btn-action btn-action--new" id="btn-creer">
                                <i class='bx bx-plus'></i> Nouvelle activité
                            </button>
                        </div>
                    </div>

                    <?php if (empty($liste)): ?>
                        <p style="color:#999; padding:1rem 0;">Aucune activité trouvée pour ces filtres.</p>
                    <?php else: ?>
                    <div style="overflow-x:auto;">
                        <table class="table-activites">
                            <thead>
                                <tr>
                                    <th>Titre</th>
                                    <th>Type</th>
                                    <th>Date</th>
                                    <th>Lieu</th>
                                    <th>Créé par</th>
                                    <th>Places</th>
                                    <th>Prix</th>
                                    <th>Validation</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($liste as $a):
                                $id       = $a['id_activite'] ?? '';
                                $type     = $a['type_activite'] ?? 'evenement';
                                $badge    = badgeType($type);
                                $ts       = strtotime($a['date_activite'] ?? '');
                                $passe    = $ts < $now;
                                $date_fmt = $ts ? date('d/m/Y', $ts)   : '—';
                                $heure    = $ts ? date('H\hi', $ts)     : '';
                                $cap         = $a['capacite_max'] ?? null;
                                $nb_inscrits = $inscrits_count[$id] ?? 0;
                                $createur    = $users_map[$a['id_salarie'] ?? ''] ?? null;
                                $nom_creat   = $createur ? htmlspecialchars(($createur['prenom'] ?? '') . ' ' . strtoupper($createur['nom'] ?? '')) : '—';
                                $prix_val = (float)($a['prix'] ?? 0);
                                // format datetime-local
                                $date_input = $ts ? date('Y-m-d\TH:i', $ts) : '';
                            ?>
                            <tr class="<?= $passe ? 'tr--passe' : '' ?>">
                                <td>
                                    <span class="act-titre"><?= htmlspecialchars($a['titre'] ?? '') ?></span>
                                    <span class="act-desc"><?= htmlspecialchars(mb_substr($a['description'] ?? '', 0, 60)) ?><?= mb_strlen($a['description'] ?? '') > 60 ? '…' : '' ?></span>
                                </td>
                                <td><span class="badge-statut <?= $badge['classe'] ?>"><?= $badge['label'] ?></span></td>
                                <td>
                                    <div class="date-bloc">
                                        <span class="date-jour"><?= $date_fmt ?></span>
                                        <?php if ($heure): ?>
                                            <span class="date-heure"><i class='bx bx-time-five'></i> <?= $heure ?></span>
                                        <?php endif; ?>
                                        <?php if ($passe): ?>
                                            <span class="badge-passe">Passé</span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($a['lieu'] ?? '—') ?></td>
                                <td style="font-size:.82rem;"><?= $nom_creat ?></td>
                                <td>
                                    <?php if ($cap !== null): ?>
                                        <?php
                                            $dispo = max(0, (int)$cap - $nb_inscrits);
                                            $pct   = (int)$cap > 0 ? round($nb_inscrits / (int)$cap * 100) : 0;
                                            $couleur = $dispo === 0 ? '#c62828' : ($dispo <= 3 ? '#e65100' : 'var(--premiere-couleur)');
                                        ?>
                                        <span style="font-weight:700; color:<?= $couleur ?>;"><?= $nb_inscrits ?></span><span style="color:#aaa;">/<?= htmlspecialchars($cap) ?> pl.</span>
                                    <?php else: ?>
                                        <span style="color:#aaa;">∞</span>
                                        <?php if ($nb_inscrits > 0): ?>
                                            <span style="font-size:.75rem; color:#888;">(<?= $nb_inscrits ?> inscrit<?= $nb_inscrits > 1 ? 's' : '' ?>)</span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($prix_val > 0): ?>
                                        <span class="prix-cell"><?= number_format($prix_val, 2, ',', ' ') ?> €</span>
                                    <?php else: ?>
                                        <span class="prix-cell gratuit">Gratuit</span>
                                    <?php endif; ?>
                                </td>
                                <?php
                                    $sv = $a['statut_validation'] ?? 'en_attente';
                                    $sv_badge = match($sv) {
                                        'validee'    => ['classe' => 'actif',     'label' => 'Validée',    'icon' => 'bx-check-circle'],
                                        'refusee'    => ['classe' => 'inactif',   'label' => 'Refusée',    'icon' => 'bx-x-circle'],
                                        default      => ['classe' => 'en-cours',  'label' => 'En attente', 'icon' => 'bx-time'],
                                    };
                                ?>
                                <td>
                                    <span class="badge-statut <?= $sv_badge['classe'] ?>">
                                        <i class='bx <?= $sv_badge['icon'] ?>'></i> <?= $sv_badge['label'] ?>
                                    </span>
                                </td>
                                <td class="actions-cell">
                                    <button class="btn-action btn-inscrits"
                                        data-id="<?= htmlspecialchars($id) ?>"
                                        data-titre="<?= htmlspecialchars($a['titre'] ?? '') ?>">
                                        <i class='bx bx-group'></i> Inscrits
                                    </button>
                                    <button class="btn-action btn-action--edit btn-modifier"
                                        data-id="<?= htmlspecialchars($id) ?>"
                                        data-titre="<?= htmlspecialchars($a['titre'] ?? '') ?>"
                                        data-description="<?= htmlspecialchars($a['description'] ?? '') ?>"
                                        data-date="<?= htmlspecialchars($date_input) ?>"
                                        data-lieu="<?= htmlspecialchars($a['lieu'] ?? '') ?>"
                                        data-capacite="<?= htmlspecialchars($cap ?? '') ?>"
                                        data-prix="<?= htmlspecialchars($prix_val) ?>"
                                        data-type="<?= htmlspecialchars($type) ?>">
                                        <i class='bx bx-edit'></i>
                                    </button>
                                    <?php if ($sv !== 'validee'): ?>
                                    <form method="POST" action="traitements/activite_valider.php" style="display:inline;">
                                        <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
                                        <input type="hidden" name="statut" value="validee">
                                        <button type="submit" class="btn-action btn-valider" title="Valider">
                                            <i class='bx bx-check'></i>
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                    <?php if ($sv !== 'refusee'): ?>
                                    <form method="POST" action="traitements/activite_valider.php" style="display:inline;">
                                        <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
                                        <input type="hidden" name="statut" value="refusee">
                                        <button type="submit" class="btn-action btn-action--delete" title="Refuser">
                                            <i class='bx bx-x'></i>
                                        </button>
                                    </form>
                                    <?php endif; ?>
                                    <button class="btn-action btn-action--delete btn-supprimer"
                                        data-id="<?= htmlspecialchars($id) ?>"
                                        data-titre="<?= htmlspecialchars($a['titre'] ?? '') ?>">
                                        <i class='bx bx-trash'></i>
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php endif; ?>
                </section>

            </div>
        </div>
    </main>

    <!-- modal creer -->
    <div id="modal-creer" class="modal" style="display:none;">
        <div class="modal__contenu">
            <span class="modal__fermer" data-modal="modal-creer">&times;</span>
            <h2><i class='bx bx-calendar-plus'></i> Nouvelle activité</h2>
            <form method="POST" action="traitements/activite_create.php">
                <span class="modal-label">Titre *</span>
                <div class="champ-groupe">
                    <i class='bx bx-text'></i>
                    <input type="text" name="titre" placeholder="Titre de l'activité" required>
                </div>

                <span class="modal-label">Type *</span>
                <div class="champ-groupe">
                    <i class='bx bx-category'></i>
                    <select name="type_activite" required>
                        <option value="evenement">Événement</option>
                        <option value="atelier">Atelier</option>
                        <option value="formation">Formation</option>
                    </select>
                </div>

                <div class="champ-row">
                    <div>
                        <span class="modal-label">Date & heure *</span>
                        <div class="champ-groupe">
                            <i class='bx bx-calendar'></i>
                            <input type="datetime-local" name="date_activite" required>
                        </div>
                    </div>
                    <div>
                        <span class="modal-label">Prix (€)</span>
                        <div class="champ-groupe">
                            <i class='bx bx-euro'></i>
                            <input type="number" name="prix" placeholder="0.00" step="0.01" min="0" value="0">
                        </div>
                    </div>
                </div>

                <div class="champ-row">
                    <div>
                        <span class="modal-label">Lieu</span>
                        <div class="champ-groupe">
                            <i class='bx bx-map-pin'></i>
                            <input type="text" name="lieu" placeholder="Adresse / salle">
                        </div>
                    </div>
                    <div>
                        <span class="modal-label">Capacité max</span>
                        <div class="champ-groupe">
                            <i class='bx bx-group'></i>
                            <input type="number" name="capacite_max" placeholder="Illimitée" min="1">
                        </div>
                    </div>
                </div>

                <span class="modal-label">Description</span>
                <div class="champ-groupe" style="grid-template-columns:max-content 1fr;">
                    <i class='bx bx-align-left' style="align-self:flex-start;margin-top:.1rem;"></i>
                    <textarea name="description" placeholder="Description de l'activité…"></textarea>
                </div>

                <button type="submit" class="btn-submit"><i class='bx bx-check'></i> Créer l'activité</button>
            </form>
        </div>
    </div>

    <!-- modal modifier -->
    <div id="modal-modifier" class="modal" style="display:none;">
        <div class="modal__contenu">
            <span class="modal__fermer" data-modal="modal-modifier">&times;</span>
            <h2><i class='bx bx-edit'></i> Modifier l'activité</h2>
            <form method="POST" action="traitements/activite_update.php">
                <input type="hidden" name="id" id="edit-id">

                <span class="modal-label">Titre *</span>
                <div class="champ-groupe">
                    <i class='bx bx-text'></i>
                    <input type="text" name="titre" id="edit-titre" placeholder="Titre" required>
                </div>

                <span class="modal-label">Type *</span>
                <div class="champ-groupe">
                    <i class='bx bx-category'></i>
                    <select name="type_activite" id="edit-type" required>
                        <option value="evenement">Événement</option>
                        <option value="atelier">Atelier</option>
                        <option value="formation">Formation</option>
                    </select>
                </div>

                <div class="champ-row">
                    <div>
                        <span class="modal-label">Date & heure *</span>
                        <div class="champ-groupe">
                            <i class='bx bx-calendar'></i>
                            <input type="datetime-local" name="date_activite" id="edit-date" required>
                        </div>
                    </div>
                    <div>
                        <span class="modal-label">Prix (€)</span>
                        <div class="champ-groupe">
                            <i class='bx bx-euro'></i>
                            <input type="number" name="prix" id="edit-prix" step="0.01" min="0">
                        </div>
                    </div>
                </div>

                <div class="champ-row">
                    <div>
                        <span class="modal-label">Lieu</span>
                        <div class="champ-groupe">
                            <i class='bx bx-map-pin'></i>
                            <input type="text" name="lieu" id="edit-lieu" placeholder="Adresse / salle">
                        </div>
                    </div>
                    <div>
                        <span class="modal-label">Capacité max</span>
                        <div class="champ-groupe">
                            <i class='bx bx-group'></i>
                            <input type="number" name="capacite_max" id="edit-capacite" placeholder="Illimitée" min="1">
                        </div>
                    </div>
                </div>

                <span class="modal-label">Description</span>
                <div class="champ-groupe" style="grid-template-columns:max-content 1fr;">
                    <i class='bx bx-align-left' style="align-self:flex-start;margin-top:.1rem;"></i>
                    <textarea name="description" id="edit-description" placeholder="Description…"></textarea>
                </div>

                <button type="submit" class="btn-submit"><i class='bx bx-save'></i> Enregistrer</button>
            </form>
        </div>
    </div>

    <!-- modal inscrits -->
    <div id="modal-inscrits" class="modal" style="display:none;">
        <div class="modal__contenu" style="max-width:700px; width:95%;">
            <span class="modal__fermer" data-modal="modal-inscrits">&times;</span>
            <h2><i class='bx bx-group'></i> Inscrits — <span id="inscrits-titre"></span></h2>
            <p id="inscrits-count" style="color:#888; font-size:.85rem; margin:.25rem 0 1rem;"></p>
            <div id="inscrits-contenu">
                <p style="color:#aaa; text-align:center; padding:2rem;">Chargement…</p>
            </div>
        </div>
    </div>

    <style>
        .btn-valider {
            background: #e8f5e9;
            color: #2e7d32;
            border: 1px solid #a5d6a7;
            border-radius: .5rem;
            padding: .35rem .6rem;
            font-size: .8rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            transition: background .2s;
        }
        .btn-valider:hover { background: #c8e6c9; }

        .btn-inscrits {
            background: var(--couleur-info, #1976d2);
            color: #fff;
            border: none;
            border-radius: .5rem;
            padding: .35rem .75rem;
            font-size: .8rem;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: .3rem;
            transition: background .2s;
        }
        .btn-inscrits:hover { background: #1565c0; }

        .table-inscrits { width: 100%; border-collapse: collapse; font-size: .88rem; }
        .table-inscrits th {
            background: var(--fond-clair);
            padding: .6rem 1rem;
            text-align: left;
            font-size: .75rem;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: #888;
            border-bottom: 2px solid var(--couleur-bordure);
        }
        .table-inscrits td {
            padding: .7rem 1rem;
            border-bottom: 1px solid var(--couleur-bordure);
            vertical-align: middle;
        }
        .table-inscrits tr:last-child td { border-bottom: none; }
        .table-inscrits tr:hover td { background: var(--fond-clair); }
        .inscrit-nom { font-weight: 600; color: var(--texte-sombre); }
        .inscrit-email { font-size: .8rem; color: #888; }
        .btn-desinscrire {
            background: #fdecea;
            color: #c62828;
            border: 1px solid #ffcdd2;
            border-radius: .4rem;
            padding: .3rem .65rem;
            font-size: .78rem;
            font-weight: 600;
            cursor: pointer;
            transition: background .2s;
        }
        .btn-desinscrire:hover { background: #ffcdd2; }
        .inscrits-vide {
            text-align: center;
            padding: 2.5rem 1rem;
            color: #aaa;
        }
        .inscrits-vide i { font-size: 2.5rem; display: block; margin-bottom: .5rem; }
    </style>

    <?php require_once 'includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
    <script>
    function ouvrirModal(id) { document.getElementById(id).style.display = 'flex'; }
    function fermerModal(id) { document.getElementById(id).style.display = 'none'; }

    document.querySelectorAll('.modal__fermer[data-modal]').forEach(btn =>
        btn.addEventListener('click', () => fermerModal(btn.dataset.modal))
    );
    window.addEventListener('click', e => {
        ['modal-creer', 'modal-modifier'].forEach(id => {
            const m = document.getElementById(id);
            if (m && e.target === m) fermerModal(id);
        });
    });

    // Filtres
    function appliquerFiltres() {
        const type  = document.getElementById('filtre-type').value;
        const quand = document.getElementById('filtre-date').value;
        window.location.href = `activites.php?type=${type}&quand=${quand}`;
    }
    document.getElementById('filtre-type').addEventListener('change', appliquerFiltres);
    document.getElementById('filtre-date').addEventListener('change', appliquerFiltres);

    // créer
    document.getElementById('btn-creer').addEventListener('click', () => ouvrirModal('modal-creer'));

    // modifier
    document.querySelectorAll('.btn-modifier').forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('edit-id').value          = btn.dataset.id;
            document.getElementById('edit-titre').value       = btn.dataset.titre;
            document.getElementById('edit-description').value = btn.dataset.description;
            document.getElementById('edit-date').value        = btn.dataset.date;
            document.getElementById('edit-lieu').value        = btn.dataset.lieu;
            document.getElementById('edit-capacite').value    = btn.dataset.capacite;
            document.getElementById('edit-prix').value        = btn.dataset.prix;
            document.getElementById('edit-type').value        = btn.dataset.type;
            ouvrirModal('modal-modifier');
        });
    });

    // supprimer
    document.querySelectorAll('.btn-supprimer').forEach(btn => {
        btn.addEventListener('click', () => {
            if (confirm(`Supprimer "${btn.dataset.titre}" ?\nCette action est irréversible.`)) {
                window.location.href = 'traitements/activite_delete.php?id=' + encodeURIComponent(btn.dataset.id);
            }
        });
    });

    // inscrits
    document.querySelectorAll('.btn-inscrits').forEach(btn => {
        btn.addEventListener('click', () => {
            const id    = btn.dataset.id;
            const titre = btn.dataset.titre;
            document.getElementById('inscrits-titre').textContent = titre;
            document.getElementById('inscrits-count').textContent = '';
            document.getElementById('inscrits-contenu').innerHTML =
                '<p style="color:#aaa;text-align:center;padding:2rem;">Chargement…</p>';
            ouvrirModal('modal-inscrits');

            fetch(`traitements/get_inscrits.php?id_activite=${encodeURIComponent(id)}`)
            .then(r => r.json())
            .then(data => {
                const nb = data.length;
                document.getElementById('inscrits-count').textContent =
                    nb === 0 ? 'Aucun inscrit' : `${nb} inscrit${nb > 1 ? 's' : ''}`;

                if (nb === 0) {
                    document.getElementById('inscrits-contenu').innerHTML =
                        `<div class="inscrits-vide"><i class='bx bx-user-x'></i>Aucune inscription pour cet événement.</div>`;
                    return;
                }

                let html = `<div style="overflow-x:auto;"><table class="table-inscrits">
                    <thead><tr>
                        <th>Participant</th>
                        <th>Email</th>
                        <th>Date inscription</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr></thead><tbody>`;

                data.forEach(r => {
                    const date = new Date(r.date_reservation).toLocaleDateString('fr-FR', {
                        day:'2-digit', month:'2-digit', year:'numeric',
                        hour:'2-digit', minute:'2-digit'
                    });
                    const statutClass = r.statut_paiement === 'paye' ? 'actif' :
                                        r.statut_paiement === 'echoue' ? 'inactif' : 'en-cours';
                    const statutLabel = r.statut_paiement === 'paye' ? 'Payé' :
                                        r.statut_paiement === 'echoue' ? 'Échoué' : 'En attente';

                    html += `<tr data-res-id="${r.id_reservation}">
                        <td>
                            <div class="inscrit-nom">${escHtml(r.prenom)} ${escHtml(r.nom)}</div>
                        </td>
                        <td><span class="inscrit-email">${escHtml(r.email)}</span></td>
                        <td>${date}</td>
                        <td><span class="badge-statut ${statutClass}">${statutLabel}</span></td>
                        <td>
                            <button class="btn-desinscrire"
                                data-res-id="${r.id_reservation}"
                                data-nom="${escHtml(r.prenom + ' ' + r.nom)}">
                                <i class='bx bx-user-minus'></i> Désinscrire
                            </button>
                        </td>
                    </tr>`;
                });

                html += '</tbody></table></div>';
                document.getElementById('inscrits-contenu').innerHTML = html;

                // désinscrire
                document.querySelectorAll('.btn-desinscrire').forEach(b => {
                    b.addEventListener('click', () => {
                        if (!confirm(`Désinscrire ${b.dataset.nom} de cet événement ?`)) return;
                        fetch(`traitements/reservation_delete.php?id=${encodeURIComponent(b.dataset.resId)}`)
                        .then(res => {
                            if (res.ok) {
                                const row = document.querySelector(`tr[data-res-id="${b.dataset.resId}"]`);
                                if (row) row.remove();
                                const nb = document.querySelectorAll('#inscrits-contenu tbody tr').length;
                                document.getElementById('inscrits-count').textContent =
                                    nb === 0 ? 'Aucun inscrit' : `${nb} inscrit${nb > 1 ? 's' : ''}`;
                                if (nb === 0) {
                                    document.getElementById('inscrits-contenu').innerHTML =
                                        `<div class="inscrits-vide"><i class='bx bx-user-x'></i>Aucune inscription pour cet événement.</div>`;
                                }
                            } else {
                                alert('Erreur lors de la désinscription.');
                            }
                        });
                    });
                });
            })
            .catch(() => {
                document.getElementById('inscrits-contenu').innerHTML =
                    '<p style="color:#e53935;text-align:center;padding:2rem;">Erreur de chargement.</p>';
            });
        });
    });

    function escHtml(str) {
        return String(str).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
    }
    </script>
</body>
</html>
