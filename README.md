# AYWA — Gestion Universelle des Files d'Attente

> **« Prenez un ticket. Quittez la file. Revenez à temps. »**
> **Release officielle : v1.0.0**

AYWA est une plateforme universelle et modulaire de gestion de files d'attente développée avec **Laravel 13**, **PHP 8.3**, **MySQL 8.4 LTS**, **Redis 7**, **WebSockets (Laravel Reverb)**, **MinIO S3**, **Docker Compose** et **GitLab CI/CD**.
Elle permet aux usagers de prendre un ticket (en ligne ou sur place), de suivre leur position et leur temps d'attente estimé en direct via un lien et un QR code, et de revenir au guichet uniquement lorsque leur tour approche.

---

## 1. Prérequis Techniques

- **Docker** : version 24.0+ (testé avec Docker 29.8+)
- **Docker Compose** : version v2.20+ (testé avec v5.5+)
- **Git** : version 2.30+
- **PHP** (si exécution hors conteneur) : version 8.3 avec extensions `pdo_mysql`, `bcmath`, `pcntl`, `opcache`, `curl`, `zip`
- **Composer** (si exécution hors conteneur) : version 2.x

---

## 2. Démarrage Rapide en Production (Une seule commande)

```bash
# Lancement complet de la stack de production (Web, App, MySQL, Redis, Reverb, Worker, Scheduler)
docker compose -f compose.prod.yaml up -d --build
```

Pour initialiser les tables et le jeu de données démo :
```bash
docker compose -f compose.prod.yaml exec app php artisan migrate --force --seed
```

Une fois démarrée :
- **Portail Web Usager** : [http://localhost](http://localhost)
- **Sonde de santé applicative** : [http://localhost/health](http://localhost/health)
- **API REST v1** : [http://localhost/api/v1/health](http://localhost/api/v1/health)

---

## 3. Comptes et Identifiants par Défaut (Seeders)

| Rôle | Adresse E-mail | Mot de passe | Espace d'accès |
| :--- | :--- | :--- | :--- |
| **Administrateur** | `admin@aywa.test` | `password` | `/admin` |
| **Agent Guichet** | `agent@aywa.test` | `password` | `/agent/dashboard` |
| **Hôte d'Accueil** | `host@aywa.test` | `password` | `/host/tickets/create` |

---

## 4. Suites de Tests et Validation (Incrément I12)

L'intégralité des 20 scénarios d'acceptation (S01 à S20) et le scénario de référence doré de bout en bout (11 étapes) sont exécutables via :

```bash
# Exécution de toute la suite (Unit, Feature, Acceptance)
php artisan test

# Exécution ciblée de la suite d'acceptation I12
php artisan test tests/Acceptance/

# Exécution du scénario de référence doré
php artisan test --filter=ReferenceScenarioTest

# Exécution de la stack de test conteneurisée
docker compose -f compose.test.yaml up --build --abort-on-container-exit
```

---

## 5. Commandes d'Administration et Maintenance Docker

| Environnement | Commande | Description |
| :--- | :--- | :--- |
| **Développement** | `docker compose up -d` | Démarre la stack de dev avec Reverb et MinIO |
| **Test Isolé** | `docker compose -f compose.test.yaml up` | Exécute la suite complète de tests dans un runner isolé |
| **Production** | `docker compose -f compose.prod.yaml up -d` | Démarre l'architecture de production durcie non-root |
| **Arrêt** | `docker compose down` | Arrête les conteneurs en conservant les volumes de persistance |
| **Pint (Style)** | `vendor/bin/pint --test` | Vérifie la conformité PSR-12 |
| **PHPStan** | `vendor/bin/phpstan analyse` | Analyse statique de code niveau 5 |

---

## 6. Architecture & Documentation Détaillée

Consultez les guides de référence dans le dossier `docs/` :
- [Architecture Technique & Diagrammes](docs/ARCHITECTURE.md) : Décisions d'architecture, machine à états et flux.
- [Guide de Déploiement en Production](docs/DEPLOYMENT.md) : Prérequis, procédures d'exploitation, sauvegardes et mise à jour.
- [Politique de Sécurité & Défense](docs/SECURITY.md) : En-têtes HTTP, isolation multi-tenant, utilisateur non-root et rate limiting.
- [DevLog Incrément I12](docs/devlogs/I12.md) : Synthèse d'homologation, réponses aux questions Q12.1-Q12.3 et rétrospective.
- [Journal des Modifications](CHANGELOG.md) : Historique complet des versions v0.0.0 à v1.0.0.

---

## 7. Licence

Ce projet est sous licence [MIT](LICENSE).
# Aywa
