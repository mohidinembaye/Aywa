# Déploiement gratuit sur Koyeb + Aiven (MySQL)

Ce guide explique comment déployer **AYWA** gratuitement sur **Koyeb** avec une base **MySQL gratuite** sur **Aiven** (ou **TiDB Cloud**).

---

## 1. Créer la base MySQL gratuite (Aiven)

1. Créez un compte gratuit sur [aiven.io](https://aiven.io).
2. Créez un service **MySQL** en choisissant le plan **Free** (*Always Free*).
3. Récupérez les informations de connexion dans l'onglet *Overview* :
   - `Host` (`DB_HOST`)
   - `Port` (`DB_PORT`, souvent `...`)
   - `Database name` (`DB_DATABASE`, ex: `defaultdb`)
   - `User` (`DB_USERNAME`, ex: `avnadmin`)
   - `Password` (`DB_PASSWORD`)

> **Note SSL Aiven** : Si Aiven exige SSL, ajoutez `MYSQL_ATTR_SSL_CA=/etc/ssl/certs/ca-certificates.crt` ou téléchargez le certificat CA si nécessaire (Alpine inclut les CA système).

---

## 2. Déployer l'application sur Koyeb

1. Poussez votre code sur GitHub (`https://github.com/mohidinembaye/Aywa.git`).
2. Connectez-vous sur [app.koyeb.com](https://app.koyeb.com) → **Create Web Service** → **GitHub**.
3. Sélectionnez le dépôt **`mohidinembaye/Aywa`**, branche **`main`**.
4. Dans **Builder**, choisissez **Dockerfile** (Koyeb détecte automatiquement le `Dockerfile` à la racine).
5. Dans **Instance**, choisissez **Free** (512 Mo RAM).
6. Dans **Port & Healthcheck** :
   - Port : **`8000`** (HTTP)
   - Health check path : **`/health`**

---

## 3. Variables d'environnement à configurer sur Koyeb

Ajoutez ces variables dans la section **Environment variables** de votre service Koyeb :

```ini
APP_NAME=AYWA
APP_ENV=production
APP_DEBUG=false
APP_KEY=<GENERER_AVEC_php_artisan_key:generate_--show>
APP_URL=https://VOTRE-APP.koyeb.app

LOG_CHANNEL=stderr
LOG_LEVEL=info

DB_CONNECTION=mysql
DB_HOST=<HOST_AIVEN>
DB_PORT=<PORT_AIVEN>
DB_DATABASE=<DB_AIVEN>
DB_USERNAME=<USER_AIVEN>
DB_PASSWORD=<PASSWORD_AIVEN>

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=database
BROADCAST_CONNECTION=log
FILESYSTEM_DISK=local

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=mohidinembaye@gmail.com
MAIL_PASSWORD=<VOTRE_MOT_DE_PASSE_APPLICATION_GMAIL>
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=mohidinembaye@gmail.com
MAIL_FROM_NAME=AYWA

RUN_MIGRATIONS=true
RUN_SEED=auto
```

*(Avec `RUN_SEED=auto`, les seeders s'exécutent automatiquement si la table `users` est vide au premier démarrage, sans risque de doublon aux redémarrages suivants.)*
