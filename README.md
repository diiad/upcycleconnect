# ♻️ UpcycleConnect

Community platform for waste reduction and material upcycling — annual team project (ESGI, 2nd year, 2025-2026). Built by a team of 3 (Diadieu, Alexis, Rayan).

## Overview

UpcycleConnect connects individuals, artisans, and businesses to give obsolete objects a second life through upcycling: item listings, drop-off points with barcode tracking, an environmental impact score, and a community space (forums, workshops, project documentation).

## Stack

| Layer | Tech |
|---|---|
| Backend API | Go (`net/http`), port 8080 |
| Backoffice | Separate Go server, port 8081 |
| Frontend | PHP (sessions + cURL) |
| Database | MySQL, UUIDs |
| Auth | JWT + Bcrypt |
| Payments | Stripe Checkout |
| ML modules | Python — scikit-learn (Random Forest) & PyTorch |
| Infra | Docker (API, frontend, MySQL via `docker-compose.yml`) |
| i18n | FR/EN |

## Features

- Item listings & smart inventory, drop-off management via barcodes
- **Upcycling Score**: environmental impact calculation
- Community space: forums, workshops, project tracking with steps
- Subscriptions with configurable monthly quotas & commission rates
- Admin backoffice: listing moderation, ML-based statistics dashboard
- Full French/English localization

## Project scope

The brief was split into 3 lots, each member contributing across all of them:

1. **Applicative solutions** — API, frontend, core features
2. **Network & security infrastructure** — production deployment (Eve-NG / GNS3)
3. **Elective modules** — features tied to each member's specialization

## Run it

```bash
docker compose up -d --build
```

---

## Version française

Plateforme communautaire de réduction des déchets et de valorisation par l'upcycling — projet annuel ESGI 2A (2025-2026), réalisé en équipe de 3 (Diadieu, Alexis, Rayan).

### Présentation

UpcycleConnect fédère particuliers, artisans et entreprises pour donner une seconde vie à des objets obsolètes : système d'annonces, dépôts en box via codes-barres, calcul d'un score d'impact environnemental (Upcycling Score), et espace communautaire (forums, ateliers, documentation de projets).

### Missions du projet

1. **Lot 1 — Solutions applicatives** : API, frontend, fonctionnalités
2. **Lot 2 — Infrastructure réseau et sécurité** : déploiement en production (Eve-NG / GNS3)
3. **Lot 3 — Modules complémentaires** : liés aux électifs de chaque membre

### Lancer le projet

```bash
docker compose up -d --build
```
