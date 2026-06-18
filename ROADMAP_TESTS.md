# Roadmap de tests — UpcycleConnect

**URL de base :** `http://localhost:8888/PA_UpcycleConnect/page_login_front/`
**API Go :** `http://localhost:8080` (doit être lancée avant les tests)

**Comptes de test :**
| Rôle | Email | Mot de passe |
|---|---|---|
| Admin | admin@upcycleconnect.fr | Admin1234! |
| Professionnel | pro@test.com | test |
| Salarié | salarie@test.com | test |
| Particulier | particulier@test.com | test |

---

## MODULE 0 — Authentification

**Compte :** aucun (pages publiques)

1. Aller sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/index.php`
2. Vérifier que les 3 onglets PARTICULIER / PROFESSIONNEL / SALARIÉ sont présents et cliquables
3. Tenter de se connecter avec des credentials incorrects → vérifier le message d'erreur rouge
4. Se connecter avec `particulier@test.com / test` → vérifier redirection vers `http://localhost:8888/PA_UpcycleConnect/page_login_front/accueil_particulier.php`
5. Se déconnecter via le menu → vérifier retour sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/index.php`
6. Se connecter avec `pro@test.com / test` → vérifier redirection vers `http://localhost:8888/PA_UpcycleConnect/page_login_front/accueil_professionnel.php`
7. Se déconnecter
8. Se connecter avec `salarie@test.com / test` → vérifier redirection vers le dashboard salarié
9. Se déconnecter
10. Se connecter avec `admin@upcycleconnect.fr / Admin1234!` → vérifier redirection vers `http://localhost:8888/PA_UpcycleConnect/page_login_front/back/backoffice.php`
11. Aller sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/mot_de_passe_oublie.php` → remplir l'email → vérifier message de succès (fonctionnement simulé)
12. Sans être connecté, tenter d'accéder à `http://localhost:8888/PA_UpcycleConnect/page_login_front/accueil_particulier.php` → vérifier redirection vers `index.php`

---

## MODULE 1 — Particulier — Accueil & Navigation

**Compte :** `particulier@test.com / test`

1. Se connecter sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/index.php`
2. Vérifier que le header affiche le nom de l'utilisateur connecté
3. Vérifier que tous les liens du menu fonctionnent :
   - `http://localhost:8888/PA_UpcycleConnect/page_login_front/accueil_particulier.php`
   - `http://localhost:8888/PA_UpcycleConnect/page_login_front/annonces_particulier.php`
   - `http://localhost:8888/PA_UpcycleConnect/page_login_front/evenements_particulier.php`
   - `http://localhost:8888/PA_UpcycleConnect/page_login_front/formations_particulier.php`
   - `http://localhost:8888/PA_UpcycleConnect/page_login_front/conseils_particulier.php`
   - `http://localhost:8888/PA_UpcycleConnect/page_login_front/forum_particulier.php`
   - `http://localhost:8888/PA_UpcycleConnect/page_login_front/planning_particulier.php`
   - `http://localhost:8888/PA_UpcycleConnect/page_login_front/profil_particulier.php`
4. Vérifier le footer — tous les liens sont cliquables (Contact, Qui sommes-nous, etc.)
5. Vérifier le switcher de langue : cliquer 🇬🇧 EN → vérifier que les libellés du menu passent en anglais
6. Repasser en 🇫🇷 FR → vérifier le retour au français
7. Aller sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/tutoriel.php`
   - Vérifier que l'overlay de tutoriel s'affiche (4 étapes)
   - Cliquer "Suivant" à travers les 4 étapes → cliquer "Terminer"
   - Recharger la page → vérifier que l'overlay **ne s'affiche plus** (tutoriel_vu persisté en BDD)
   - Vérifier la présence du bouton "↻ Revoir le tutoriel"

---

## MODULE 2 — Particulier — Annonces & Objets

**Compte :** `particulier@test.com / test`

1. Aller sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/annonces_particulier.php`
   - Vérifier que la liste des annonces s'affiche (ou message vide si aucune)
   - Vérifier que les annonces sponsorisées apparaissent en premier avec un badge orange "Sponsorisé"
2. Aller sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/upcycling_score.php`
   - Sélectionner catégorie "Électronique" + état "Bon" → cliquer "Calculer" → vérifier score > 0
   - Tester d'autres combinaisons (Mobilier/Moyen, Vêtements/Mauvais, etc.)
   - Tester sans sélection → vérifier le message d'erreur
3. Aller sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/projets_particulier.php`
   - Vérifier l'affichage (liste ou message vide)
