# Politique de Sécurité et Mesures Défensives — AYWA

Ce document détaille les garanties de sécurité, le modèle de défense en profondeur et les mécanismes d'intégrité mis en œuvre au sein de la plateforme **AYWA**.

---

## 1. Modèle de Défense en Profondeur

La sécurité de la plateforme AYWA repose sur plusieurs couches hermétiques et complémentaires :

```mermaid
flowchart TD
    subgraph Network["1. Couche Réseau & Conteneurs"]
        NetIsolation["Réseau Docker privé isolé"]
        NonRootUser["Exécution non-root (utilisateur 'aywa' UID 1000)"]
    end

    subgraph Http["2. Couche HTTP & Transport"]
        SecHeaders["En-têtes stricts (CSP, HSTS, X-Frame-Options)"]
        ReqId["Traçabilité corrélée (X-Request-Id)"]
        RateLimit["Limitation de débit (Rate Limiting anti-DDoS)"]
    end

    subgraph App["3. Couche Applicative & Contrôle d'Accès"]
        TenantIsolation["Isolation Multi-Tenant stricte (organization_id)"]
        RBAC["Autorisations granulaires (Admin, Agent, Host)"]
        NoDirectQueries["Zéro requête SQL brute (Dépôts typés stricts)"]
    end

    subgraph Data["4. Couche Données & Immutabilité"]
        AuditTrail["Piste d'audit immuable (audit_logs)"]
        HashIntegrity["Empreinte cryptographique des actions sensibles"]
    end

    Network --> Http --> App --> Data
```

---

## 2. En-têtes de Sécurité HTTP (`SecurityHeaders`)

Le middleware `App\Security\Middleware\SecurityHeaders` injecte systématiquement les en-têtes recommandés par l'OWASP sur l'intégralité des réponses HTTP :

| En-tête HTTP | Valeur Appliquée | Protection Conférée |
| :--- | :--- | :--- |
| **`Content-Security-Policy`** | `default-src 'self'; script-src 'self' 'unsafe-inline'; style-src 'self' 'unsafe-inline'; img-src 'self' data:; connect-src 'self' wss:` | Atténuation des injections de scripts (XSS) |
| **`Strict-Transport-Security`** | `max-age=31536000; includeSubDomains` | Force les connexions sécurisées HTTPS (HSTS) |
| **`X-Content-Type-Options`** | `nosniff` | Interdiction de reniflage MIME par les navigateurs |
| **`X-Frame-Options`** | `SAMEORIGIN` | Protection contre le détournement de clic (Clickjacking) |
| **`Referrer-Policy`** | `strict-origin-when-cross-origin` | Confidentialité des chemins d'URL référents |
| **`Permissions-Policy`** | `camera=(), microphone=(), geolocation=()` | Restriction des APIs matérielles du navigateur |

---

## 3. Corrélation des Requêtes (`RequestId`)

Chaque requête entrante est dotée d'un identifiant unique UUID v4 via le middleware `App\Security\Middleware\RequestId` :
- Renvoyé au client dans l'en-tête de réponse `X-Request-ID`.
- Associé à toutes les entrées de logs et aux enregistrements d'audit pour permettre une corrélation instantanée lors des analyses post-incident.

---

## 4. Protection Anti-Abus (`ThrottleTicketCreation`)

Afin d'empêcher le déni de service et la saturation artificielle des files d'attente par des bots ou des acteurs malveillants :
- La création de ticket public en ligne est limitée par IP (`10 requêtes / minute`) et par numéro de téléphone (`5 requêtes / minute`).
- Le dépassement du seuil déclenche immédiatement une réponse HTTP `429 Too Many Requests` avec l'en-tête standard `Retry-After`.
- Les agents et hôtes authentifiés disposent d'un quota dédié (`60 requêtes / minute`) indépendant de l'IP de la borne physique.

---

## 5. Isolation Multi-Tenant

L'étanchéité absolue entre les organisations est appliquée sur tous les plans :
- **Modèle de données** : Clé étrangère `organization_id` obligatoire sur les entités structurelles (`Establishment`, `Service`, `Queue`, `User`, `AuditLog`).
- **Contrôle d'accès** : Les politiques Laravel (`TicketPolicy`, `QueuePlanPolicy`) et le middleware `EnsureSameOrganization` vérifient l'appartenance stricte de l'utilisateur à l'organisation ciblée avant toute lecture ou écriture.
- **Requêtes sécurisées** : Utilisation exclusive des méthodes de dépôts filtrées par contexte organisationnel.

---

## 6. Immutabilité de la Piste d'Audit (`audit_logs`)

La traçabilité de conformité est assurée par un journal immuable :
- Les enregistrements d'audit ne disposent d'aucune route ni méthode de suppression ou modification (`Append-Only`).
- Les actions sensibles (génération de tickets, appels guichet, services, absences, créations de comptes d'accueil, ajustements de planning) sont journalisées avec timestamp, identifiant d'acteur, adresse IP et métadonnées contextuelles.

---

## 7. Sécurité des Conteneurs

- **Utilisateur non privilégié** : Les processus PHP et workers s'exécutent sous le compte système `aywa` (UID 1000) et non sous `root`.
- **Réseau interne cloisonné** : Les bases MySQL et Redis ne sont pas exposées sur l'interface publique de l'hôte mais accessibles uniquement via le réseau privé Docker `aywa-prod-net`.

---

## 8. Signalement des Vulnérabilités

Pour tout signalement de vulnérabilité de sécurité, veuillez contacter l'équipe de gouvernance AYWA à l'adresse confidentielle : `security@aywa.test`.
Toute vulnérabilité sera qualifiée et traitée sous 48 heures ouvrées selon une procédure de divulgation coordonnée.
