# Guide de Contribution — Projet AYWA

Bienvenue sur le projet **AYWA** (Gestion universelle des files d'attente avec Laravel).
Ce document définit les règles de travail, les conventions de code et les processus de collaboration applicables aux six membres de l'équipe.

---

## 1. Organisation de l'Équipe et Rôles

| Membre | Rôle projet | Rôle GitLab | Responsabilités principales |
|---|---|---|---|
| **Fatoumata Binetou DIA** | Maintainer (superviseuse) | Maintainer | Administre le dépôt, réalise les incréments I0 à I3, relit et valide chaque Merge Request via `CODEOWNERS`, gère les conflits, fusionne dans `develop`, promeut vers `main`, crée les tags de release annotés et maintient le `CHANGELOG.md`. |
| **Bamba SANKHE** | Développeur | Developer | Développe les incréments I10 et I13 (partie B), participe à I12. |
| **Papa Mamadou DIOUF** | Développeur | Developer | Développe les incréments I6 et I13 (partie A), participe à I12. |
| **Ndiasse MBOW** | Développeur | Developer | Développe les incréments I4 et I11, participe à I12. |
| **Dieynaba LENE** | Développeuse | Developer | Développe les incréments I5 et I8, participe à I12. |
| **Aissatou BARRY** | Développeuse | Developer | Développe les incréments I7 et I9, participe à I12. |

---

## 2. Stratégie de Branches (GitLab Flow)

### Les branches permanentes
- **`main`** : Contient uniquement les versions stables déployables, chacune accompagnée d'un tag annoté `vX.Y.Z`.
  - **Règle absolue** : Push direct strictement interdit. Branche protégée. Seule Binetou y promeut `develop` après validation complète.
- **`develop`** : Branche d'intégration où le travail de l'équipe est rassemblé.
  - **Règle absolue** : Push direct interdit. Branche protégée. On y intègre le code uniquement par Merge Request approuvée et pipeline vert.

### Les branches de travail
Chaque incrément ou tâche possède sa propre branche créée **exclusivement à partir de `develop`** :
- `feat/iNN-sujet` : Nouvelle fonctionnalité rattachée à l'incrément `iNN` (ex: `feat/i05-creation-tickets`).
- `fix/iNN-sujet` : Correction d'une anomalie sur l'incrément `iNN`.
- `chore/iNN-sujet` : Tâche de gouvernance ou outillage (ex: `chore/i00-gouvernance-gitlab`).
- `test/iNN-sujet` : Ajout de suites de tests dédiées.
- `docs/iNN-sujet` : Documentation technique ou DevLog.
- `ci/iNN-sujet` : Configuration du pipeline CI.
- `hotfix/vX.Y.Z-sujet` : Correction urgente créée depuis `main` et répercutée sur `develop`.

---

## 3. Convention de Commits (Conventional Commits)

Les messages de commit doivent impérativement respecter la norme suivante :
```
type(portée): description en minuscules
```

### Types autorisés :
- `feat` : Ajout d'une fonctionnalité métier.
- `fix` : Correction de bug.
- `refactor` : Modification du code sans changement de comportement.
- `test` : Ajout ou correction de tests.
- `docs` : Documentation, DevLogs, fichiers Markdown.
- `ci` : Configuration du pipeline `.gitlab-ci.yml` ou `ci/*.yml`.
- `build` : Dépendances Composer, Docker, outillage.
- `chore` : Tâche technique courante ou gouvernance.

### Exemples valides :
- `feat(ticket): add request dto and service`
- `fix(queue): resolve race condition on call next`
- `build(docker): add compose mysql`
- `docs(devlog): complete devlog for increment 04`

Les messages vagues tels que `update`, `fix bug`, `travail` ou `wip` sont **automatiquement rejetés par le pipeline CI**.

---

## 4. Règle des Points d'Extension (Isolement des Modules)

Pour éviter les conflits entre développeurs travaillant en parallèle :
1. **Fichiers communs figés** :
   - Après l'incrément **I2**, il est **strictement interdit** de modifier :
     - `routes/web.php`
     - `routes/api.php`
     - `bootstrap/providers.php`
     - `database/seeders/DatabaseSeeder.php`
     - `.gitlab-ci.yml`
   - Après l'incrément **I3**, les modèles partagés, contrats, interfaces et enums ne changent que par une Issue et une MR dédiée approuvée par Binetou.
2. **Utilisation des points d'extension** :
   - Chaque incrément déclare ses routes dans `routes/modules/iNN_*.php`.
   - Chaque incrément déclare ses providers dans `app/Providers/Modules/`.
   - Chaque incrément déclare ses seeders dans `database/seeders/Modules/`.
   - Chaque incrément déclare ses configurations Docker dans `docker/compose/iNN.yaml`.
   - Chaque incrément déclare ses jobs CI dans `ci/iNN-*.yml`.
   - Les menus sont alimentés via `MenuRegistry`.

---

## 5. Cycle de Vie d'un Incrément et Relecture

1. **Démarrage** :
   ```bash
   git switch develop
   git pull --rebase origin develop
   git switch -c feat/iNN-mon-sujet
   ```
2. **Développement & Synchronisation quotidienne** :
   - Commits atomiques et testés.
   - Synchronisation journalière obligatoire :
     ```bash
     git pull --rebase origin develop
     ```
3. **Ouverture de la Merge Request** :
   - Pousser la branche de travail.
   - Ouvrir la Merge Request vers `develop` en utilisant le template par défaut.
   - Lier l'issue correspondante (`Closes #NN`).
   - Remplir scrupuleusement la checklist Definition of Done (DoD).
4. **Validation du Pipeline CI** :
   - Les étapes `validate`, `quality`, `test` et `integration` doivent être 100% au vert.
   - Une MR avec un pipeline rouge ne sera pas examinée.
5. **Relecture et Approbation par Binetou** :
   - Vérification de l'isolation du domaine, de l'absence de fuite de données inter-organisations, de la présence des tests et du DevLog.
   - L'auteur de la MR résout l'ensemble des discussions.
   - Seule Binetou (@binetou) procède au merge dans `develop`.
   - La branche source est supprimée après la fusion.

---

## 6. Règles de Sécurité

- **Zéro secret dans Git** : Le fichier `.env` ne doit jamais être suivi dans Git. Seul `.env.example` sans mots de passe réels est versionné.
- **Transactions & Concurrence** : Les opérations critiques (création de ticket, appel du suivant) doivent obligatoirement être encapsulées dans des transactions avec verrouillage pessimiste (`lockForUpdate`).
- **Asynchronisme** : L'envoi de notifications ne doit jamais bloquer une requête HTTP (délégation systématique à des Jobs Redis).

---

## 7. Règles d'Architecture et d'Accès aux Données (Zéro SQL Brut)

Pour garantir l'intégrité, l'isolation multi-tenant et la testabilité du système :
- **Interdiction formelle du SQL brut** : Aucune requête SQL brute (`DB::select`, `DB::statement`, `DB::raw`, etc.) n'est tolérée dans le code applicatif.
- **Dans les Vues (Blade)** : Zéro requête et zéro appel de modèle Eloquent vers la base de données. Les vues consomment exclusivement les DTOs ou collections préparés et transmis par les Contrôleurs.
- **Dans les Contrôleurs** : Zéro requête de base de données. Les contrôleurs valident la requête HTTP et délèguent immédiatement aux Services applicatifs ou aux Repositories.
- **Dans les Services** : Les opérations de persistance et de requêtage s'effectuent strictement via l'ORM Eloquent ou via les interfaces de Repositories (`TicketRepositoryInterface`, `QueueRepositoryInterface`).

