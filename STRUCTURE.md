# Structure du projet — UpcycleConnect

> Doc pour les membres de l'équipe qui n'ont pas touché au code.  
> Stack : **Go** (API REST) + **PHP** (frontend) + **MySQL** (BDD)  
> L'API tourne sur `http://localhost:8080`, le frontend sur MAMP (`http://localhost/PA_UpcycleConnect/page_login_front/`)

---

## Vue d'ensemble

```
PA_UpcycleConnect/
├── api/                        ← API REST en Go
│   ├── main.go                 ← point d'entrée, toutes les routes
│   ├── app/
│   │   └── handlers.go         ← toutes les fonctions de traitement des requêtes
│   ├── db/
│   │   ├── db.go               ← connexion MySQL
│   │   └── db_requests.go      ← toutes les requêtes SQL
│   ├── models/
│   │   └── models.go           ← structs Go (User, Objet, Depot, etc.)
│   └── utils/
│       ├── jwt.go              ← génération du token JWT
│       └── middleware.go       ← vérification JWT sur les routes protégées
│
├── page_login_front/           ← frontend PHP
│   ├── index.php               ← page de connexion
│   ├── inscription.php         ← page d'inscription
│   ├── accueil_particulier.php ← tableau de bord particulier
│   ├── accueil_professionnel.php
│   ├── annonces_particulier.php
│   ├── annonces_professionnel.php
│   ├── evenements_particulier.php
│   ├── evenements_professionnel.php
│   ├── formations_particulier.php
│   ├── conseils_particulier.php
│   ├── conseils_professionnel.php
│   ├── profil_particulier.php
│   ├── profil_professionnel.php
│   ├── barcode.php             ← affiche le code-barre d'un dépôt
│   ├── paiement_simulation.php ← simulation paiement objet payant
│   ├── recuperation_confirmation.php
│   │
│   ├── traitements/            ← scripts PHP qui font une action puis redirigent
│   │   ├── session_info.php    ← vérifie la session (inclus en tête de chaque page)
│   │   ├── login.php
│   │   ├── inscription.php
│   │   ├── deconnexion.php
│   │   ├── objet.php           ← créer un objet
│   │   ├── suppr_objet.php
│   │   ├── depot.php           ← créer un dépôt en conteneur
│   │   ├── simuler_depot.php
│   │   ├── recuperation_create.php
│   │   ├── recuperation_confirmer.php
│   │   ├── reservation_create.php
│   │   ├── profil_update.php
│   │   └── mdp_update.php
│   │
│   ├── includes/               ← headers/footers communs
│   │   ├── particulier_header.php
│   │   ├── particulier_footer.php
│   │   ├── professionnel_header.php
│   │   └── professionnel_footer.php
│   │
│   ├── assets/
│   │   ├── css/styles.css      ← toute la CSS du frontend
│   │   ├── js/
│   │   │   ├── accueil.js
│   │   │   ├── annonces.js
│   │   │   ├── evenements.js
│   │   │   ├── formations.js
│   │   │   └── main.js
│   │   └── img/
│   │
│   └── back/                   ← back-office admin
│       ├── backoffice.php      ← tableau de bord admin
│       ├── users.php
│       ├── professionnels.php
│       ├── objets.php          ← validation/rejet des annonces
│       ├── activites.php
│       ├── articles.php
│       ├── transactions.php
│       ├── abonnements.php
│       ├── conteneurs.php
│       ├── configuration.php
│       ├── stats_ia.php        ← graphiques module ML
│       ├── variables.php       ← données partagées entre pages admin
│       ├── Http.php            ← classe HTTP pour appeler l'API (partagée avec back/)
│       ├── includes/
│       │   ├── header.php
│       │   ├── footer.php
│       │   └── sidebar.php     ← menu latéral admin
│       ├── assets/
│       │   └── css/styles.css  ← CSS du back-office (séparée du front)
│       └── traitements/        ← actions admin (CRUD via API)
│           ├── user_create.php / user_update.php / user_delete.php
│           ├── objet_validation.php / objet_delete.php
│           ├── activite_create.php / activite_update.php / activite_delete.php
│           ├── article_create.php / article_delete.php
│           ├── conteneur_create.php / conteneur_update.php / conteneur_delete.php
│           ├── depot_create.php / depot_delete.php / depot_recupere.php
│           ├── abo_create.php / abo_update.php / abo_delete.php
│           ├── type_abo_create.php / type_abo_update.php / type_abo_delete.php
│           ├── transaction_delete.php
│           ├── reservation_delete.php
│           ├── get_inscrits.php ← retourne JSON des inscrits à une activité
│           └── config_save.php  ← écrit back/config_params.php
│
├── BDD/                        ← scripts SQL
└── *.png                       ← graphiques générés par le module IA
```

