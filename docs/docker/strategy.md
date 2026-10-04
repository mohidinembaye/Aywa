# Stratégie Docker et Environnements — Projet AYWA

Ce document décrit la stratégie de conteneurisation du projet **AYWA**, les trois cibles d'exécution (Local, CI, Production) et la trajectoire d'évolution modulaire de Docker Compose.

---

## 1. Les Trois Cibles d'Exécution

```mermaid
flowchart LR
    Dev["1. Local (Développement)<br/>Bind mounts, Debug, Live reload"]
    CI["2. CI GitLab (Validation)<br/>Conteneurs éphémères, Services MySQL/Redis"]
    Prod["3. Production<br/>Multi-stage build, Non-root, Opcache, Optimisé"]
    
    Dev -.-> CI -.-> Prod
```

### Cible 1 : Environnement Local (Développement)
- **Objectif** : Confort maximal pour les développeurs, cycle de feedback instantané.
- **Caractéristiques** :
  - Montage de volumes en bind mount (`.:/var/www/html`) pour refléter les modifications de code sans reconstruire l'image.
  - Mode `APP_DEBUG=true` et affichage détaillé des erreurs.
  - Services exposés sur les ports standards de la machine hôte :
    - Nginx : port `80` (ou `8080`)
    - MySQL : port `3306` (volume nommé persistant `dbdata`)
    - Redis : port `6379`
    - Reverb : port `8080`
    - MinIO : ports `9000` (API) et `9001` (Console Web)
  - Commande unique de démarrage : `docker compose up -d`.

### Cible 2 : Environnement CI (GitLab CI/CD)
- **Objectif** : Répétabilité absolue, isolation stricte et exécution rapide des tests automatisés.
- **Caractéristiques** :
  - Conteneurs légers et éphémères basés sur des images Alpine (`php:8.3-cli-alpine`).
  - Utilisation des GitLab CI Services pour MySQL et Redis.
  - Base de données initialisée à blanc à chaque pipeline via `php artisan migrate:fresh --seed`.
  - Exécution en mode `APP_ENV=testing` avec `DB_CONNECTION=mysql` ou SQLite en mémoire pour les tests unitaires purs.
  - Artefact de build testé et réutilisé sans reconstruction intermédiaire.

### Incrément I6 : concurrence multi-agents et file FIFO
- **Objectif** : reproduire le comportement métier attendu en environnement Docker avec deux réplicas applicatifs.
- **Comportement** : l'application est démarrée en deux instances identiques, avec MySQL et Redis partagés via le même réseau interne.
- **Commande de validation** : `docker compose -f docker/compose/i06.yaml up --scale app=2 -d`
- **Vérification** : lancer les tests de file FIFO et de concurrence contre le service MySQL partagé, afin de valider qu'aucun agent ne reçoit deux fois le même ticket.
- **Isolation MySQL** : la base de données est unique et partagée ; le verrou `SELECT ... FOR UPDATE` est la garantie de cohérence. Le niveau d’isolation n'est pas un mécanisme de sécurité, il est un mécanisme de cohérence transactionnelle : les écritures concurrentes doivent être sérialisées au niveau de la ligne concernée.

### Cible 3 : Environnement de Production
- **Objectif** : Sécurité maximale, haute performance et consommation minimale de ressources.
- **Caractéristiques** :
  - Construction multi-stage (`Dockerfile` avec étape `builder` puis étape finale minimale).
  - Code applicatif copié directement dans l'image (aucun bind mount).
  - Exécution sous un utilisateur système non-root dédié (`www-data` ou `aywa` avec UID fixe).
  - Optimisations activées : PHP Opcache, `composer install --no-dev --optimize-autoloader`, `php artisan config:cache`, `php artisan route:cache`, `php artisan view:cache`.
  - Secrets injectés exclusivement au runtime via des variables d'environnement masquées ou des secrets d'orchestration (jamais gravés dans l'image).
  - Images taguées avec le commit SHA et le tag de release Git (ex: `aywa:v1.0.0`).

---

## 2. Évolution Modulaire de Docker Compose (Incrément par Incrément)

Pour préserver l'indépendance des développeurs et éviter tout conflit sur le fichier Compose racine, chaque incrément fournit son fragment de configuration dans `docker/compose/iNN.yaml` :

| Version | Incrément | Services ajoutés ou activés |
|---|---|---|
| **v0.0** | I0 | Aucun conteneur requis (définition de la stratégie). |
| **v0.1** | I1 | Application PHP/Laravel et MySQL avec volume `dbdata` et healthcheck. |
| **v0.2** | I2 | Reverse proxy Nginx et PHP-FPM avec réseau interne isolé `aywa-net`. |
| **v0.3** | I3 | Configuration Redis préparée, persistance durable et seeders de test. |
| **v0.4 - v0.7** | I4 à I7 | Redis actif pour les sessions, le cache, les verrous pessimistes et les événements. Deux réplicas de l'application pour valider la concurrence multi-agents. |
| **v0.8 - v0.9** | I8 & I9 | Worker de files Redis (`queue:work`) et conteneur Scheduler pour l'ouverture journalière automatique des files à 00h00. |
| **v0.10** | I10 | Serveur WebSocket Laravel Reverb et stockage d'objets S3 MinIO. |
| **v0.11 - v1.0** | I11 & I12 | Profil de qualité, volume dédié aux journaux d'audit, Compose de référence et Compose de test. |
| **v1.1** | I13 | Aucun nouveau conteneur (extension fonctionnelle des services existants). |

---

## 3. Règles Permanentes de Conteneurisation

1. **Aucun secret dans les images** : Les fichiers `.env`, clés privées ou jetons d'accès ne sont jamais copiés dans les calques Docker (`.dockerignore` strict).
2. **Persistance des données** : Les bases de données et fichiers téléchargés résident exclusivement dans des volumes nommés déclarés (`dbdata`, `miniodata`).
3. **Healthchecks indispensables** : Chaque conteneur critique implémente un test de santé réel (ex: `mysqladmin ping`, `curl -f http://localhost/health`).
4. **Parité développement / production** : Les versions logicielles (PHP 8.3, MySQL 8.x, Redis 7.x) sont rigoureusement identiques entre local, CI et production.
