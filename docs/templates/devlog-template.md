# DevLog : Incrément IXX — [Intitulé de l'Incrément]

- **Version livrée** : `vX.Y.Z`
- **Date de réalisation** : YYYY-MM-DD
- **Responsable** : [Prénom Nom]
- **Branche** : `feat/iXX-sujet` (ou `chore/...`)
- **Tag associé** : `vX.Y.Z`

---

## 1. Objectif de l'Incrément
<!-- Rappeler l'objectif fonctionnel et technique, ainsi que la condition de passage définie dans le cahier des charges -->

---

## 2. Notions Techniques Clés
<!-- Expliquer les concepts Laravel / Docker / GitLab manipulés : PSR, SOLID, injection, queues, etc. -->

---

## 3. Décisions d'Architecture et Choix Techniques
<!--
Expliquer POURQUOI ces choix ont été faits plutôt que lister les fichiers.
Détailler :
- La solution retenue
- Les alternatives envisagées et pourquoi elles ont été écartées
- Les limites actuelles de la solution
-->

---

## 4. Évolution Docker et Pipeline CI
- **Docker Compose** :
  - Services ajoutés ou modifiés dans `docker/compose/iXX.yaml` :
  - Justification des ports, volumes et variables d'environnement :
- **Pipeline GitLab CI** :
  - Jobs introduits dans `ci/iXX-*.yml` :
  - Stages concernés et conditions d'exécution :

---

## 5. Stratégie de Tests et Couverture
- **Tests unitaires et fonctionnels** :
  - Classes de tests créées :
  - Scénarios métier testés (nominaux et cas d'erreur) :
- **Commandes pour reproduire les tests** :
  ```bash
  php artisan test --filter=...
  ```
- **Résultats obtenus** :
  <!-- Capture ou sortie texte montrant 100% de tests au vert -->

---

## 6. Problèmes Rencontrés, Diagnostics et Solutions
<!--
Détailler honnêtement les obstacles rencontrés. Pour chaque difficulté :
1. Symptôme : Quel comportement inattendu ou erreur s'est produit ?
2. Diagnostic : Quelle était la cause racine ?
3. Correction : Comment le problème a-t-il été résolu dans le code ou la configuration ?
4. Preuve : Comment a-t-on validé que la correction fonctionne sans régression ?
-->

### Problème 1 : [Titre du problème]
- **Symptôme** :
- **Diagnostic** :
- **Correction** :
- **Preuve** :

---

## 7. Liens et Traçabilité GitLab
- **Issue** : [Lien vers l'Issue #XX](https://gitlab.com/aywa-aywa/aywa-aywa/-/issues/XX)
- **Merge Request** : [Lien vers la MR !XX](https://gitlab.com/aywa-aywa/aywa-aywa/-/merge_requests/XX)
- **Pipeline CI** : [Lien vers le Pipeline #XX](https://gitlab.com/aywa-aywa/aywa-aywa/-/pipelines/XX)
- **Tag Release** : [Tag vX.Y.Z](https://gitlab.com/aywa-aywa/aywa-aywa/-/tags/vX.Y.Z)

---

## 8. Bilan et Rétrospective
<!-- Ce qui a bien fonctionné, ce qui pourrait être amélioré pour les prochains incréments -->