---

## L'API Go

### `api/main.go` — les routes

C'est **le seul endroit où les routes sont définies**. Toutes les URLs de l'API sont listées ici.

Deux types de routes :
- **publiques** (sans token) : `POST /login`, `POST /users`
- **protégées** (token JWT obligatoire) : toutes les autres, wrappées avec `protected()`

```go
// exemple : route protégée
http.Handle("GET /objets", protected(app.GetAllObjets))

// exemple : route publique
http.HandleFunc("POST /login", app.Login)
```

Pour **ajouter une route**, tu déclares la fonction dans `handlers.go`, la requête SQL dans `db_requests.go`, et tu l'enregistres ici.

---

### `api/app/handlers.go` — les handlers

Chaque fonction correspond à une route. Le pattern est toujours le même :

```go
func GetAllObjets(w http.ResponseWriter, r *http.Request) {
    rows, err := db.GetAllObjets()   // appel BDD
    // ... vérification erreur
    json.NewEncoder(w).Encode(rows)  // réponse JSON
}
```

Les fonctions sont groupées par ressource :
- `Login` / `Logout`
- `GetAllUsers`, `GetUser`, `CreateUser`, `UpdateUser`, `DeleteUser`
- idem pour `Conteneur`, `Depot`, `Objet`, `Transaction`, `Facture`
- idem pour `Activite`, `Reservation`
- idem pour `Forum`, `Sujet`, `Message`
- idem pour `Article`
- idem pour `TypeAbonnement`, `Abonnement`
- `CreateRecuperationPending`, `GetRecuperationsByUser`, `DeleteRecuperationPending`

---

### `api/db/db_requests.go` — les requêtes SQL

Toutes les requêtes SQL sont ici, jamais dans les handlers. Les fonctions sont préfixées par l'action :

| Préfixe | Rôle |
|---|---|
| `GetAll...` | `SELECT *` |
| `Get...` | `SELECT` par ID |
| `Create...` | `INSERT` |
| `Update...` | `UPDATE` par ID |
| `Delete...` | `DELETE` par ID |

Les fonctions reçoivent des paramètres simples (strings, structs) et retournent `([]Model, error)` ou `(Model, error)`.

---

### `api/models/models.go` — les structs

Toutes les structures de données Go sont ici. Les tags `json:"..."` définissent les noms des champs dans le JSON retourné par l'API.

```go
type Objet struct {
    IDObjet          string  `json:"id_objet"`
    Titre            string  `json:"titre"`
    StatutValidation string  `json:"statut_validation"`
    // ...
}
```

Règle : **un champ = un tag snake_case** qui correspond exactement à la colonne MySQL.

---

### `api/utils/jwt.go` et `middleware.go`

- `jwt.go` → `GenerateToken(userID)` : crée un token JWT valable **6h**, signé avec `SecretKey`
- `middleware.go` → `CheckSession(handler)` : vérifie que le header `Authorization: Bearer <token>` est valide avant d'exécuter le handler

---

### `api/db/db.go` — connexion BDD

Crée la connexion MySQL au démarrage via `NewDB()`. La variable globale `db.Conn` est utilisée partout dans `db_requests.go`.

```
BDD : PA2026 | user: root | password: root | port: 3306
```

---

## Le frontend PHP

### Comment une page fonctionne

Toutes les pages PHP suivent le même schéma :

```
1. session_start()
2. require_once 'traitements/session_info.php'  ← vérifie session, redirige si pas connecté
3. appels API via Http::get(...)                ← récupère les données
4. traitement PHP (filtres, tri, maps...)
5. HTML avec <?= $variable ?>                   ← affichage
```

---

### `traitements/session_info.php` — garde de session

**Inclus en tête de chaque page.** Fait deux choses :
1. Vérifie que `$_SESSION['id_user']` et `$_SESSION['token']` existent → sinon redirect `index.php`
2. Appelle `GET /users/{id}` pour valider le token → si 401/403/404, détruit la session et redirige

