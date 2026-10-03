# AYWA — Gestion Universelle des Files d'Attente

> **« Prenez un ticket. Quittez la file. Revenez à temps. »**

AYWA est une application universelle de gestion de files d'attente développée avec **Laravel 13**, **PHP 8.3**, **MySQL**, **Redis**, **Docker Compose** et **GitLab CI/CD**.
Elle permet aux usagers de prendre un ticket (en ligne ou sur place), de suivre leur position et leur temps d'attente en direct via un lien et un QR code, et de revenir uniquement lorsque leur tour approche.

---

## Prérequis Techniques

- **Docker** : version 24.0+ (testé avec Docker 29.8+)
- **Docker Compose** : version v2.20+ (testé avec v5.5+)
- **Git** : version 2.30+
- **PHP** (si exécution hors conteneur) : version 8.3 avec extensions `pdo_mysql`, `bcmath`, `pcntl`, `opcache`, `curl`, `zip`
- **Composer** (si exécution hors conteneur) : version 2.x

---

## Installation en 5 Commandes

Exécutez simplement les 5 commandes suivantes dans votre terminal pour initialiser l'environnement complet :

```bash
# 1. Cloner le dépôt et se positionner dans le répertoire
git clone git@gitlab.com:aywa-aywa/aywa-aywa.git && cd aywa-aywa

# 2. Créer le fichier d'environnement local
cp .env.example .env

# 3. Démarrer les conteneurs Docker en arrière-plan
docker compose up -d

# 4. Installer les dépendances Composer dans le conteneur
docker compose exec app composer install

# 5. Générer la clé de sécurité applicative
docker compose exec app php artisan key:generate
```

Une fois ces commandes terminées :
- **Application Web & API** : [http://localhost:8000](http://localhost:8000)
- **Route de test de santé** : [http://localhost:8000/health](http://localhost:8000/health) (répond `{"status":"ok","message":"AYWA est opérationnel"}`)

---

## Commandes d'Administration et Maintenance Docker

| Action | Commande | Description |
|---|---|---|
| **Démarrer** | `docker compose up -d` | Lance l'application et la base MySQL en arrière-plan |
| **Arrêter** | `docker compose down` | Arrête et supprime les conteneurs en conservant les données (`dbdata`) |
| **Consulter les logs** | `docker compose logs -f` | Affiche les flux de logs en temps réel (ou `logs -f app`, `logs -f db`) |
| **État des services** | `docker compose ps` | Affiche le statut et les résultats des healthchecks (`healthy`) |
| **Accéder au shell** | `docker compose exec app sh` | Ouvre un terminal interactif dans le conteneur applicatif |
| **Exécuter les tests** | `docker compose exec app php artisan test` | Lance la suite complète de tests automatisés |
| **Réinitialiser la base** | `docker compose exec app php artisan migrate:fresh --seed` | Réinitialise les tables et injecte les données de test |

---

## Architecture de l'Environnement Docker (Incrément I1)

```
┌────────────────────────────────────────────────────────┐
│ Machine Hôte (localhost:8000)                          │
└───────────────┬────────────────────────────────────────┘
                │ Port 8000:8000
                ▼
┌────────────────────────────────────────────────────────┐
│ Réseau Docker Privé : aywa_net                         │
│                                                        │
│   ┌─────────────────────┐      ┌──────────────────┐   │
│   │ Conteneur : app     │      │ Conteneur : db   │   │
│   │ PHP 8.3 CLI Alpine  │─────▶│ MySQL 8.4 LTS    │   │
│   │ Laravel 13 Framework│ 3306 │ Port 3306:3306   │   │
│   │ Healthcheck /health │      │ Health: ping     │   │
│   └─────────────────────┘      └─────────┬────────┘   │
│                                          │             │
│                              Volume nommé│dbdata       │
│                                          ▼             │
│                                ┌──────────────────┐   │
│                                │ Persistance SQL  │   │
│                                └──────────────────┘   │
└────────────────────────────────────────────────────────┘
```

---

## Stratégie de Branches et Workflow GitLab

Le projet suit un flux strict basé sur **GitLab Flow** :
- `main` : Versions de release stables uniquement, chacune balisée par un tag annoté `vX.Y.Z`.
- `develop` : Branche d'intégration où le travail est centralisé via Merge Requests relues par Fatoumata Binetou DIA (`@binetou`).
- `feat/iNN-sujet`, `fix/iNN-sujet`, `chore/iNN-sujet` : Branches de travail par incrément.

Pour plus d'informations, consultez le guide [CONTRIBUTING.md](CONTRIBUTING.md).

---

## Licence

Ce projet est sous licence [MIT](LICENSE).
