<?php
session_start();
require_once 'traitements/session_info.php';

// Messages de retour après soumission
$succes = $_GET['succes'] ?? null;
$erreur = $_GET['erreur'] ?? null;
$code_depot = htmlspecialchars($_GET['code'] ?? '');

// Récupération des objets
$responseObjets = Http::get('http://localhost:8080/objets', [], $_SESSION['token'] ?? null);
$tous_objets = $responseObjets['data'] ?? [];

// Helper : normalise le statut (gère 'valide' et 'validé', 'rejete' et 'refusé', etc.)
function estStatut(string $valeur, string $cle): bool {
    $v = mb_strtolower(trim($valeur));
    return match($cle) {
        'valide'    => str_contains($v, 'valid'),
        'rejete'    => str_contains($v, 'refus') || str_contains($v, 'rejet'),
        'en_attente'=> str_contains($v, 'attente'),
        default     => $v === $cle,
    };
}

// Mes annonces : objets déposés par l'utilisateur connecté
$mes_objets = [];
// Annonces disponibles : objets validés des autres utilisateurs
$objets_dispo = [];

if (is_array($tous_objets)) {
    foreach ($tous_objets as $o) {
        if (($o['id_user'] ?? '') === ($_SESSION['id_user'] ?? '')) {
            $mes_objets[] = $o;
        } elseif (estStatut($o['statut_validation'] ?? '', 'valide')) {
            $objets_dispo[] = $o;
        }
    }
}

$nb_en_attente = count(array_filter($mes_objets, fn($o) => estStatut($o['statut_validation'] ?? '', 'en_attente')));

// Récupération des conteneurs
$responseConteneurs = Http::get('http://localhost:8080/conteneurs', [], $_SESSION['token'] ?? null);
$conteneurs = $responseConteneurs['data'] ?? [];
// Seuls les conteneurs libres peuvent recevoir un dépôt
$conteneurs_libres = array_values(array_filter($conteneurs, fn($c) => ($c['etat'] ?? '') === 'libre'));

// Récupération des dépôts → map id_objet => depot
$responseDepots = Http::get('http://localhost:8080/depots', [], $_SESSION['token'] ?? null);
$tous_depots = $responseDepots['data'] ?? [];
$depots_map = [];
if (is_array($tous_depots)) {
    foreach ($tous_depots as $d) {
        if (!empty($d['id_objet'])) {
            $depots_map[$d['id_objet']] = $d;
        }
    }
}

// Objets validés de l'utilisateur sans dépôt enregistré
$mes_objets_valides_sans_depot = array_values(array_filter(
    $mes_objets,
    fn($o) => estStatut($o['statut_validation'] ?? '', 'valide') && !isset($depots_map[$o['id_objet']])
));

