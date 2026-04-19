<?php
session_start();
require_once 'Http.php';
require_once '../traitements/session_info.php';

$succes = $_GET['succes'] ?? null;
$erreur = $_GET['erreur'] ?? null;
$code   = $_GET['code']   ?? null; // code barre du dernier dépôt créé

// Chargement des conteneurs
$responseConteneurs = Http::get("http://localhost:8080/conteneurs", [], $_SESSION['token'] ?? null);
$conteneurs = $responseConteneurs['data'] ?? [];
if (!is_array($conteneurs)) $conteneurs = [];

$nbTotal   = count($conteneurs);
$nbLibre   = count(array_filter($conteneurs, fn($c) => ($c['etat'] ?? '') === 'libre'));
$nbOccupe  = count(array_filter($conteneurs, fn($c) => ($c['etat'] ?? '') === 'occupe'));
$nbReserve = count(array_filter($conteneurs, fn($c) => ($c['etat'] ?? '') === 'reserve'));

$conteneurs_map = [];
foreach ($conteneurs as $c) {
    $conteneurs_map[$c['id_box']] = $c;
}

// Chargement des objets validés (pour le formulaire de dépôt)
$responseObjets = Http::get("http://localhost:8080/objets", [], $_SESSION['token'] ?? null);
$tous_objets = $responseObjets['data'] ?? [];
if (!is_array($tous_objets)) $tous_objets = [];
$objets_valides = array_filter($tous_objets, fn($o) => ($o['statut_validation'] ?? '') === 'valide');

// Chargement des dépôts si un conteneur est sélectionné
$voir_depots_id        = $_GET['voir_depots'] ?? null;
$depots                = [];
$conteneur_selectionne = null;
if ($voir_depots_id) {
    $responseDepots = Http::get(
        "http://localhost:8080/conteneurs/" . $voir_depots_id . "/depots",
        [],
        $_SESSION['token'] ?? null
    );
    $depots = $responseDepots['data'] ?? [];
    if (!is_array($depots)) $depots = [];
    $conteneur_selectionne = $conteneurs_map[$voir_depots_id] ?? null;
}

$labels_etat = ['libre' => 'Libre', 'occupe' => 'Occupé', 'reserve' => 'Réservé'];

