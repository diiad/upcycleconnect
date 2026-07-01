<?php
session_start();
require_once 'session_salarie.php';

$token   = $_SESSION['token'] ?? null;
$id_user = $_SESSION['id_user'] ?? '';

$succes = $_GET['succes'] ?? null;
$erreur = $_GET['erreur'] ?? null;

$rAct          = Http::get('http://localhost:8080/activites',    [], $token);
$rReservations = Http::get('http://localhost:8080/reservations', [], $token);
$rUsers        = Http::get('http://localhost:8080/users',        [], $token);
$toutes       = is_array($rAct['data']          ?? null) ? $rAct['data']          : [];
$reservations = is_array($rReservations['data'] ?? null) ? $rReservations['data'] : [];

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

// Filtrer sur les siennes uniquement
$mes_act = array_values(array_filter($toutes, fn($a) => ($a['id_salarie'] ?? '') === $id_user));
usort($mes_act, fn($a, $b) => strtotime($a['date_activite'] ?? 0) - strtotime($b['date_activite'] ?? 0));

$now = time();

// Filtres URL
$filtre_type = $_GET['type']  ?? 'tous';
$filtre_date = $_GET['quand'] ?? 'tous';

$liste = $mes_act;
if ($filtre_type !== 'tous') {
    $liste = array_values(array_filter($liste, fn($a) => ($a['type_activite'] ?? '') === $filtre_type));
}
if ($filtre_date === 'avenir') {
    $liste = array_values(array_filter($liste, fn($a) => strtotime($a['date_activite'] ?? 0) >= $now));
} elseif ($filtre_date === 'passes') {
    $liste = array_values(array_filter($liste, fn($a) => strtotime($a['date_activite'] ?? 0) < $now));
}

// Stats
$nb_total = count($mes_act);
$nb_form  = count(array_filter($mes_act, fn($a) => ($a['type_activite'] ?? '') === 'formation'));
$nb_atel  = count(array_filter($mes_act, fn($a) => ($a['type_activite'] ?? '') === 'atelier'));
$nb_venir = count(array_filter($mes_act, fn($a) => strtotime($a['date_activite'] ?? 0) >= $now));

