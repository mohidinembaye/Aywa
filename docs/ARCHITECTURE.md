# Architecture Technique du Système AYWA

## 1. Vue d'Ensemble du Système

AYWA est une plateforme modulaire et agnostique de gestion universelle de files d'attente. Elle a pour vocation d'éliminer l'attente immobile dans les organisations à forte affluence (banques, cliniques, administrations, universités).

```mermaid
flowchart TD
    subgraph Clients["Canaux d'Accès Usagers & Opérateurs"]
        UserWeb["Navigateur Usager\n(Ticket distant & Suivi live)"]
        Kiosk["Borne / Hôte\n(Ticket physique sur place)"]
        AgentUI["Guichet Agent\n(Appel, Service, Absence)"]
        AdminUI["Console Admin\n(Pilotage, Audit, Config)"]
        Display["Écran Public Salle\n(Affichage temps réel)"]
    end

    subgraph Gateway["Point d'Entrée & Sécurité"]
        Nginx["Nginx Reverse Proxy\n(Port 80/443 & Proxy WSS)"]
        SecHeaders["Middleware Sécurité\n(CSP, HSTS, RequestId, RateLimit)"]
    end

    subgraph AppLayer["Couche Applicative (PHP 8.3 / Laravel 13)"]
        Controllers["Contrôleurs Web & API v1"]
        Services["Services Métier & Machine à États"]
        Repos["Couche Dépôts (Repositories)"]
    end

    subgraph Infra["Persistance & Asynchronisme"]
        MySQL[("MySQL 8.4\n(Isolation Multi-Tenant)")]
        Redis[("Redis 7.0\n(Files d'attente & Cache)")]
        Reverb["Laravel Reverb\n(WebSockets Temps Réel)"]
        Workers["Queue Workers\n(Audit, Notifications, Jobs)"]
        Scheduler["Scheduler Daemon\n(00h00 Clôture & Ouverture)"]
    end

    UserWeb --> Nginx
    Kiosk --> Nginx
    AgentUI --> Nginx
    AdminUI --> Nginx
    Display --> Nginx

    Nginx --> SecHeaders --> Controllers
    Controllers --> Services --> Repos
    Repos --> MySQL

    Services -.->|Événements & Jobs| Redis
    Redis --> Workers
    Workers --> MySQL
    Workers -.->|Broadcast| Reverb
    Reverb -.->|WSS| Display
    Reverb -.->|WSS| UserWeb
    Scheduler --> Services
```

---

## 2. Principes Architecturaux Directeurs

### 2.1. Découplage Strict et Zéro Requête Directe
Conformément aux normes du projet, aucun contrôleur ni service métier ne formule de requête Eloquent ou SQL brute directe. Toutes les opérations de persistance et de consultation passent par des interfaces de dépôts (`app/Contracts/Repositories/`) implémentées dans `app/Repositories/Eloquent/` :
- `TicketRepositoryInterface`
- `QueueRepositoryInterface`
- `OrganizationRepositoryInterface`
- `EstablishmentRepositoryInterface`
- `NotificationPreferenceRepositoryInterface`
- `QueueSettingRepositoryInterface`

### 2.2. Une Seule File, Deux Portes d'Entrée (FIFO Unifié)
Les tickets numériques (pris à distance via le portail web) et les tickets physiques (émis sur place par un hôte d'accueil ou une borne) sont intégrés dans une **file unique ordonnée de façon strictement chronologique** :
- Critère principal : heure de prise de ticket (`joined_at`).
- Critère de départage déterministe : `id` / `uid`.
Aucune discrimination algorithmique ne favorise un canal au détriment de l'autre.

### 2.3. Machine à États Finis Déterministe
Le cycle de vie du ticket est régi par le service `TicketLifecycleService` :

```mermaid
stateDiagram-v2
    [*] --> waiting : Prise de ticket (Web ou Hôte)
    waiting --> called : Appel au guichet (Agent)
    waiting --> cancelled : Annulation volontaire par l'usager
    waiting --> expired : Expiration nocturne (Scheduler 00h00)
    
    called --> serving : Confirmation de présence physique
    called --> absent : Expiration du délai de grâce (Timeout)
    
    serving --> served : Clôture normale de prestation
    serving --> cancelled : Incident de guichet
    
    absent --> [*] : Tour perdu définitivement
    served --> [*] : Prestation achevée
    cancelled --> [*] : Ticket annulé
    expired --> [*] : Archivé
```

> **Règle d'or de non-rappel** : Tout usager marqué `absent` ne peut être réintégré dans son rang initial. S'il se présente ultérieurement, un nouveau ticket lui est émis en queue de file.

---

## 3. Modèle d'Isolation Multi-Tenant

Le partitionnement multi-organisation est garanti de bout en bout :
1. **Cloisonnement des données** : Chaque ressource (`Establishment`, `Service`, `Queue`, `Ticket`, `User`, `AuditLog`) est rattachée directement ou par cascade à une `organization_id`.
2. **Autorisations & Policies** : Toutes les actions d'écriture et de lecture sont protégées par les politiques Laravel (`TicketPolicy`, `QueuePlanPolicy`), validant l'appartenance de l'utilisateur authentifié à l'organisation ciblée.
3. **Piste d'audit isolée** : L'accès aux journaux d'audit via `AdminDashboardController` filtre obligatoirement sur l'identifiant d'organisation de l'administrateur connecté.

---

## 4. Pipeline Asynchrone et Événements

Afin de préserver des temps de réponse sous les 100 ms sur les routes HTTP synchrones, tous les traitements annexes sont différés via Redis :
- **Traçabilité d'audit** : Événements métier interceptés par `AuditSubscriber` et persistés de façon immuable dans `audit_logs`.
- **Notifications usagers** : Envoi asynchrone des alertes de seuil (SMS, WhatsApp, Email).
- **Diffusion temps réel** : Événements Reverb (`TicketCreated`, `TicketCalled`, `TicketServing`, `TicketServed`, `TicketAbsent`) transmis aux WebSockets connectés.

---

## 5. Composants Applicatifs et Arborescence Clé

```
app/
├── Audit/                      # Souscripteur d'audit immuable (AuditSubscriber)
├── Contracts/                  # Interfaces de dépôts et de services métier
├── Data/                       # Objets de transfert de données (DTOs immuables)
├── Enums/                      # Énumérations typées (UserRole, TicketStatus, etc.)
├── Events/                     # Événements de domaine avec support broadcast
├── Exceptions/                 # Gestion centralisée des exceptions
├── Http/
│   ├── Controllers/            # Contrôleurs web, API et espaces d'acteurs
│   │   ├── Admin/              # Tableau de bord, audit et statistiques
│   │   ├── Agent/              # Guichet agent, planification et hôtes
│   │   ├── Api/                # API REST v1 versionnée
│   │   └── Host/               # Accueil, borne et tickets sur place
│   ├── Middleware/             # SecurityHeaders, RequestId, ThrottleTicketCreation
│   └── Requests/               # Validation stricte des données entrantes (FormRequest)
├── Jobs/                       # Tâches d'arrière-plan Redis
├── Listeners/                  # Écouteurs d'événements applicatifs
├── Models/                     # Modèles Eloquent & relations multi-tenant
├── Policies/                   # Contrôle d'accès RBAC et isolation tenant
├── Providers/Modules/          # Providers modulaires autonomes
├── Repositories/Eloquent/      # Implémentations concrètes des dépôts
└── Services/                   # Logique métier pure, estimation et cycle de vie
```
