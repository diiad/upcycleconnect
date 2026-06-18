# Entrées Journal de Bord — Avril à Juin 2026
# UpcycleConnect — Projet Annuel ESGI 2ème année
# Équipe : Diadieu Doucoure, Alexis, Rayan

---

## Semaine du 31 mars au 6 avril 2026

**Travaux réalisés :**
Mise en place du système de récupération d'objets côté back-office. Premières routes API en Go pour la gestion des récupérations en attente (POST /recuperations-pending). Plusieurs itérations sur l'API pour stabiliser les endpoints existants (utilisateurs, objets, dépôts).

**Décisions techniques :**
Adoption définitive de Go 1.22+ avec le nouveau système de routage natif (`http.HandleFunc("GET /path", handler)`) sans dépendance externe. Authentification JWT via middleware `utils.CheckSession`.

---

## Semaine du 7 au 13 avril 2026

**Travaux réalisés :**
Implémentation complète du système d'authentification avec JWT et Bcrypt. Mise en place du back-office administrateur avec gestion des sessions par rôle (particulier, professionnel, salarié, admin). Mise à jour du script SQL de la base de données.

**Décisions techniques :**
Séparation claire des rôles côté PHP : chaque rôle dispose de son propre header/footer et de ses propres pages. Protection des routes API par token JWT transmis via header `Authorization: Bearer`.

---

## Semaine du 14 au 20 avril 2026

**Travaux réalisés :**
Commit majeur regroupant plusieurs fonctionnalités développées en parallèle :
- Gestion complète des abonnements (CRUD back-office + plans tarifaires)
- Gestion des activités, articles et contenus éditoriaux
- Amélioration des profils utilisateurs (particulier et professionnel)
- Système de réservations et de rendez-vous pour les activités
- Outils de configuration : paramètres généraux, génération de codes-barres
- Stabilisation de l'API Go (nouveaux endpoints, gestion des erreurs, sécurité JWT)
- Mise à jour complète du schéma de base de données

Début du module IA : premières explorations avec Python, pandas et sklearn pour l'analyse des données utilisateurs.

---

## Semaine du 21 au 27 avril 2026

**Travaux réalisés :**
Avancement du module IA : création d'un dataset synthétique de 700 utilisateurs, entraînement d'un modèle Random Forest (sklearn) pour prédire le type de prestation adapté à chaque profil. Précision atteinte : ~71%. Intégration des graphiques générés dans le back-office (`back/stats_ia.php`).

Multiples améliorations côté frontend : nouvelles pages, corrections UX, amélioration du design général des pages particulier et professionnel.

**Décisions techniques :**
Le module IA fonctionne de manière indépendante (notebook Python) et génère des graphiques statiques affichés dans le back-office. Pas d'inférence en temps réel pour ne pas alourdir l'infrastructure.

---

## Semaine du 28 avril au 4 mai 2026

**Travaux réalisés :**
Dockerisation complète de l'application :
- `api/Dockerfile` : build multi-stage Go → image alpine légère
- `page_login_front/Dockerfile` : PHP-FPM + nginx Alpine
- `docker-compose.yml` : orchestration des 3 services (db MySQL :3307, api :8080, front :8088)

Initialisation des variables d'environnement (DB_HOST, DB_PORT, JWT_SECRET) pour permettre le déploiement sans modification du code source.

---

## Semaine du 5 au 11 mai 2026

**Travaux réalisés :**
Implémentation du score d'upcycling écologique :
- Algorithme de calcul en Go (`api/utils/upcycling_score.go`) basé sur la catégorie et l'état de l'objet
- Route `POST /upcycling-score` exposée dans l'API
- Page `upcycling_score.php` avec formulaire de simulation interactif

Formule de calcul : `score = int(coef × valeurEtat) + constante` avec des coefficients par catégorie (électronique : 4.0, mobilier : 2.5, vêtements : 2.0, jardinage : 1.5, autre : 1.0).

---

## Semaine du 25 au 31 mai 2026

**Travaux réalisés :**
Conversion massive de maquettes HTML en pages PHP fonctionnelles connectées à l'API — 11 nouvelles pages livrées :

*Côté particulier :*
- `messagerie.php` — interface de messagerie (UI shell, API à venir)
- `planning_particulier.php` — calendrier mensuel connecté à `/reservations`
- `notifications.php` — page de notifications connectée à `/notifications`
- `contact.php` — formulaire de contact avec traitement PHP
- `qui_sommes_nous.php` — page institutionnelle
- `tutoriel.php` — guide interactif de prise en main

*Côté professionnel :*
- `factures.php` — affichage des factures via `/factures`
- `forum_professionnel.php` — forum dédié aux pros via `/forums`
- `sujet_professionnel.php` — fil de discussion avec création/suppression de messages

*Pages publiques :*
- `mot_de_passe_oublie.php` — formulaire de réinitialisation

*Traitements :*
- `contact_send.php`, `sujet_create_pro.php`, `message_create_pro.php`, `message_delete_pro.php`

Corrections post-démo : ajout de la route `GET /notifications` (stub retournant `[]`), ajout de `GET /factures` avec JOIN sur les transactions, correction des champs `montant_ttc` et `date_emission` dans `factures.php`, masquage du formulaire contact après succès.

---

## Semaine du 1er au 7 juin 2026

**Travaux réalisés :**
Correction de deux bugs identifiés lors d'une session de tests :

1. **Bug sujet_professionnel.php** : la vérification `empty($sujet)` ne fonctionnait pas sur une réponse 404 car `Http::request` retourne la string brute quand `json_decode` échoue — string non vide donc pas de redirection. Corrigé en vérifiant explicitement `$rSujet['status'] !== 200`.

