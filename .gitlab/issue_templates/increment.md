---
name: Incrément
about: Modèle d'issue pour un incrément AYWA (I0 à I13)
title: "[Incrément IXX] Titre de l'incrément"
labels: ["type::feat", "status::todo"]
---

## Description de l'Incrément

- **Responsable** : @nom_developpeur
- **Version cible** : `vX.Y.Z`
- **Milestone** : `vX.Y.Z`
- **Branche de travail** : `feat/iXX-sujet` (ou `chore/i00-...`)

### Objectif
<!-- Décrire en quelques lignes le périmètre fonctionnel et technique de l'incrément -->

### Condition de Passage
<!-- Indiquer précisément ce qui doit être opérationnel pour accepter cet incrément -->

---

## Livrables Attendus

- [ ] Code fonctionnel strictement isolé dans le domaine concerné
- [ ] Tests unitaires et d'intégration couvrant les règles métier
- [ ] Fichier Docker Compose associé : `docker/compose/iXX.yaml`
- [ ] Job CI dédié associé : `ci/iXX-*.yml`
- [ ] Journal de bord rédigé : `docs/devlogs/IXX.md`

---

## Definition of Done (DoD)

- [ ] Issue liée à la Merge Request
- [ ] Commits respectant le formalisme Conventional Commits (`type(scope): description`)
- [ ] Aucun fichier commun figé après I2/I3 modifié
- [ ] Pipeline CI 100% vert (validate, quality, test, integration)
- [ ] Zéro secret dans le code ou l'historique Git
- [ ] Relecture effectuée et approuvée par Fatoumata Binetou DIA (@binetou)
