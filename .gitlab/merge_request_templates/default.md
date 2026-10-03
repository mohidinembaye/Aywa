## Informations Générales

- **Incrément** : `IXX`
- **Issue liée** : Closes #XX
- **Auteur** : @developpeur
- **Relectrice désignée** : @binetou

---

## Résumé des Changements
<!-- Décrire brièvement ce qui a été développé, refactoré ou corrigé -->

---

## Checklist Definition of Done (DoD)

### Gouvernance & Git
- [ ] Branche créée depuis `develop` avec le préfixe conventionnel (`feat/iXX-...`, `fix/...`, `chore/...`)
- [ ] Commits au format Conventional Commits (`type(scope): description`)
- [ ] Branche mise à jour avec `git pull --rebase origin develop` avant ouverture de la MR
- [ ] Aucun secret ni fichier `.env` inclus dans les modifications

### Architecture & Isolation
- [ ] Confinement strict dans les répertoires du domaine concerné
- [ ] Aucun fichier commun figé après I2 (`routes/web.php`, `bootstrap/providers.php`, etc.) ou I3 modifié sans accord
- [ ] Utilisation exclusive des DTO et Services (aucun objet Request dans les Services)
- [ ] Les contrôleurs restent minces et sans logique de file d'attente

### Qualité & Tests
- [ ] Tests automatisés (Unitaires / Fonctionnels / Feature) écrits et passants
- [ ] Fichier Docker Compose associé présent : `docker/compose/iXX.yaml`
- [ ] Fichier pipeline CI associé présent : `ci/iXX-*.yml`
- [ ] Pipeline CI GitLab 100% vert sur cette MR

### Documentation
- [ ] Journal de bord rédigé et exhaustif : `docs/devlogs/IXX.md`
- [ ] Les décisions d'architecture et les alternatives écartées sont expliquées
- [ ] Les difficultés rencontrées et leurs solutions sont documentées

---

## Preuves d'Exécution & Captures
<!-- Coller captures d'écran, logs d'exécution des tests ou rapports de pipeline -->
