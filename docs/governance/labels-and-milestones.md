# Répertoire de Gouvernance : Labels, Milestones et Suivi Kanban

Ce document formalise les conventions GitLab pour le projet **AYWA**. Il sert de référence pour la configuration du tableau de bord de projet, le triage des issues et le suivi des incréments.

---

## 1. Répertoire des Labels GitLab

Les labels sont structurés en quatre catégories scopées (format `catégorie::valeur`) pour un filtrage efficace dans le tableau Kanban :

### Types (`type::*`)
| Label | Couleur | Description |
|---|---|---|
| `type::feat` | `#0052CC` | Nouvelle fonctionnalité métier ou applicative |
| `type::fix` | `#D93F0B` | Correction d'un bug ou d'une anomalie |
| `type::chore` | `#6C757D` | Tâche de maintenance, configuration ou gouvernance |
| `type::docs` | `#17A2B8` | Documentation technique, architecture ou DevLog |
| `type::test` | `#28A745` | Ajout ou amélioration de tests automatisés |
| `type::ci` | `#FFC107` | Modification du pipeline GitLab CI/CD |
| `type::build` | `#6610F2` | Dépendances, Composer, Docker ou build |
| `type::refactor` | `#20C997` | Réorganisation du code sans changement fonctionnel |

### Priorités (`prio::*`)
| Label | Couleur | Description |
|---|---|---|
| `prio::P0-urgent` | `#DC3545` | Bloquant critique (hotfix, sécurité, pipeline cassé) |
| `prio::P1-important`| `#FD7E14` | Requis pour l'incrément en cours ou DoD |
| `prio::P2-normal` | `#6C757D` | Amélioration standard planifiée |

### Statuts de workflow (`status::*`)
| Label | Couleur | Colonne Kanban |
|---|---|---|
| `status::todo` | `#E2E3E5` | À faire (Backlog de l'incrément) |
| `status::in_progress` | `#CCE5FF` | En cours de développement |
| `status::review` | `#FFF3CD` | En relecture par Fatoumata Binetou DIA (@binetou) |
| `status::done` | `#D4EDDA` | Validé et fusionné dans `develop` |

### Incréments (`inc::*`)
- `inc::I00` à `inc::I13` : Permet d'isoler l'ensemble des tickets et MRs rattachés à un incrément donné.

---

## 2. Milestones (Jalons de Release)

| Milestone | Version | Intitulé | Responsable principal |
|---|---|---|---|
| `v0.0.0` | v0.0.0 | Gouvernance GitLab et premier Laravel | Fatoumata Binetou DIA |
| `v0.1.0` | v0.1.0 | Laravel dans Docker & /health | Fatoumata Binetou DIA |
| `v0.2.0` | v0.2.0 | Socle MVC & Points d'extension | Fatoumata Binetou DIA |
| `v0.3.0` | v0.3.0 | Base de données complète & Contrats partagés | Fatoumata Binetou DIA |
| `v0.4.0` | v0.4.0 | Connexion, droits et espaces Hôte / Agent / Admin | Ndiasse MBOW |
| `v0.5.0` | v0.5.0 | Création des tickets (en ligne et sur place) | Dieynaba LENE |
| `v0.6.0` | v0.6.0 | File unique et règle FIFO | Papa Mamadou DIOUF |
| `v0.7.0` | v0.7.0 | Appel, présence et gestion des absents | Aissatou BARRY |
| `v0.8.0` | v0.8.0 | Estimation du temps et notifications | Dieynaba LENE |
| `v0.9.0` | v0.9.0 | Jobs, Queues, Scheduler (minuit) | Aissatou BARRY |
| `v0.10.0` | v0.10.0 | API v1, Reverb temps réel et MinIO | Bamba SANKHE |
| `v0.11.0` | v0.11.0 | Qualité, sécurité, audit et tableau de bord Admin | Ndiasse MBOW |
| `v1.0.0` | v1.0.0 | Tests d'acceptation & Release v1.0.0 | Les 5 développeurs + Binetou |
| `v1.1.0` | v1.1.0 | Guichets, écran d'appel vocal et ticket rapide | Papa Mamadou DIOUF & Bamba SANKHE |

---

## 3. Matrice d'Attribution des Issues d'Incréments

| Issue | Titre de l'Incrément | Responsable | Branche assignée |
|---|---|---|---|
| #1 | I0 · Gouvernance GitLab et premier Laravel | Fatoumata Binetou DIA | `chore/i00-gouvernance-gitlab` |
| #2 | I1 · Laravel dans Docker | Fatoumata Binetou DIA | `feat/i01-init-laravel-docker` |
| #3 | I2 · Socle Laravel, MVC et points d'extension | Fatoumata Binetou DIA | `feat/i02-socle-mvc` |
| #4 | I3 · Base de données et contrats partagés | Fatoumata Binetou DIA | `feat/i03-base-donnees-contrats` |
| #5 | I4 · Connexion, droits et espaces | Ndiasse MBOW | `feat/i04-auth-espaces` |
| #6 | I5 · Création des tickets | Dieynaba LENE | `feat/i05-creation-tickets` |
| #7 | I6 · File unique et FIFO | Papa Mamadou DIOUF | `feat/i06-file-fifo` |
| #8 | I7 · Appel, présence et absents | Aissatou BARRY | `feat/i07-cycle-vie-ticket` |
| #9 | I8 · Estimation et notifications | Dieynaba LENE | `feat/i08-estimation-notifications` |
| #10 | I9 · Jobs, Queues, Commands, Scheduler | Aissatou BARRY | `feat/i09-jobs-scheduler` |
| #11 | I10 · API, Web, temps réel et stockage | Bamba SANKHE | `feat/i10-api-temps-reel-stockage` |
| #12 | I11 · Qualité, sécurité et audit | Ndiasse MBOW | `feat/i11-qualite-securite-audit` |
| #13 | I12 · Tests et validation finale | Équipe (validation Binetou) | `release/i12-validation-finale` |
| #14 | I13 · Écran d'appel vocal & ticket rapide | Papa M. DIOUF & Bamba SANKHE | `feat/i13-guichets-ecran-appel` / `feat/i13-ticket-rapide-report` |

---

## 4. Organisation du Tableau Kanban

Le tableau Kanban GitLab du projet AYWA est configuré avec les colonnes suivantes :
1. **Open / Backlog** : Issues créées sans travail engagé (`status::todo`).
2. **En cours** : Branche créée et travail actif (`status::in_progress`).
3. **En relecture** : Merge Request ouverte et pipeline CI vert (`status::review`).
4. **Fermé / Déployé** : MR fusionnée dans `develop` et issue fermée (`status::done`).
