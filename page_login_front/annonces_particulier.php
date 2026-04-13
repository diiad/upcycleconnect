<?php
session_start();
require_once 'traitements/session_info.php';

// --- Messages de retour après soumission ---
$succes = $_GET['succes'] ?? null;
$erreur = $_GET['erreur'] ?? null;

// --- Récupération des objets ---
$responseObjets = Http::get('http://localhost:8080/objets', [], $_SESSION['token'] ?? null);
$tous_objets = $responseObjets['data'] ?? [];

// Mes annonces : objets déposés par l'utilisateur connecté
$mes_objets = [];
// Annonces disponibles : objets validés des autres utilisateurs
$objets_dispo = [];

if (is_array($tous_objets)) {
    foreach ($tous_objets as $o) {
        if (($o['id_user'] ?? '') === ($_SESSION['id_user'] ?? '')) {
            $mes_objets[] = $o;
        } elseif (($o['statut_validation'] ?? '') === 'validé') {
            $objets_dispo[] = $o;
        }
    }
}

$nb_en_attente = count(array_filter($mes_objets, fn($o) => ($o['statut_validation'] ?? '') === 'en_attente'));

// --- Récupération des conteneurs pour le modal ---
$responseConteneurs = Http::get('http://localhost:8080/conteneurs', [], $_SESSION['token'] ?? null);
$conteneurs = $responseConteneurs['data'] ?? [];

// --- Utilitaire : classe CSS selon statut de validation ---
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
                        <article class="carte objet-liste" data-id="<?= htmlspecialchars($o['id_objet']) ?>">
                            <img src="<?= htmlspecialchars($o['photo_url'] ?? 'assets/img/user-default.png') ?>"
                                alt="<?= htmlspecialchars($o['titre']) ?>" class="objet-liste__image"
                                onerror="this.src='assets/img/user-default.png'">
                            <div class="objet-liste__info">
                                <h3><?= htmlspecialchars($o['titre']) ?></h3>
                                <p>
                                    <i class='bx bx-euro'></i>
                                    <?= ($o['prix'] ?? 0) > 0 ? htmlspecialchars($o['prix']) . '€' : 'Don' ?>
                                </p>
                            </div>
                            <span class="badge-statut <?= classeStatut($o['statut_validation'] ?? '') ?>">
                                <?= htmlspecialchars($o['statut_validation'] ?? 'En attente') ?>
                            </span>
                            <div class="objet-liste__actions">
                                <?php if (($o['statut_validation'] ?? '') !== 'récupéré'): ?>
                                    <i class='bx bx-edit-alt' title="Modifier"></i>
                                <?php endif; ?>
                                <i class='bx bx-trash' title="Supprimer" data-id="<?= htmlspecialchars($o['id_objet']) ?>"></i>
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
            <span class="modal__fermer">&times;</span>
            <h2>Demande de dépôt en conteneur</h2>
            <form id="form-conteneur" method="post" action="traitements/depot.php">
                <div class="connexion__zone">
                    <i class='bx bx-package'></i>
                    <input type="text" name="nom_objet" class="connexion__champ" placeholder="Nom de l'objet" required>
                </div>
                <div class="connexion__zone">
                    <i class='bx bx-category'></i>
                    <select name="categorie" class="connexion__champ">
                        <option>Mobilier</option>
                        <option>Électroménager</option>
                        <option>Vêtements</option>
                        <option>Matériaux</option>
                        <option>Autre</option>
                    </select>
                </div>
                <div class="connexion__zone">
                    <i class='bx bx-map'></i>
                    <select name="id_box" class="connexion__champ">
                        <?php if (empty($conteneurs)): ?>
                            <option>Aucun conteneur disponible</option>
                        <?php else: ?>
                            <?php foreach ($conteneurs as $c): ?>
                                <option value="<?= htmlspecialchars($c['id_box']) ?>">
                                    <?= htmlspecialchars($c['localisation']) ?> — <?= htmlspecialchars($c['etat']) ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
                <button type="submit" class="connexion__bouton">Envoyer la demande</button>
            </form>
        </div>
    </div>

    <?php require_once 'includes/particulier_footer.php'; ?>

    <style>
        .objet-liste__actions {
            display: flex;
            gap: 1rem;
        }

        .objet-liste__actions i {
            font-size: 1.2rem;
            cursor: pointer;
            color: #999;
        }

        .objet-liste__actions i:hover {
            color: var(--premiere-couleur);
        }

        .objet-liste__actions .bx-trash:hover {
            color: var(--couleur-rappel);
        }

        .modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
        }

        .modal__contenu {
            background: white;
            padding: 2rem;
            border-radius: 1rem;
            width: 90%;
            max-width: 520px;
            position: relative;
            max-height: 90vh;
            overflow-y: auto;
        }

        .modal__fermer {
            position: absolute;
            top: 1rem;
            right: 1.5rem;
            font-size: 1.5rem;
            cursor: pointer;
        }

        select.connexion__champ,
        textarea.connexion__champ {
            background: transparent;
            border: none;
            outline: none;
            width: 100%;
            font-family: inherit;
            font-size: inherit;
        }

        .alerte {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.9rem 1.2rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            font-weight: 500;
        }

        .alerte--succes {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .alerte--erreur {
            background: #fdecea;
            color: #c62828;
        }


        .upload-zone {
            border: 2px dashed #ccc;
            border-radius: 0.75rem;
            padding: 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: border-color 0.3s, background 0.3s;
            margin-top: 0.75rem;
            margin-bottom: 0.5rem;
            position: relative;
        }

        .upload-zone:hover,
        .upload-zone.dragover {
            border-color: var(--premiere-couleur, #4caf50);
            background: rgba(76, 175, 80, 0.04);
        }

        .upload-zone__placeholder i {
            font-size: 2.5rem;
            color: #aaa;
            margin-bottom: 0.3rem;
            display: block;
        }

        .upload-zone__placeholder p {
            margin: 0;
            font-weight: 600;
            color: #555;
        }

        .upload-zone__placeholder span {
            font-size: 0.8rem;
            color: #999;
        }

        .upload-zone__preview {
            position: relative;
            display: inline-block;
        }

        .upload-zone__preview img {
            max-width: 100%;
            max-height: 200px;
            border-radius: 0.5rem;
            object-fit: cover;
        }

        .upload-zone__supprimer {
            position: absolute;
            top: -0.5rem;
            right: -0.5rem;
            background: #e53935;
            color: white;
            border: none;
            border-radius: 50%;
            width: 1.8rem;
            height: 1.8rem;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 1.2rem;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
            transition: transform 0.2s;
        }

        .upload-zone__supprimer:hover {
            transform: scale(1.15);
        }
    </style>

    <script src="assets/js/accueil.js"></script>
    <script src="assets/js/annonces.js"></script>
</body>

</html>