function badgeTypeS(string $t): array {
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
    <link rel="stylesheet" href="../assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Mes activités - UpcycleConnect Salarié</title>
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
                <?php elseif ($erreur === 'api'): ?>
                    <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Erreur de communication avec l'API.</div>
                <?php elseif ($erreur === 'champs'): ?>
                    <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Veuillez remplir tous les champs obligatoires.</div>
                <?php elseif ($erreur === 'acces'): ?>
                    <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Accès non autorisé.</div>
                <?php endif; ?>

                <!-- Stats -->
                <section class="admin-stats">
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-calendar-event' style="color:#2e7d32"></i>
                        <div class="stat-admin-contenu"><h3>Total</h3><span class="stat-valeur" style="color:#2e7d32"><?= $nb_total ?></span></div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-chalkboard' style="color:var(--couleur-info)"></i>
                        <div class="stat-admin-contenu"><h3>Formations</h3><span class="stat-valeur"><?= $nb_form ?></span></div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-wrench' style="color:#2e7d32"></i>
                        <div class="stat-admin-contenu"><h3>Ateliers</h3><span class="stat-valeur"><?= $nb_atel ?></span></div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-time' style="color:var(--premiere-couleur)"></i>
                        <div class="stat-admin-contenu"><h3>À venir</h3><span class="stat-valeur" style="color:var(--premiere-couleur)"><?= $nb_venir ?></span></div>
                    </div>
                </section>

                <!-- Liste -->
                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">Mes activités</h2>
                        <div class="filtre-bar">
                            <form method="GET" action="activites.php" style="display:contents;">
                                <select name="type" class="filtre-select" onchange="this.form.submit()">
                                    <option value="tous"      <?= $filtre_type === 'tous'      ? 'selected':'' ?>>Tous les types</option>
                                    <option value="formation" <?= $filtre_type === 'formation' ? 'selected':'' ?>>Formations</option>
                                    <option value="atelier"   <?= $filtre_type === 'atelier'   ? 'selected':'' ?>>Ateliers</option>
                                    <option value="evenement" <?= $filtre_type === 'evenement' ? 'selected':'' ?>>Événements</option>
                                </select>
                                <select name="quand" class="filtre-select" onchange="this.form.submit()">
                                    <option value="tous"   <?= $filtre_date === 'tous'   ? 'selected':'' ?>>Toutes les dates</option>
                                    <option value="avenir" <?= $filtre_date === 'avenir' ? 'selected':'' ?>>À venir</option>
                                    <option value="passes" <?= $filtre_date === 'passes' ? 'selected':'' ?>>Passées</option>
                                </select>
                            </form>
                            <button class="btn-action btn-action--new" id="btn-creer">
                                <i class='bx bx-plus'></i> Nouvelle activité
                            </button>
                        </div>
                    </div>

                    <?php if (empty($liste)): ?>
                        <p class="text-muted" style="padding:1rem 0;">Aucune activité trouvée pour ces filtres.</p>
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
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($liste as $a):
                                $id         = $a['id_activite'] ?? '';
                                $type       = $a['type_activite'] ?? 'evenement';
                                $badge      = badgeTypeS($type);
                                $ts         = strtotime($a['date_activite'] ?? '');
                                $passe      = $ts < $now;
                                $date_fmt   = $ts ? date('d/m/Y', $ts) : '—';
                                $heure      = $ts ? date('H\hi', $ts) : '';
                                $cap         = $a['capacite_max'] ?? null;
                                $nb_inscrits = $inscrits_count[$id] ?? 0;
                                $prix_val    = (float)($a['prix'] ?? 0);
                                $createur    = $users_map[$a['id_salarie'] ?? ''] ?? null;
                                $nom_creat   = $createur ? htmlspecialchars(($createur['prenom'] ?? '') . ' ' . strtoupper($createur['nom'] ?? '')) : '—';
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
                                        <?php if ($heure): ?><span class="date-heure"><i class='bx bx-time-five'></i> <?= $heure ?></span><?php endif; ?>
                                        <?php if ($passe): ?><span class="badge-passe">Passé</span><?php endif; ?>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($a['lieu'] ?? '—') ?></td>
                                <td style="font-size:.82rem;"><?= $nom_creat ?></td>
                                <td>
                                    <?php if ($cap !== null): ?>
                                        <?php
                                            $dispo   = max(0, (int)$cap - $nb_inscrits);
                                            $couleur = $dispo === 0 ? '#c62828' : ($dispo <= 3 ? '#e65100' : 'var(--premiere-couleur)');
                                        ?>
                                        <span style="font-weight:700; color:<?= $couleur ?>;"><?= $nb_inscrits ?></span><span style="color:#aaa;">/<?= htmlspecialchars((string)$cap) ?> pl.</span>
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
                                    [$sv_cls, $sv_lbl, $sv_ico] = match($sv) {
                                        'validee' => ['actif',    'Validée',    'bx-check-circle'],
                                        'refusee' => ['inactif',  'Refusée',    'bx-x-circle'],
                                        default   => ['en-cours', 'En attente', 'bx-time'],
                                    };
                                ?>
                                <td>
                                    <span class="badge-statut <?= $sv_cls ?>">
                                        <i class='bx <?= $sv_ico ?>'></i> <?= $sv_lbl ?>
                                    </span>
                                </td>
                                <td class="actions-cell">
                                    <a href="inscrits.php?id=<?= urlencode($id) ?>" class="btn-action btn-inscrits">
                                        <i class='bx bx-group'></i> Inscrits
                                    </a>
                                    <button class="btn-action btn-action--edit btn-modifier"
                                        data-id="<?= htmlspecialchars($id) ?>"
                                        data-titre="<?= htmlspecialchars($a['titre'] ?? '') ?>"
                                        data-description="<?= htmlspecialchars($a['description'] ?? '') ?>"
                                        data-date="<?= htmlspecialchars($date_input) ?>"
                                        data-lieu="<?= htmlspecialchars($a['lieu'] ?? '') ?>"
                                        data-capacite="<?= htmlspecialchars((string)($cap ?? '')) ?>"
                                        data-prix="<?= htmlspecialchars((string)$prix_val) ?>"
                                        data-type="<?= htmlspecialchars($type) ?>">
                                        <i class='bx bx-edit'></i>
                                    </button>
                                    <form method="GET" action="traitements/activite_delete.php"
                                          onsubmit="return confirm('Supprimer « <?= htmlspecialchars(addslashes($a['titre'] ?? '')) ?> » ?\nCette action est irréversible.');"
                                          style="display:inline;">
                                        <input type="hidden" name="id" value="<?= htmlspecialchars($id) ?>">
                                        <button type="submit" class="btn-action btn-action--delete">
                                            <i class='bx bx-trash'></i>
                                        </button>
                                    </form>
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

    <!-- Modal créer -->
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

    <!-- Modal modifier -->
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

    <style>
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
            text-decoration: none;
            transition: background .2s;
        }
        .btn-inscrits:hover { background: #1565c0; }
    </style>

    <?php require_once 'includes/footer.php'; ?>
    <script src="../assets/js/main.js"></script>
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

    document.getElementById('btn-creer').addEventListener('click', () => ouvrirModal('modal-creer'));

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
    </script>
</body>
</html>