4. Aller sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/profil_particulier.php`
   - Vérifier que les infos de l'utilisateur s'affichent correctement

---

## MODULE 3 — Particulier — Forum

**Compte :** `particulier@test.com / test`

1. Aller sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/forum_particulier.php`
   - Vérifier que la liste des forums s'affiche
2. Cliquer sur un forum → vérifier l'affichage des sujets sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/sujet_particulier.php?id=[id_forum]`
   - Si aucun sujet : vérifier le message "Aucun sujet pour le moment"
3. Créer un nouveau sujet : remplir le titre → cliquer "Créer le sujet" → vérifier message de succès vert
4. Cliquer sur le sujet créé → vérifier la page de discussion
5. Écrire un message → cliquer "Envoyer" → vérifier que le message apparaît avec "moi"
6. Supprimer le message → vérifier qu'il disparaît
7. Tenter de créer un sujet avec titre vide → vérifier le message d'erreur
8. Cliquer "← Tous les forums" → vérifier le retour sur `forum_particulier.php`

---

## MODULE 4 — Particulier — Planning & Notifications

**Compte :** `particulier@test.com / test`

1. Aller sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/planning_particulier.php`
   - Vérifier que le calendrier mensuel s'affiche
   - Naviguer entre les mois (flèches précédent / suivant) → vérifier que le mois change
   - Cliquer "Aujourd'hui" → vérifier le retour au mois courant
   - Si des réservations existent : vérifier les pastilles de couleur (bleu formation, vert atelier, orange événement)
   - Si aucune réservation : vérifier le message vide
2. Aller sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/notifications.php`
   - Vérifier que la page charge sans erreur PHP
   - Vérifier le message "Aucune notification" (normal — API retourne `[]`)

---

## MODULE 5 — Particulier — Pages statiques

**Compte :** `particulier@test.com / test`

1. Aller sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/contact.php`
   - Remplir tous les champs (nom, email, sujet, message) → soumettre
   - Vérifier que le formulaire disparaît et le message de succès s'affiche
   - Recharger la page → tenter de soumettre avec des champs vides → vérifier le message d'erreur
2. Aller sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/qui_sommes_nous.php` → vérifier affichage sans erreur
3. Aller sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/messagerie.php` → vérifier UI shell ("en cours de développement")
4. Aller sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/evenements_particulier.php` → vérifier affichage
5. Aller sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/formations_particulier.php` → vérifier affichage
6. Aller sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/conseils_particulier.php` → vérifier affichage

---

## MODULE 6 — Professionnel — Dashboard & Profil

**Compte :** `pro@test.com / test`

1. Se connecter sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/index.php`
2. Vérifier `http://localhost:8888/PA_UpcycleConnect/page_login_front/accueil_professionnel.php` :
   - Badge abonnement actif (ou "Aucun abonnement")
   - Liste des récupérations en attente (ou message vide)
3. Aller sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/profil_professionnel.php` :
   - Vérifier les infos (nom, email, rôle)
   - Vérifier la section "Mon abonnement" (abo actif ou "Aucun abonnement actif")
4. Aller sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/annonces_professionnel.php` → vérifier la liste des objets disponibles
5. Aller sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/projets_professionnel.php` :
   - Créer un projet (titre, description, catégorie) → vérifier qu'il apparaît
   - Ajouter une étape → vérifier qu'elle apparaît
   - Cocher l'étape comme terminée → vérifier le changement visuel
6. Aller sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/evenements_professionnel.php` → vérifier affichage
7. Aller sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/formations_professionnel.php` → vérifier affichage
8. Aller sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/conseils_professionnel.php` → vérifier affichage

---

## MODULE 7 — Professionnel — Forum Pro

**Compte :** `pro@test.com / test`

