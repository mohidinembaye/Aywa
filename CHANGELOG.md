# Journal des Modifications (CHANGELOG) — AYWA

Toutes les modifications notables apportées au projet **AYWA** sont documentées dans ce fichier.
Le format est basé sur [Keep a Changelog](https://keepachangelog.com/fr/1.0.0/) et ce projet adhère au [Semantic Versioning](https://semver.org/lang/fr/).

---

## [1.0.0] - 2026-10-04

### Ajouté
- **Scénario de référence doré (`ReferenceScenarioTest`)** : validation end-to-end des 11 étapes métier du cahier des charges (planification automatique à 00h00, ajustement matinal, création d'agent/hôte par admin, création ticket distant A42, ticket sur place A43 via hôte SMS, ticket distant A44, vérification FIFO stricte unifiée, scan QR code physique de présence d'A42, appel au guichet d'A42 marqué absent après délai, appel et service complet d'A43, retour d'Alice avec nouveau ticket A45 placé en queue de file, et vérification exhaustive de la traçabilité dans la table `audit_logs`).
- **Suite de 20 scénarios d'acceptation (`FullQueueWorkflowTest`)** : couverture exhaustive des exigences S01 à S20 (S01 ticket en ligne sans compte, S02 ticket sur place hôte, S03 entrelacement des canaux, S04 FIFO strict, S05 décrémentation des positions, S06 estimation temps d'attente, S07 appel guichet agent, S08 check-in et cycle complet, S09 détection absence, S10 règle de non-rappel, S11 annulation usager, S12 préférences de notification, S13 scheduler 00h00, S14 parité API REST v1, S15 affichage public et snapshot, S16 expiration tickets, S17 audit trail inviolable, S18 en-têtes sécurité et throttling, S19 isolation multi-tenant, S20 smoke check golden path).
- **Stack Docker de production durcie (`compose.prod.yaml`)** : architecture conteneurisée complète (`app`, `web`, `db`, `redis`, `reverb`, `audit-worker`, `scheduler`) avec utilisateur système dédié non-root `aywa` (UID/GID 1000).
- **Stack Docker de test isolée (`compose.test.yaml`)** : environnement de test automatisé autonome.
- **Compose dédié à l'incrément (`docker/compose/i12.yaml`)** : profil `acceptance` pour l'exécution conteneurisée des suites d'homologation.
- **Suite documentaire complète** : `README.md` enrichi, `docs/ARCHITECTURE.md`, `docs/DEPLOYMENT.md`, `docs/SECURITY.md`.
- **Pipeline CI de publication (`ci/i12-release.yml`)** : validation automatique des 20 scénarios d'acceptation et du scénario de référence.
- **Journal de développement final (`docs/devlogs/I12.md`)** : bilan synthétique complet des 13 incréments (I0 à I12) et réponses aux questions architecturales Q12.1 à Q12.3.

---

## [0.11.0] - 2026-10-04

### Ajouté
- **Module Qualité & Audit (`AdminServiceProvider`, `AuditServiceProvider`, `SecurityServiceProvider`)** : enregistrement des composants de sécurité et d'observabilité.
- **Traçabilité d'audit complète (`AuditSubscriber`)** : journalisation asynchrone des événements de sécurité et de cycle de vie (`ticket.created`, `ticket.called`, `ticket.serving`, `ticket.served`, `ticket.absent`, `ticket.cancelled`, `ticket.checked_in`).
- **Middleware de sécurité défensive (`SecurityHeaders`, `RequestId`, `ThrottleTicketCreation`)** : injection d'en-têtes HTTP stricts (CSP, HSTS, X-Frame-Options, X-Content-Type-Options), corrélation via `X-Request-Id`, et limitation de débit par IP et téléphone.
- **Tableau de bord d'administration et audit (`AdminDashboardController`)** : consultation et filtrage des pistes d'audit avec pagination.
- **Analyse statique PHPStan niveau 5 et conformité Pint** : conformité typage strict sans erreurs sur le périmètre de production.

---

## [0.10.0] - 2026-10-03

### Ajouté
- **API REST Publique v1 (`/api/v1/`)** : routes modulaires `routes/modules/i10_api.php` sous préfixe versionné.
- **Contrôleurs API dédiés** : `QueueController`, `TicketController`, `AgentDashboardController`.
- **Diffusion temps réel WebSockets Laravel Reverb** : diffusion des événements `TicketCreated`, `TicketCalled`, `TicketServing`, `TicketServed`, `TicketAbsent` sur canaux publics et privés.
- **Écran d'affichage public TV / Kiosk** : `queues/{queue}/display` (`routes/modules/i10_display.php`).
- **Stockage d'objets S3 MinIO** : gestion des assets et QR codes via MinIO.

---

## [0.9.0] - 2026-10-03

### Ajouté
- **Commandes Artisan planifiées** : `aywa:open-daily-queues`, `aywa:close-queues`, `aywa:expire-tickets`, `aywa:daily-report`.
- **Jobs asynchrones Redis** : `OpenDailyQueuesJob`, `CloseDailyQueuesJob`, `ExpireCalledTicketsJob`.
- **Planificateur de tâches 00h00** : ouverture et clôture automatisées selon les plannings hebdomadaires des services.
- **Statistiques opérationnelles Agent** : `AgentStatisticsController`.

---

## [0.8.0] - 2026-10-02

### Ajouté
- **Service d'estimation du temps d'attente (`QueueEstimationService`)** : algorithme basé sur la durée moyenne de service et la position FIFO.
- **Notifications asynchrones multicanales** : support SMS, WhatsApp, Email avec suivi des seuils d'approche.
- **Préférences de notifications** : `NotificationPreference` et endpoints API de mise à jour des préférences.

---

## [0.7.0] - 2026-10-02

### Ajouté
- **Cycle de vie et machine à états finis (`TicketLifecycleService`)** : transitions strictes (`waiting` -> `called` -> `serving` -> `served` | `absent` | `cancelled` | `expired`).
- **Service de Check-in physique (`TicketCheckInService`)** : validation de présence par scan QR code ou code de suivi.
- **Interface Guichet Agent (`AgentTicketController`)** : appel du ticket suivant, démarrage et clôture de service, marquage d'absence.
- **Écrans usagers de présence** : `UserPresenceController` (c'est votre tour, tour passé, servi).

---

## [0.6.0] - 2026-10-02

### Ajouté
- **Moteur d'ordonnancement unifié FIFO (`QueueService`, `QueuePositionQuery`)** : traitement équitable sans discrimination entre les tickets en ligne et sur place.
- **Gestion de la concurrence multi-guichets et verrous pessimistes**.

---

## [0.5.0] - 2026-10-02

### Ajouté
- **Génération de tickets numériques et physiques (`TicketService`)** : numérotation séquentielle et codes de suivi uniques (`tracking_code`).
- **Génération de QR codes sécurisés** pour le suivi mobile et le scan de présence.
- **Page publique de suivi en direct** de l'avancement dans la file d'attente.

---

## [0.4.0] - 2026-10-01

### Ajouté
- **Système d'authentification et de rôles RBAC (`admin`, `agent`, `host`)**.
- **Isolation multi-tenant stricte** basée sur `organization_id` avec politiques d'accès (`EnsureSameOrganization`, `CheckRole`).
- **Espaces dédiés** : Espace Agent, Espace Hôte, Espace Administrateur.

---

## [0.3.0] - 2026-10-01

### Ajouté
- **Schéma relationnel complet et migrations** : organisations, établissements, services, files d'attente, paramètres de files, plannings, tickets, préférences de notification, journaux d'audit.
- **Modèles Eloquent et factories de test associés**.

---

## [0.2.0] - 2026-10-01

### Ajouté
- **Architecture modulaire orientée contrats** : interfaces de dépôts (`TicketRepositoryInterface`, `QueueRepositoryInterface`, etc.) dans `app/Contracts/Repositories`.
- **Fournisseurs de services modulaires (`ModuleServiceProvider`)**.

---

## [0.1.0] - 2026-10-01

### Ajouté
- **Socle technique Laravel 13 / PHP 8.3**.
- **Pipeline d'intégration continue CI/CD GitLab modulaire (`.gitlab-ci.yml`, `ci/*.yml`)**.
- **Outils de qualité de code (PHPUnit, PHPStan, Laravel Pint)**.

---

## [0.0.0] - 2026-10-01

### Ajouté
- Initialisation du dépôt AYWA, structure initiale du projet, gouvernance GitLab et documentation de cadrage.
