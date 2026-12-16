# Décisions — Campement

> Choix durables et leçons apprises. Chaque entrée précise son motif ;
> une nouvelle décision remplace explicitement l'ancienne au lieu de s'y ajouter.
> Dates : premier commit qui introduit ou formalise la décision.

## 01 Décisions

| Date | Décision | Motif |
|---|---|---|
| 2026-09-02 | Liquibase possède le schéma ; Doctrine ne sert qu'au mapping et aux requêtes | Une seule chaîne de migration, relisible en SQL |
| 2026-09-02 | Un changeset appliqué est immuable ; sauvegarde avant toute migration durable | Rejouabilité et retour arrière |
| 2026-09-02 | Bases de test dédiées et recréables ; une base métier n'est jamais une cible de test destructive | Protéger les données réelles |
| 2026-09-02 | `ContexteSejour` et `PerimetreUtilisateur` centralisent le séjour courant et les habilitations | Un seul point de contrôle du cloisonnement |
| 2026-09-02 | Anonymisation des données personnelles 48 h après la fin du séjour | Données de mineurs et de santé : conservation minimale |
| 2026-09-28 | GitHub est la forge de référence ; `CONTRIBUTING.md` définit le cycle vers `main` | Un seul flux de revue |
| 2026-09-28 | Images signées et consommées par digest | Livraison traçable |
| 2026-09-30 | Release Please pilote les versions | Versions et changelog sans intervention manuelle |
| 2026-10-22 | Contrôleurs fins ; règles métier et contrôles d'accès côté serveur | Testabilité, sécurité |
| 2026-10-22 | Les détails privés de production appartiennent au projet Infra Homelab | Dépôt public |
| 2026-11-25 | Aucun workflow de production dans ce dépôt : la promotion se lance depuis le dépôt de déploiement ; le jeton de déclenchement, propre à ce dépôt, ne sert qu'à la recette | Une promotion en production exige l'opérateur, pas un secret de CI |
| 2026-10-28 | Code, tables et colonnes en français, par exception à la règle commune (code en anglais) | Vocabulaire métier SGDF entièrement français |
| 2026-11-28 | Contrôle `garde-auteur` sur chaque PR vers `main` : seuls passent le propriétaire (sans commit ni poussée d'une App) et Dependabot sur ses fichiers ; actions et images après relance par le propriétaire ; toute la logique reste dans le YAML du workflow, qui ne récupère aucun code | Une PR n'est fusionnable que si son origine est établie ; un script ou une action du dépôt ferait dépendre le contrôle de fichiers qu'il contrôle |
| 2026-12-08 | Les navigateurs de test sont installés sur le runner par le paquet Playwright verrouillé (`playwright install --with-deps`) ; plus d'image Playwright en CI | Dependabot ne montait pas l'image avec le paquet : chaque montée échouait et ne pouvait pas être fusionnée sans reprise |
| 2026-12-13 | `ci.yml` garde une ligne `PLAYWRIGHT_IMAGE` (digest d'index, version du `@playwright/test` verrouillé), que la CI n'utilise pas mais que le testeur de recette lit ; `tests/infrastructure/test_image_playwright.py` exige sa présence et l'alignement sur le verrou | Sans elle, le testeur de recette refuse la version et elle ne part pas seule en production ; contrepartie : une montée Dependabot de Playwright reste rouge jusqu'à la reprise de la ligne sur une branche du propriétaire |
| 2026-12-16 | Tous les composants Symfony restent dans la série d'`extra.symfony.require` : la section `conflict` de `app/composer.json` refuse la série suivante pour chacun, indirects compris ; `tests/infrastructure/test_serie_symfony.py` le vérifie | Dependabot résout sans le plugin Flex et mélangeait 8.1 et 8.2 ; les correctifs de la série passent toujours ; changer de série se fait en une fois (contraintes directes, `extra.symfony.require`, `conflict`) ; contrepartie : une montée Dependabot qui ajoute un composant Symfony échoue en CI et se reprend sur une branche du propriétaire, avec sa ligne `conflict` |

## 02 Leçons apprises

> Chaque bug qui a coûté du temps devient une règle.

| Ce qui a cassé | Correction | Règle retenue |
|---|---|---|
| Une panne SMTP bloquait l'anonymisation des séjours (#45) | Anonymisation indépendante de l'envoi des e-mails | Aucune purge ni anonymisation ne dépend d'une notification |
| La suppression d'un compte supprimait aussi ses mouvements de stock (#53) | Réattribution à un compte d'historique avant suppression | Supprimer une personne ne détruit jamais la traçabilité métier : on anonymise la référence |
| Purges et sauvegardes lancées comme services permanents (#26, #29) | Exécution en tâche ponctuelle | Toute tâche planifiée est ponctuelle et rend un code de sortie contrôlé |
| Le changelog n'était plus généré (#46) | Configuration de Release Please restaurée | La PR de version est relue avant fusion : changelog et version présents |
| Image PHP vulnérable (CVE PHP 8.4, #71) | Image épinglée par digest, refus des versions vulnérables en CI | La CI refuse une image PHP antérieure à la version corrigée |
| Le référentiel des origines de mouvement n'existait que dans `dev/` : entrées de stock impossibles sans données de développement, bug masqué par la base de tests (contexte dev) | Changeset versionné `V003` et test qui lit uniquement les changesets versionnés | Un référentiel global dont dépend le code vient d'un changeset `versioned/`, jamais seulement de `dev/` |
| La relance manuelle de **Publier** (version existante) ne déclenchait jamais la recette : `build-candidates` sauté en `workflow_dispatch`, saut propagé aux jobs suivants (25/11/2026) | `promote-version` et `deploy-staging` conditionnés par `needs.<job>.result == 'success'` et `!cancelled()` | Tout job situé après un job sauté volontairement porte une condition explicite : `needs.<job>.result == 'success'` pour chaque dépendance directe, et `!cancelled()` |