1. Aller sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/forum_professionnel.php`
   - Vérifier que la liste des forums s'affiche
2. Cliquer sur un forum → vérifier l'affichage des sujets sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/sujet_professionnel.php?id=[id_forum]`
3. Créer un sujet → vérifier le message de succès
4. Ouvrir le sujet → écrire un message → vérifier l'affichage avec "moi"
5. Supprimer le message → vérifier la suppression
6. Cliquer "← Tous les forums" → vérifier le retour
7. Accéder à `http://localhost:8888/PA_UpcycleConnect/page_login_front/sujet_professionnel.php` sans `id` → vérifier la redirection propre (pas d'erreur PHP)

---

## MODULE 8 — Professionnel — Abonnement & Quota

**Compte :** `pro@test.com / test`

1. Aller sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/abonnement.php`
   - Vérifier que les 3 formules s'affichent (freemium, mensuel, annuel) avec prix et description
   - Si un abonnement est actif : vérifier le badge vert "Actif" + bandeau "Abonnement actif" avec date de fin
   - La formule active doit avoir le bouton désactivé "Formule actuelle"
2. **Test Stripe abonnement (mode test) :**
   - Cliquer "Payer via Stripe" sur la formule **mensuel** (24.99 €)
   - Sur la page Stripe : carte `4242 4242 4242 4242`, date `12/30`, CVC `123`, email quelconque
   - Vérifier la redirection vers `http://localhost:8888/PA_UpcycleConnect/page_login_front/abonnement.php?succes=abo`
   - Vérifier le message vert "Abonnement activé avec succès !"
   - Vérifier que la formule mensuelle affiche maintenant le badge "Actif"
3. **Test quota (nécessite un compte sans abo actif ou freemium) :**
   - Accéder à `http://localhost:8888/PA_UpcycleConnect/page_login_front/paiement_simulation.php?id_depot=[id]&code=[code]&titre=Test&prix=10`
   - Vérifier le bandeau "Achats ce mois-ci : X / Y — Z restant(s)"
   - Si quota = 0 : vérifier que le bloc rouge "Quota mensuel atteint" remplace le bouton Stripe
   - Vérifier le lien "Voir les formules" → redirige vers `abonnement.php`

---

## MODULE 9 — Professionnel — Factures

**Compte :** `pro@test.com / test` (après avoir effectué un abonnement dans le module 8)

1. Aller sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/factures.php`
2. Vérifier le résumé : "Total factures" = nombre correct, "Montant payé" = somme correcte
3. Pour chaque carte facture vérifier :
   - Numéro court (8 premiers caractères de l'UUID) affiché avec `#`
   - Icône couronne 👑 pour les abonnements, colis 📦 pour les achats d'objets
   - Libellé ("Abonnement — mensuel" ou "Achat — [titre]")
   - Date au format `jj/mm/aaaa`
   - Montant en euros
   - Badge vert "Payée"
   - Bouton PDF (peut être non fonctionnel)
4. Si aucune facture : vérifier le message vide "Aucune facture pour le moment."
5. Tester les filtres Toutes / Payées en haut de page

---

## MODULE 10 — Back-office — Gestion générale

**Compte :** `admin@upcycleconnect.fr / Admin1234!`

1. Aller sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/back/backoffice.php`
   - Vérifier le tableau de bord (stats globales)
2. **Utilisateurs** → `http://localhost:8888/PA_UpcycleConnect/page_login_front/back/users.php`
   - Vérifier la liste de tous les utilisateurs
   - Modifier le statut d'un utilisateur (activer/désactiver) → vérifier la mise à jour
3. **Objets** → `http://localhost:8888/PA_UpcycleConnect/page_login_front/back/objets.php`
   - Vérifier les filtres (Tous / En attente / Validé / Refusé)
   - Valider un objet en attente → vérifier le changement de statut
   - Refuser un objet → vérifier le changement
   - Tester le bouton étoile (sponsorisé) → vérifier le toggle
   - Aller sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/annonces_particulier.php` → vérifier que l'objet sponsorisé apparaît en premier avec le badge orange
4. **Activités** → `http://localhost:8888/PA_UpcycleConnect/page_login_front/back/activites.php`
   - Créer une activité (titre, date, lieu, capacité, prix, type formation/atelier/événement) → vérifier qu'elle apparaît
5. **Transactions** → `http://localhost:8888/PA_UpcycleConnect/page_login_front/back/transactions.php`
   - Vérifier la liste (peuplée après des achats Stripe)
6. **Conteneurs** → `http://localhost:8888/PA_UpcycleConnect/page_login_front/back/conteneurs.php`
   - Vérifier la liste des conteneurs avec leur statut (libre / occupé)
7. **Professionnels** → `http://localhost:8888/PA_UpcycleConnect/page_login_front/back/professionnels.php`
   - Vérifier la liste des pros avec leur abonnement actuel et statut (actif / expiré / aucun)
8. **Abonnements** → `http://localhost:8888/PA_UpcycleConnect/page_login_front/back/abonnements.php`
   - Vérifier la liste des abonnements et formules disponibles

---

## MODULE 11 — Back-office — Gestion des traductions

**Compte :** `admin@upcycleconnect.fr / Admin1234!`

1. Aller sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/back/langues.php`
   - Vérifier les onglets FR et EN
   - Vérifier que les clés sont groupées par section (Navigation, Footer, Login, Score upcycling, etc.)
2. **Éditer une traduction FR :**
   - Sur l'onglet FR, modifier la valeur de `nav_accueil` → cliquer "Sauvegarder FR"
   - Vérifier le message vert "Traductions sauvegardées"
   - Aller sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/accueil_particulier.php` → vérifier le changement dans le menu
   - Revenir sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/back/langues.php` → remettre "Accueil" → sauvegarder
3. **Éditer une traduction EN :**
   - Cliquer l'onglet EN → modifier une clé → sauvegarder
   - Aller sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/accueil_particulier.php` → passer en EN via le switcher → vérifier le changement
   - Revenir sur les traductions → remettre la valeur d'origine
4. **Ajouter une nouvelle langue :**
   - Cliquer "+ Ajouter une langue" → saisir `es` → cliquer "Créer"
   - Vérifier la redirection vers `http://localhost:8888/PA_UpcycleConnect/page_login_front/back/langues.php?langue=es`
   - Vérifier que l'onglet ES apparaît avec un badge rouge (toutes les clés manquantes)
   - Remplir quelques clés → sauvegarder → vérifier que le badge se réduit

---

## MODULE 12 — Multilingue FR/EN

**Compte :** `particulier@test.com / test` puis `pro@test.com / test`

1. Sur `http://localhost:8888/PA_UpcycleConnect/page_login_front/accueil_particulier.php` : cliquer 🇬🇧 EN
2. Vérifier les pages suivantes en anglais :
   - `http://localhost:8888/PA_UpcycleConnect/page_login_front/planning_particulier.php` → noms des mois et jours en anglais
   - `http://localhost:8888/PA_UpcycleConnect/page_login_front/notifications.php` → libellés EN
   - `http://localhost:8888/PA_UpcycleConnect/page_login_front/contact.php` → labels formulaire EN
   - `http://localhost:8888/PA_UpcycleConnect/page_login_front/tutoriel.php` → textes des étapes EN
3. Repasser 🇫🇷 FR → vérifier retour au français
4. Se déconnecter → vérifier que `http://localhost:8888/PA_UpcycleConnect/page_login_front/index.php` affiche le switcher et fonctionne en EN
5. Avec `pro@test.com` : vérifier le switcher sur :
   - `http://localhost:8888/PA_UpcycleConnect/page_login_front/forum_professionnel.php`
   - `http://localhost:8888/PA_UpcycleConnect/page_login_front/factures.php`
   - `http://localhost:8888/PA_UpcycleConnect/page_login_front/abonnement.php`

---

## MODULE 13 — Robustesse & Cas limites

**Comptes :** tous

1. Avec `particulier@test.com`, tenter d'accéder à `http://localhost:8888/PA_UpcycleConnect/page_login_front/accueil_professionnel.php` → vérifier comportement (redirection ou accès refusé)
2. Avec `pro@test.com`, tenter d'accéder à `http://localhost:8888/PA_UpcycleConnect/page_login_front/back/backoffice.php` → vérifier redirection vers `index.php`
3. Accéder à `http://localhost:8888/PA_UpcycleConnect/page_login_front/page_inexistante.php` → vérifier la page `404.php`
4. Accéder à `http://localhost:8888/PA_UpcycleConnect/page_login_front/paiement_succes.php` sans `session_id` → vérifier la redirection propre sans erreur PHP
5. Accéder à `http://localhost:8888/PA_UpcycleConnect/page_login_front/abonnement_succes.php` sans `session_id` → vérifier la redirection propre
6. Accéder à `http://localhost:8888/PA_UpcycleConnect/page_login_front/sujet_professionnel.php` sans paramètre `id` → vérifier la redirection sans erreur PHP
7. Soumettre le formulaire de forum avec un titre vide → vérifier le message d'erreur (pas d'erreur PHP, message utilisateur)

---

## Ordre recommandé

```
MODULE 0  → Authentification (prérequis pour tout le reste)
MODULE 1  → Navigation particulier
MODULE 5  → Pages statiques particulier
MODULE 2  → Annonces & Objets
MODULE 3  → Forum particulier
MODULE 4  → Planning & Notifications
MODULE 10 → Back-office gestion
MODULE 6  → Dashboard professionnel
MODULE 7  → Forum professionnel
MODULE 8  → Abonnement & Quota  ← nécessite API Go + Stripe
MODULE 9  → Factures            ← nécessite avoir fait MODULE 8
MODULE 11 → Traductions back-office
MODULE 12 → Multilingue
MODULE 13 → Cas limites
```

> **Note :** Les modules 8 et 9 nécessitent que l'API Go soit démarrée (`go run .` dans `/api/`) et que `stripe_config.php` contienne une clé Stripe valide en mode test.