// Utilitaire : classe CSS selon statut de validation
function classeStatut(string $statut): string
{
    $statut = strtolower($statut);
    if (str_contains($statut, 'valid'))
        return 'validee';
    if (str_contains($statut, 'attente'))
        return 'en-attente';
    if (str_contains($statut, 'récup'))
        return 'recupere';
    if (str_contains($statut, 'refus'))
        return 'refus';
    return 'en-attente';
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/css/styles.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <title>Mes annonces - UpcycleConnect</title>
</head>

<body>
    <?php require_once 'includes/particulier_header.php'; ?>

    <main class="principal">

        <?php if ($succes === 'annonce'): ?>
            <div class="alerte alerte--succes">
                <i class='bx bx-check-circle'></i> Annonce déposée avec succès ! Elle sera visible après validation.
            </div>
        <?php elseif ($succes === 'suppression'): ?>
            <div class="alerte alerte--succes">
                <i class='bx bx-check-circle'></i> Annonce supprimée avec succès.
            </div>
        <?php elseif ($succes === 'depot' && $code_depot):
            $id_depot_url = htmlspecialchars($_GET['id_depot'] ?? '');
            $id_box_url   = htmlspecialchars($_GET['id_box']   ?? '');
        ?>
            <div class="alerte alerte--succes">
                <i class='bx bx-check-circle'></i>
                Dépôt enregistré ! Votre code-barre est prêt.
                <div style="display:flex; gap:0.6rem; margin-top:0.5rem; flex-wrap:wrap;">
                    <a href="barcode.php?code=<?= urlencode($code_depot) ?>&id_depot=<?= urlencode($id_depot_url) ?>&id_box=<?= urlencode($id_box_url) ?>"
                       target="_blank" class="btn-copier" style="text-decoration:none;">
                        <i class='bx bx-barcode'></i> Voir le code-barre
                    </a>
                    <button class="btn-copier" onclick="navigator.clipboard.writeText('<?= $code_depot ?>'); this.textContent='✓ Copié !'; setTimeout(()=>this.textContent='Copier le code',2000)">
                        Copier le code
                    </button>
                </div>
            </div>
        <?php elseif ($erreur === 'depot_incomplet'): ?>
            <div class="alerte alerte--erreur">
                <i class='bx bx-error-circle'></i> Veuillez sélectionner un objet et un conteneur.
            </div>
        <?php elseif ($erreur === 'depot_api'): ?>
            <div class="alerte alerte--erreur">
                <i class='bx bx-error-circle'></i> Erreur lors de l'enregistrement du dépôt, veuillez réessayer.
            </div>
        <?php elseif ($erreur === 'titre_manquant'): ?>
            <div class="alerte alerte--erreur">
                <i class='bx bx-error-circle'></i> Le titre est obligatoire.
            </div>
        <?php elseif ($erreur === 'api'): ?>
            <div class="alerte alerte--erreur">
                <i class='bx bx-error-circle'></i> Une erreur est survenue, veuillez réessayer.
            </div>
        <?php elseif ($erreur === 'image_trop_grande'): ?>
            <div class="alerte alerte--erreur">
                <i class='bx bx-error-circle'></i> L'image est trop volumineuse (max 5 Mo).
            </div>
        <?php elseif ($erreur === 'format_image'): ?>
            <div class="alerte alerte--erreur">
                <i class='bx bx-error-circle'></i> Format d'image non supporté. Utilisez JPG, PNG, WEBP ou GIF.
            </div>
        <?php endif; ?>

        <div class="accueil__actions">
            <button class="bouton bouton--principal" id="btn-deposer-annonce">
                <i class='bx bx-plus-circle'></i> Déposer une annonce
            </button>
            <button class="bouton bouton--secondaire" id="btn-demande-conteneur">
                <i class='bx bx-cube'></i> Demander un conteneur
            </button>
        </div>

        <!-- Mes annonces -->
        <div class="accueil__section">
            <div class="section__entete">
                <h2 class="section__titre">Mes annonces</h2>
                <div style="display:flex; gap:0.5rem; align-items:center;">
                    <span class="section__badge"><?= count($mes_objets) ?> annonce<?= count($mes_objets) > 1 ? 's' : '' ?></span>
                    <?php if ($nb_en_attente > 0): ?>
                        <span class="section__badge" style="background-color:var(--couleur-attention, #ff9800); color:#333;"><?= $nb_en_attente ?> en attente</span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="liste-objets" id="mes-annonces">
                <?php if (empty($mes_objets)): ?>
                    <p style="color:#999; padding:1rem;">Aucune annonce déposée pour le moment.</p>
                <?php else: ?>
                    <?php foreach ($mes_objets as $o): ?>
                        <?php
                            $statut   = $o['statut_validation'] ?? 'en_attente';
                            $id_objet = htmlspecialchars($o['id_objet']);
                            $titre    = htmlspecialchars($o['titre']);
                            $depot      = $depots_map[$o['id_objet']] ?? null;
                            $aDepot     = $depot !== null;
                            $estValide  = estStatut($statut, 'valide');
                        ?>
                        <article class="carte objet-liste" data-id="<?= $id_objet ?>">
                            <img src="<?= htmlspecialchars($o['photo_url'] ?? 'assets/img/user-default.png') ?>"
                                alt="<?= $titre ?>" class="objet-liste__image"
                                onerror="this.src='assets/img/user-default.png'">
                            <div class="objet-liste__info">
                                <h3><?= $titre ?></h3>
                                <p>
                                    <i class='bx bx-euro'></i>
                                    <?= ($o['prix'] ?? 0) > 0 ? htmlspecialchars($o['prix']) . '€' : 'Don' ?>
                                </p>

                                <?php if ($aDepot): ?>
                                    <!-- Code-barre du dépôt -->
                                    <div class="depot-info">
                                        <i class='bx bx-barcode' style="color:#558b2f;"></i>
                                        <a href="barcode.php?code=<?= urlencode($depot['code_barre_unique']) ?>&id_depot=<?= urlencode($depot['id_depot']) ?>&id_box=<?= urlencode($depot['id_box']) ?>"
                                           target="_blank" class="btn-copier" style="text-decoration:none;">
                                            Voir le code-barre
                                        </a>
                                        <button class="btn-copier btn-copier--small"
                                            onclick="navigator.clipboard.writeText('<?= htmlspecialchars($depot['code_barre_unique']) ?>'); this.textContent='✓'; setTimeout(()=>this.textContent='⎘',1500)">⎘</button>
                                    </div>
                                <?php elseif ($estValide && !empty($conteneurs_libres)): ?>
                                    <!-- Bouton déposer en conteneur -->
                                    <button class="btn-deposer-conteneur bouton bouton--xs"
                                        data-id="<?= $id_objet ?>"
                                        data-nom="<?= $titre ?>">
                                        <i class='bx bx-cube'></i> Déposer en conteneur
                                    </button>
                                <?php elseif ($estValide && empty($conteneurs_libres)): ?>
                                    <span style="font-size:0.78rem; color:#999;"><i class='bx bx-info-circle'></i> Aucun conteneur libre</span>
                                <?php endif; ?>
                            </div>

                            <span class="badge-statut <?= classeStatut($statut) ?>">
                                <?= htmlspecialchars($statut) ?>
                            </span>

                            <div class="objet-liste__actions">
                                <?php if ($statut !== 'recupere'): ?>
                                    <i class='bx bx-edit-alt' title="Modifier"></i>
                                <?php endif; ?>
                                <i class='bx bx-trash' title="Supprimer" data-id="<?= $id_objet ?>"></i>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>


        <div class="accueil__section">
            <div class="section__entete">
                <h2 class="section__titre">Annonces disponibles</h2>
                <a href="#" class="section__lien">Voir tout <i class='bx bx-right-arrow-alt'></i></a>
            </div>
            <div class="grille-cartes grille-cartes--deux" id="annonces-dispo">
                <?php if (empty($objets_dispo)): ?>
                    <p style="color:#999; padding:1rem;">Aucune annonce disponible pour le moment.</p>
                <?php else: ?>
                    <?php foreach (array_slice($objets_dispo, 0, 6) as $o): ?>
                        <article class="carte objet">
                            <div class="carte__image">
                                <img src="<?= htmlspecialchars($o['photo_url'] ?? 'assets/img/user-default.png') ?>"
                                    alt="<?= htmlspecialchars($o['titre']) ?>" onerror="this.src='assets/img/user-default.png'">
                            </div>
                            <div class="carte__contenu">
                                <h3 class="carte__titre"><?= htmlspecialchars($o['titre']) ?></h3>
                                <p class="carte__donneur">
                                    <?= ($o['prix'] ?? 0) > 0 ? htmlspecialchars($o['prix']) . '€' : 'Don' ?>
                                </p>
                                <?php if (!empty($o['description'])): ?>
                                    <p style="font-size:0.85rem; color:#666;">
                                        <?= htmlspecialchars(mb_strimwidth($o['description'], 0, 60, '...')) ?>
                                    </p>
                                <?php endif; ?>
                                <div class="carte__footer">
                                    <span class="carte__etat etat--disponible">Disponible</span>
                                    <button class="carte__favori"><i class='bx bx-heart'></i></button>
                                </div>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>


    <div id="modal-annonce" class="modal" style="display:none;">
        <div class="modal__contenu">
            <span class="modal__fermer" data-modal="modal-annonce">&times;</span>
            <h2><i class='bx bx-plus-circle'></i> Déposer une annonce</h2>
            <form method="post" action="traitements/objet.php" enctype="multipart/form-data">

                <div class="connexion__zone">
                    <i class='bx bx-rename'></i>
                    <input type="text" name="titre" class="connexion__champ" placeholder="Titre de l'objet *" required>
                </div>

                <div class="connexion__zone">
                    <i class='bx bx-text'></i>
                    <textarea name="description" class="connexion__champ"
                        placeholder="Description (état, dimensions...)" rows="3" style="resize:vertical;"></textarea>
                </div>

                <div class="upload-zone" id="upload-zone">
                    <input type="file" name="photo" id="input-photo" accept="image/*" hidden>
                    <div class="upload-zone__placeholder" id="upload-placeholder">
                        <i class='bx bx-cloud-upload'></i>
                        <p>Cliquez ou glissez une image ici</p>
                        <span>JPG, PNG, WEBP — max 5 Mo</span>
                    </div>
                    <div class="upload-zone__preview" id="upload-preview" style="display:none;">
                        <img id="preview-img" src="" alt="Aperçu">
                        <button type="button" class="upload-zone__supprimer" id="btn-suppr-photo" title="Supprimer">
                            <i class='bx bx-x'></i>
                        </button>
                    </div>
                </div>

                <div class="connexion__zone">
                    <i class='bx bx-transfer'></i>
                    <select name="type_transaction" id="select-type-transaction" class="connexion__champ">
                        <option value="don">Don gratuit</option>
                        <option value="vente">Vente</option>
                        <option value="echange">Échange</option>
                    </select>
                </div>

                <div class="connexion__zone" id="zone-prix" style="display:none;">
                    <i class='bx bx-euro'></i>
                    <input type="number" name="prix" class="connexion__champ" placeholder="Prix (€)" min="0"
                        step="0.01">
                </div>

                <div class="connexion__zone">
                    <i class='bx bx-map'></i>
                    <select name="id_box" class="connexion__champ">
                        <option value="">— Pas de conteneur (dépôt direct) —</option>
                        <?php foreach ($conteneurs as $c): ?>
                            <option value="<?= htmlspecialchars($c['id_box']) ?>">
                                <?= htmlspecialchars($c['localisation']) ?> — <?= htmlspecialchars($c['etat']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <button type="submit" class="connexion__bouton">
                    <i class='bx bx-send'></i> Envoyer pour validation
                </button>
            </form>
        </div>
    </div>

    
    <div id="modal-conteneur" class="modal" style="display:none;">
        <div class="modal__contenu">
            <span class="modal__fermer" data-modal="modal-conteneur">&times;</span>
            <h2><i class='bx bx-cube'></i> Déposer dans un conteneur</h2>

            <?php if (empty($mes_objets_valides_sans_depot)): ?>
                <p style="color:#999; margin-top:1rem;">
                    Aucun objet validé sans dépôt pour le moment.<br>
                    Déposez d'abord une annonce et attendez la validation admin.
                </p>
            <?php elseif (empty($conteneurs_libres)): ?>
                <p style="color:#999; margin-top:1rem;">
                    Aucun conteneur libre disponible pour le moment.
                </p>
            <?php else: ?>
                <form id="form-conteneur" method="post" action="traitements/depot.php">
                    <input type="hidden" name="id_objet" id="depot-id-objet">

                    <!-- Nom de l'objet pré-sélectionné (depuis le bouton carte) -->
                    <div id="depot-objet-preselect" style="display:none; margin-bottom:0.75rem;">
                        <p style="font-size:0.9rem; color:#555;">Objet sélectionné :</p>
                        <strong id="depot-nom-objet" style="font-size:1rem;"></strong>
                    </div>

                    <!-- Sélecteur d'objet (depuis le bouton général) -->
                    <div class="connexion__zone" id="zone-select-objet">
                        <i class='bx bx-package'></i>
                        <select id="select-objet-depot" class="connexion__champ">
                            <option value="">— Choisissez un objet validé —</option>
                            <?php foreach ($mes_objets_valides_sans_depot as $o): ?>
                                <option value="<?= htmlspecialchars($o['id_objet']) ?>"
                                    data-nom="<?= htmlspecialchars($o['titre']) ?>">
                                    <?= htmlspecialchars($o['titre']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Sélecteur de conteneur libre -->
                    <div class="connexion__zone">
                        <i class='bx bx-map'></i>
                        <select name="id_box" class="connexion__champ" required>
                            <option value="">— Choisissez un conteneur —</option>
                            <?php foreach ($conteneurs_libres as $c): ?>
                                <option value="<?= htmlspecialchars($c['id_box']) ?>">
                                    <?= htmlspecialchars($c['localisation']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <button type="submit" class="connexion__bouton" id="btn-confirmer-depot" disabled>
                        <i class='bx bx-send'></i> Confirmer le dépôt
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <?php require_once 'includes/particulier_footer.php'; ?>


    <script src="assets/js/accueil.js"></script>
    <script src="assets/js/annonces.js"></script>
</body>

</html>