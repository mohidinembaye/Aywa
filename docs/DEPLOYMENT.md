# Guide de Déploiement en Production — AYWA

Ce guide détaille la procédure complète de déploiement et d'exploitation de la plateforme **AYWA** en environnement de production haute disponibilité.

---

## 1. Prérequis Système

| Composant | Version Minimale | Rôle |
| :--- | :--- | :--- |
| **Linux OS** | Ubuntu 22.04 LTS / Debian 12 | Système d'exploitation hôte |
| **Docker Engine** | 24.0+ (ou Docker 29+) | Conteneurisation |
| **Docker Compose** | 2.20+ (Plugin v2) | Orchestration multi-conteneurs |
| **Mémoire RAM** | 4 Go minimum (8 Go recommandés) | Exécution conjointe MySQL, Redis, Reverb, Workers |
| **Stockage Disque**| 40 Go SSD | Données relationnelles et volumes Redis |

---

## 2. Architecture de la Stack de Production

La stack de production (`compose.prod.yaml`) orchestre 7 services conteneurisés interconnectés sur un réseau privé isolé `aywa-prod-net` :

1. **`web`** : Serveur Web frontal Nginx 1.27 Alpine (reverse proxy, gestion SSL, compression gzip).
2. **`app`** : Application Laravel 13 sur PHP 8.3 FPM exécutée sous l'utilisateur non-root `aywa` (UID 1000).
3. **`db`** : Base de données relationnelle MySQL 8.4 LTS avec volume persistant `mysql_prod_data`.
4. **`redis`** : Cache applicatif, stockage de sessions et files d'attente (AOF activé).
5. **`reverb`** : Serveur WebSocket autonome Laravel Reverb pour les mises à jour temps réel.
6. **`audit-worker`** : Daemon de traitement asynchrone pour les traces d'audit et notifications.
7. **`scheduler`** : Daemon d'exécution du planificateur de tâches (`schedule:run` chaque minute).

---

## 3. Procédure de Déploiement Initial

### Étape 1 : Récupération du code source
```bash
git clone git@gitlab.com:aywa-aywa/aywa-aywa.git /opt/aywa
cd /opt/aywa
git checkout main  # Ou branche de release
```

### Étape 2 : Configuration des variables d'environnement
Créez le fichier de configuration de production `.env.docker` à partir du modèle :
```bash
cp .env.docker.example .env.docker
chmod 600 .env.docker
```

Veillez à renseigner des mots de passe robustes :
```ini
APP_NAME=AYWA
APP_ENV=production
APP_DEBUG=false
APP_URL=https://aywa.votre-domaine.com

DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=aywa_prod
DB_USERNAME=aywa
DB_PASSWORD=<MOT_DE_PASSE_SECURISE_MYSQL>
DB_ROOT_PASSWORD=<MOT_DE_PASSE_SECURISE_ROOT>

REDIS_HOST=redis
REDIS_PORT=6379
QUEUE_CONNECTION=redis
CACHE_STORE=redis
SESSION_DRIVER=redis

REVERB_APP_ID=aywa-prod-app
REVERB_APP_KEY=<CLE_PUBLIQUE_REVERB>
REVERB_APP_SECRET=<CLE_SECRETE_REVERB>
REVERB_HOST=reverb
REVERB_PORT=8080
```

### Étape 3 : Lancement de la stack
```bash
docker compose -f compose.prod.yaml up -d --build
```

### Étape 4 : Initialisation de l'application
```bash
# Génération de la clé applicative si absente
docker compose -f compose.prod.yaml exec app php artisan key:generate --force

# Exécution des migrations relationnelles et du jeu d'essai
docker compose -f compose.prod.yaml exec app php artisan migrate --force --seed

# Optimisation des caches de production
docker compose -f compose.prod.yaml exec app php artisan config:cache
docker compose -f compose.prod.yaml exec app php artisan route:cache
docker compose -f compose.prod.yaml exec app php artisan view:cache
docker compose -f compose.prod.yaml exec app php artisan event:cache
```

### Étape 5 : Vérification de la disponibilité
```bash
curl -I http://localhost/health
# Retour attendu : HTTP/1.1 200 OK — "AYWA est opérationnel"
```

---

## 4. Exploitation et Maintenance

### Sauvegarde à Chaud de la Base de Données
```bash
docker compose -f compose.prod.yaml exec db mysqldump -u aywa -p<MOT_DE_PASSE> aywa_prod > backup_$(date +%Y%m%d_%H%M%S).sql
```

### Consultation des Traces de Production
```bash
# Logs applicatifs Laravel
docker compose -f compose.prod.yaml logs -f app

# Logs des workers asynchrones
docker compose -f compose.prod.yaml logs -f audit-worker

# Logs du planificateur automatique
docker compose -f compose.prod.yaml logs -f scheduler
```

### Mise à Jour Applicative Zéro Downtime
```bash
git pull origin main
docker compose -f compose.prod.yaml build app web
docker compose -f compose.prod.yaml up -d --no-deps app web audit-worker
docker compose -f compose.prod.yaml exec app php artisan migrate --force
docker compose -f compose.prod.yaml exec app php artisan optimize:clear
docker compose -f compose.prod.yaml exec app php artisan optimize
```