Expose la variable `$user` (données de l'utilisateur connecté) pour toute la page.

---

### `back/Http.php` — classe utilitaire HTTP

**La seule façon d'appeler l'API depuis PHP.** Wrapper autour de cURL.

```php
// récupérer des données
$rep = Http::get('http://localhost:8080/objets', [], $_SESSION['token']);
$objets = $rep['data'] ?? [];

// créer une ressource
$rep = Http::post('http://localhost:8080/objets', ['titre' => '...', ...], [], $token);

// modifier
Http::put('http://localhost:8080/users/' . $id, $data, [], $token);

// supprimer
Http::delete('http://localhost:8080/users/' . $id, [], $token);
```

Retourne toujours `['status' => 200, 'data' => [...], 'error' => null]`.

> Le fichier existe en deux endroits : `page_login_front/back/Http.php` (back-office) et `page_login_front/traitements/../back/Http.php` (frontend via `require_once`).

---

### Les `traitements/` — scripts d'action

Ces fichiers **ne s'affichent jamais**, ils font une action et redirigent. Pattern systématique :

```php
// 1. vérifier méthode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ...'); exit; }

// 2. récupérer les paramètres
$titre = $_POST['titre'] ?? '';

// 3. appeler l'API
$rep = Http::post('http://localhost:8080/objets', ['titre' => $titre, ...], [], $token);

// 4. rediriger avec succès ou erreur
if ($rep['status'] === 201) {
    header('Location: ../annonces_particulier.php?succes=annonce');
} else {
    header('Location: ../annonces_particulier.php?erreur=api');
}
exit;
```

---

### Le back-office

Même fonctionnement que le frontend, mais les pages sont dans `back/`.

**`back/variables.php`** est inclus dans `backoffice.php` et expose des variables globales utilisées sur le tableau de bord :
- `$users`, `$nbUser`, `$pro_count`
- `$objets`, `$nbObjet`, `$objets_en_attente`
- `$conteneurs`, `$tous_depots`
- `$derniers_inscrits`

**`back/includes/sidebar.php`** → pour ajouter un lien dans le menu admin, c'est ici.

**`back/traitements/`** → mêmes scripts d'action que côté frontend, mais pour les opérations admin (valider une annonce, créer une activité, etc.).

---

## Les rôles utilisateurs

| Rôle | Accès |
|---|---|
| `particulier` | pages `*_particulier.php` — déposer/chercher des objets, events, formations |
| `pro` | pages `*_professionnel.php` — récupérer des objets en conteneur, abonnements |
| `admin` | back-office `back/` — gestion complète de la plateforme |

La redirection selon le rôle se fait dans `traitements/login.php` après authentification.

---

## Flux typiques

### Dépôt d'un objet (particulier)

```
annonces_particulier.php (formulaire)
  → POST traitements/objet.php
    → Http::post /objets
      → handler CreateObjet → INSERT objets
    → redirect annonces_particulier.php?succes=annonce
```

### Récupération d'un objet (pro)

```
accueil_professionnel.php (bouton "Récupérer")
  → POST traitements/recuperation_create.php
    → Http::post /recuperations-pending
      → INSERT recuperation_en_attente
    → redirect accueil_professionnel.php

pro scanne le code-barre sur barcode.php
  → POST traitements/recuperation_confirmer.php
    → Http::put /depots/{id}  (date_recuperation = maintenant)
    → Http::put /conteneurs/{id}  (etat = libre)
    → Http::delete /recuperations-pending/{id}
```

### Validation d'une annonce (admin)

```
back/objets.php → fetch POST back/traitements/objet_validation.php
  → Http::put /objets/{id}  (statut_validation = valide ou refuse)
  → retourne JSON {success: true}
  → JS affiche toast + reload
```

---

## Ajouter une fonctionnalité — checklist

**Côté API (nouvelle ressource) :**
1. Ajouter la struct dans `models/models.go`
2. Écrire les fonctions SQL dans `db/db_requests.go`
3. Écrire les handlers dans `app/handlers.go`
4. Déclarer les routes dans `main.go`

**Côté PHP (nouvelle page) :**
1. Créer la page PHP avec `session_start()` + `require_once 'traitements/session_info.php'`
2. Appeler l'API avec `Http::get(...)` / `Http::post(...)`
3. Si action POST → créer un fichier dans `traitements/`
4. Si page back-office → ajouter le lien dans `back/includes/sidebar.php`