// Index des objets par id pour affichage rapide
$objets_map = [];
foreach ($tous_objets as $o) {
    $objets_map[$o['id_objet']] = $o;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Conteneurs / Box - UpcycleConnect</title>
</head>
<body>
    <?php require_once 'includes/header.php'; ?>

    <main class="principal">
        <div class="admin-dashboard">
            <?php include 'includes/sidebar.php'; ?>

            <div class="admin-main">

                <?php if ($succes === 'conteneur_cree'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Conteneur créé avec succès.</div>
                <?php elseif ($succes === 'conteneur_modifie'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Conteneur mis à jour.</div>
                <?php elseif ($succes === 'conteneur_supprime'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Conteneur supprimé.</div>
                <?php elseif ($succes === 'depot_cree'): ?>
                    <div class="alerte alerte--succes">
                        <i class='bx bx-check-circle'></i> Dépôt créé avec succès. Code barre :
                        <span class="code-highlight"><?= htmlspecialchars($code ?? '') ?></span>
                    </div>
                <?php elseif ($succes === 'depot_recupere'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Dépôt marqué comme récupéré.</div>
                <?php elseif ($succes === 'depot_supprime'): ?>
                    <div class="alerte alerte--succes"><i class='bx bx-check-circle'></i> Dépôt supprimé.</div>
                <?php elseif ($erreur === 'api'): ?>
                    <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Une erreur est survenue lors de la communication avec l'API.</div>
                <?php elseif ($erreur === 'champs'): ?>
                    <div class="alerte alerte--erreur"><i class='bx bx-error-circle'></i> Veuillez remplir tous les champs obligatoires.</div>
                <?php endif; ?>

                <!-- STATS -->
                <section class="admin-stats">
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-cabinet' style="color:var(--couleur-admin-fonce)"></i>
                        <div class="stat-admin-contenu"><h3>Total conteneurs</h3><span class="stat-valeur"><?= $nbTotal ?></span></div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-check-circle color-succes'></i>
                        <div class="stat-admin-contenu"><h3>Libres</h3><span class="stat-valeur color-succes"><?= $nbLibre ?></span></div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-package color-warning'></i>
                        <div class="stat-admin-contenu"><h3>Occupés</h3><span class="stat-valeur color-warning"><?= $nbOccupe ?></span></div>
                    </div>
                    <div class="carte carte--admin-stat">
                        <i class='bx bx-time' style="color:#F57F17"></i>
                        <div class="stat-admin-contenu"><h3>Réservés</h3><span class="stat-valeur" style="color:#F57F17"><?= $nbReserve ?></span></div>
                    </div>
                </section>

                <!-- LISTE DES CONTENEURS -->
                <section class="accueil__section">
                    <div class="section__entete">
                        <h2 class="section__titre">Liste des conteneurs</h2>
                        <button class="bouton bouton--validation" id="btn-creer-conteneur">
                            <i class='bx bx-plus'></i> Ajouter un conteneur
                        </button>
                    </div>

                    <?php if (empty($conteneurs)): ?>
                        <p class="text-muted mt-md">Aucun conteneur enregistré.</p>
                    <?php else: ?>
                        <div class="overflow-x">
                            <table class="table-conteneurs">
                                <thead>
                                    <tr>
                                        <th>Localisation</th>
                                        <th>État</th>
                                        <th>ID (court)</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($conteneurs as $c): ?>
                                        <?php $etat = $c['etat'] ?? 'libre'; ?>
                                        <tr>
                                            <td><strong><?= htmlspecialchars($c['localisation'] ?? '-') ?></strong></td>
                                            <td><span class="badge-etat <?= $etat ?>"><?= $labels_etat[$etat] ?? $etat ?></span></td>
                                            <td class="cell-mono"><?= htmlspecialchars(substr($c['id_box'] ?? '', 0, 8)) ?>…</td>
                                            <td>
                                                <a class="btn-action btn-action--depot"
                                                   href="conteneurs.php?voir_depots=<?= htmlspecialchars($c['id_box']) ?>">
                                                    <i class='bx bx-barcode'></i> Dépôts
                                                </a>
                                                <button class="btn-action btn-action--edit btn-modifier"
                                                    data-id="<?= htmlspecialchars($c['id_box']) ?>"
                                                    data-localisation="<?= htmlspecialchars($c['localisation']) ?>"
                                                    data-etat="<?= $etat ?>">
                                                    <i class='bx bx-edit'></i> Modifier
                                                </button>
                                                <button class="btn-action btn-action--delete btn-supprimer"
                                                    data-id="<?= htmlspecialchars($c['id_box']) ?>"
                                                    data-localisation="<?= htmlspecialchars($c['localisation']) ?>">
                                                    <i class='bx bx-trash'></i> Supprimer
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </section>

                <!-- SECTION DÉPÔTS -->
                <?php if ($voir_depots_id && $conteneur_selectionne): ?>
                    <section class="accueil__section">
                        <a href="conteneurs.php" class="section-depots__retour">
                            <i class='bx bx-arrow-back'></i> Retour à la liste
                        </a>
                        <div class="section__entete">
                            <h2 class="section__titre">
                                <i class='bx bx-barcode'></i>
                                Dépôts — <?= htmlspecialchars($conteneur_selectionne['localisation'] ?? '') ?>
                            </h2>
                            <button class="bouton bouton--validation" id="btn-creer-depot">
                                <i class='bx bx-barcode-reader'></i> Générer un dépôt
                            </button>
                        </div>

                        <?php if (empty($depots)): ?>
                            <p class="text-muted mt-md">Aucun dépôt enregistré pour ce conteneur.</p>
                        <?php else: ?>
                            <?php foreach ($depots as $d): ?>
                                <?php
                                $dateDepot = !empty($d['date_depot'])        ? date('d/m/Y', strtotime($d['date_depot']))        : '—';
                                $dateRecup = !empty($d['date_recuperation']) ? date('d/m/Y', strtotime($d['date_recuperation'])) : 'En cours';
                                $enCours   = empty($d['date_recuperation']);
                                ?>
                                <div class="depot-item">
                                    <div class="depot-item__header">
                                        <span class="code-barre"><?= htmlspecialchars($d['code_barre_unique'] ?? '') ?></span>
                                        <span class="badge-etat <?= $enCours ? 'occupe' : 'libre' ?>">
                                            <?= $enCours ? 'En dépôt' : 'Récupéré' ?>
                                        </span>
                                    </div>
                                    <?php
                                    $objet_lie = $objets_map[$d['id_objet'] ?? ''] ?? null;
                                    if ($objet_lie): ?>
                                        <div class="text-sm mb-sm">
                                            <i class='bx bx-box'></i>
                                            Objet : <strong><?= htmlspecialchars($objet_lie['titre'] ?? '') ?></strong>
                                            <span class="text-muted">(<?= $objet_lie['type_transaction'] === 'don' ? 'Don' : 'Vente' ?>)</span>
                                        </div>
                                    <?php endif; ?>
                                    <div class="depot-item__dates">
                                        <i class='bx bx-calendar'></i> Déposé le : <strong><?= $dateDepot ?></strong>
                                        &nbsp;|&nbsp;
                                        <i class='bx bx-calendar-check'></i> Récupéré le : <strong><?= $dateRecup ?></strong>
                                    </div>
                                    <div class="depot-item__actions">
                                        <?php if ($enCours): ?>
                                            <button class="btn-action btn-action--recup btn-recuperer"
                                                data-id="<?= htmlspecialchars($d['id_depot']) ?>"
                                                data-box="<?= htmlspecialchars($voir_depots_id) ?>">
                                                <i class='bx bx-check'></i> Marquer récupéré
                                            </button>
                                        <?php endif; ?>
                                        <button class="btn-action btn-action--delete btn-suppr-depot"
                                            data-id="<?= htmlspecialchars($d['id_depot']) ?>"
                                            data-box="<?= htmlspecialchars($voir_depots_id) ?>">
                                            <i class='bx bx-trash'></i> Supprimer
                                        </button>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </section>
                <?php endif; ?>

            </div>
        </div>
    </main>

    <!-- Modal : Créer un dépôt -->
    <div id="modal-creer-depot" class="modal" style="display:none;">
        <div class="modal__contenu">
            <span class="modal__fermer" data-modal="modal-creer-depot">&times;</span>
            <h2><i class='bx bx-barcode-reader'></i> Générer un dépôt</h2>
            <form method="POST" action="traitements/depot_create.php">
                <input type="hidden" name="id_box" value="<?= htmlspecialchars($voir_depots_id ?? '') ?>">
                <div class="connexion__zone">
                    <i class='bx bx-box'></i>
                    <select name="id_objet" class="connexion__champ" required>
                        <option value="">-- Sélectionner un objet validé --</option>
                        <?php foreach ($objets_valides as $o): ?>
                            <option value="<?= htmlspecialchars($o['id_objet']) ?>">
                                <?= htmlspecialchars($o['titre']) ?>
                                (<?= $o['type_transaction'] === 'don' ? 'Don' : 'Vente — ' . number_format($o['prix'], 2, ',', ' ') . ' €' ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <?php if (empty($objets_valides)): ?>
                    <p class="color-warning text-sm mt-sm">
                        <i class='bx bx-info-circle'></i> Aucun objet validé disponible pour le dépôt.
                    </p>
                <?php endif; ?>
                <button type="submit" class="connexion__bouton" <?= empty($objets_valides) ? 'disabled' : '' ?>>
                    <i class='bx bx-barcode'></i> Générer le code barre
                </button>
            </form>
        </div>
    </div>

    <!-- Modal : Créer un conteneur -->
    <div id="modal-creer-conteneur" class="modal" style="display:none;">
        <div class="modal__contenu">
            <span class="modal__fermer" data-modal="modal-creer-conteneur">&times;</span>
            <h2><i class='bx bx-plus-circle'></i> Nouveau conteneur</h2>
            <form method="POST" action="traitements/conteneur_create.php">
                <div class="connexion__zone">
                    <i class='bx bx-map-pin'></i>
                    <input type="text" name="localisation" class="connexion__champ" placeholder="Localisation *" required>
                </div>
                <div class="connexion__zone">
                    <i class='bx bx-info-circle'></i>
                    <select name="etat" class="connexion__champ">
                        <option value="libre">Libre</option>
                        <option value="occupe">Occupé</option>
                        <option value="reserve">Réservé</option>
                    </select>
                </div>
                <button type="submit" class="connexion__bouton">
                    <i class='bx bx-check'></i> Créer le conteneur
                </button>
            </form>
        </div>
    </div>

    <!-- Modal : Modifier un conteneur -->
    <div id="modal-modifier-conteneur" class="modal" style="display:none;">
        <div class="modal__contenu">
            <span class="modal__fermer" data-modal="modal-modifier-conteneur">&times;</span>
            <h2><i class='bx bx-edit'></i> Modifier le conteneur</h2>
            <form method="POST" action="traitements/conteneur_update.php">
                <input type="hidden" name="id" id="edit-id">
                <div class="connexion__zone">
                    <i class='bx bx-map-pin'></i>
                    <input type="text" name="localisation" id="edit-localisation" class="connexion__champ" placeholder="Localisation *" required>
                </div>
                <div class="connexion__zone">
                    <i class='bx bx-info-circle'></i>
                    <select name="etat" id="edit-etat" class="connexion__champ">
                        <option value="libre">Libre</option>
                        <option value="occupe">Occupé</option>
                        <option value="reserve">Réservé</option>
                    </select>
                </div>
                <button type="submit" class="connexion__bouton">
                    <i class='bx bx-save'></i> Enregistrer les modifications
                </button>
            </form>
        </div>
    </div>

    <?php require_once 'includes/footer.php'; ?>

    <script src="assets/js/main.js"></script>
    <script>
        function ouvrirModal(id) { document.getElementById(id).style.display = 'flex'; }
        function fermerModal(id) { document.getElementById(id).style.display = 'none'; }

        // Fermer les modals
        document.querySelectorAll('.modal__fermer[data-modal]').forEach(btn => {
            btn.addEventListener('click', () => fermerModal(btn.dataset.modal));
        });
        window.addEventListener('click', e => {
            ['modal-creer-depot', 'modal-creer-conteneur', 'modal-modifier-conteneur'].forEach(id => {
                const m = document.getElementById(id);
                if (m && e.target === m) fermerModal(id);
            });
        });

        // Bouton créer conteneur
        document.getElementById('btn-creer-conteneur')?.addEventListener('click', () => ouvrirModal('modal-creer-conteneur'));

        // Bouton générer dépôt
        document.getElementById('btn-creer-depot')?.addEventListener('click', () => ouvrirModal('modal-creer-depot'));

        // Boutons modifier → pré-remplir le formulaire
        document.querySelectorAll('.btn-modifier').forEach(btn => {
            btn.addEventListener('click', () => {
                document.getElementById('edit-id').value           = btn.dataset.id;
                document.getElementById('edit-localisation').value = btn.dataset.localisation;
                document.getElementById('edit-etat').value         = btn.dataset.etat;
                ouvrirModal('modal-modifier-conteneur');
            });
        });

        // Boutons supprimer conteneur
        document.querySelectorAll('.btn-supprimer').forEach(btn => {
            btn.addEventListener('click', () => {
                if (confirm('Supprimer le conteneur "' + btn.dataset.localisation + '" ?\nCette action est irréversible.')) {
                    window.location.href = 'traitements/conteneur_delete.php?id=' + encodeURIComponent(btn.dataset.id);
                }
            });
        });

        // Boutons marquer récupéré
        document.querySelectorAll('.btn-recuperer').forEach(btn => {
            btn.addEventListener('click', () => {
                if (confirm('Marquer ce dépôt comme récupéré ?')) {
                    window.location.href = 'traitements/depot_recupere.php?id_depot=' + encodeURIComponent(btn.dataset.id) + '&id_box=' + encodeURIComponent(btn.dataset.box);
                }
            });
        });

        // Boutons supprimer dépôt
        document.querySelectorAll('.btn-suppr-depot').forEach(btn => {
            btn.addEventListener('click', () => {
                if (confirm('Supprimer ce dépôt ? Cette action est irréversible.')) {
                    window.location.href = 'traitements/depot_delete.php?id_depot=' + encodeURIComponent(btn.dataset.id) + '&id_box=' + encodeURIComponent(btn.dataset.box);
                }
            });
        });
    </script>
</body>
</html>