2. **Bug planning_particulier.php** : `GET /reservations` retourne toutes les réservations de tous les utilisateurs. Sans filtre côté PHP, le calendrier affichait les réservations des autres comptes. Corrigé avec un `array_filter` sur `id_user` après récupération.

---

## Semaine du 1er au 7 juin 2026 (suite)

**Travaux réalisés :**
Implémentation du système multilingue FR/EN :
- `lang/lang.php` : chargeur central avec fonctions `__()`, `__a()` et `lang_switcher()`
- `lang/fr.php` / `lang/en.php` : fichiers de traduction (~230 clés chacun)
- Switcher 🇫🇷/🇬🇧 injecté dans les headers particulier, professionnel et la page de connexion
- Chargement automatique de la langue via la session PHP
- 15+ pages entièrement traduites

Architecture extensible : pour ajouter une langue, il suffit de créer `lang/xx.php` avec les mêmes clés.

---

## Semaine du 8 au 14 juin 2026

**Travaux réalisés — 9 juin :**

*Calendrier planning :*
Refonte du retour API `GET /reservations` : nouveau struct `ReservationWithActivite` avec LEFT JOIN sur la table `activite` pour inclure le titre et le type. Le calendrier `planning_particulier.php` affiche maintenant les vrais titres et différencie visuellement les formations (bleu), ateliers (vert) et événements (orange).

*Tutoriel persistant en base de données :*
Migration SQL : ajout de `tutoriel_vu TINYINT(1) DEFAULT 0` dans la table `utilisateur`. Remplacement de l'ancien `localStorage` JavaScript par une vérification côté PHP + appel API `POST /users/{id}/tutoriel-vu`. L'overlay ne s'affiche plus après le premier passage, même si l'utilisateur change de navigateur ou d'appareil.

**Travaux réalisés — 10 juin :**

*Intégration des paiements Stripe (mode test) :*
- Installation de `stripe/stripe-php` v20.2.0 via Composer
- `traitements/stripe_checkout.php` : création de Checkout Session Stripe avec metadata
- `paiement_succes.php` : vérification du statut `paid`, création de la récupération via API
- Remplacement du formulaire de paiement fictif par un vrai bouton Stripe (carte de test : 4242 4242 4242 4242)

*Système de mise en avant (objets sponsorisés) :*
- Migration SQL : colonne `sponsorise TINYINT(1) DEFAULT 0` dans `objet`
- Route `PUT /objets/{id}/sponsoriser` avec toggle ON/OFF
- Back-office `back/objets.php` : bouton étoile pour sponsoriser/dé-sponsoriser
- `annonces_particulier.php` : objets sponsorisés triés en premier + badge orange "Sponsorisé"

**Travaux réalisés — 14 juin :**

*Correction connexion base de données Go :*
Le fallback `DB_HOST="localhost"` causait une résolution DNS vers une IP Google au lieu de `127.0.0.1`. Corrigé en forçant `"127.0.0.1"` comme valeur par défaut.

*Correction format de dates abonnement :*
PHP envoyait les dates au format `Y-m-d` (SQL) mais Go's `time.Time` n'accepte que le RFC3339. Les dates étaient silencieusement zeroed, causant une erreur 500. Corrigé en utilisant `date('Y-m-d\TH:i:s\Z')` côté PHP.

*Système de quota mensuel par abonnement :*
Ajout de la colonne `quota_mensuel` dans `type_abonnement` (freemium: 1 achat/mois, mensuel: 10, annuel: illimité). Enforcement côté API Go dans le handler `CreateRecuperationPending` avec réponse HTTP 429 si quota dépassé. Endpoint `GET /users/{id}/quota-restant` pour exposer le quota restant. La page `paiement_simulation.php` affiche le quota restant et bloque le bouton Stripe avec un message explicite si le quota est épuisé.

*Finances connectées à la base de données :*
Migration SQL sur la table `facture` : `id_transaction` devient nullable, ajout de `id_abonnement` (FK) et `libelle`. Désormais, chaque paiement Stripe crée automatiquement un enregistrement en base :
- Achat objet → `POST /transactions` (avec 5% de commission) + `POST /factures`
- Abonnement → `POST /factures` liée à l'abonnement
La page `factures.php` affiche les deux types avec icône distincte (couronne pour abonnement, colis pour achat).

*Back-office de gestion des traductions :*
Page `back/langues.php` permettant à l'administrateur de :
- Modifier toutes les traductions FR/EN directement depuis l'interface
- Visualiser les clés manquantes par langue (badge rouge)
- Ajouter une nouvelle langue (génère automatiquement le fichier et met à jour la liste)

---

## Bilan technique au 14 juin 2026

**API Go — Routes actives (port 8080) :**
Authentification, utilisateurs, objets, conteneurs, dépôts, transactions, factures, activités, réservations, forum/sujets/messages, articles, récupérations, projets upcycling, abonnements/types, score upcycling, notifications (stub), tutoriel-vu, sponsoriser, quota-restant.

**Base de données — Tables principales :**
utilisateur, objet, conteneur, depot, transaction, facture, activite, reservation, forum, sujet, message, article, recuperation_en_attente, projet_upcycling, etape_projet, abonnement, type_abonnement.

**Frontend PHP — Pages livrées :**
~35 pages réparties entre particulier, professionnel, public et back-office administrateur.

**Fonctionnalités notables :**
- Authentification JWT multi-rôles
- Paiements Stripe (objets + abonnements) avec génération automatique de factures
- Système d'abonnements avec quota mensuel enforced côté API
- Module IA (Random Forest sklearn, ~71% accuracy)
- Système multilingue FR/EN extensible
- Dockerisation complète
- Back-office complet (utilisateurs, objets, activités, conteneurs, traductions)
