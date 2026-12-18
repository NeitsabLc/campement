# Configuration GitHub après migration

Aucune valeur secrète n'est versionnée. La CI de pull request et la publication
sur GHCR utilisent le `GITHUB_TOKEN` éphémère fourni par GitHub Actions.

## Secrets à créer

Créer ces secrets dans **Settings > Secrets and variables > Actions** :

| Secret | Usage | Accès minimal conseillé |
|---|---|---|
| `RELEASE_PLEASE_TOKEN` | créer ou actualiser la PR Release Please, puis créer le tag et la GitHub Release | jeton fin de l'utilisateur `NeitsabLc`, limité à `campement`, avec Contents, Issues et Pull requests en lecture/écriture |
| `HOMELAB_DEPLOY_DISPATCH_TOKEN` | déclencher la recette de `homelab-deploy` (`repository_dispatch`) | jeton fin propre à ce dépôt, limité à `homelab-deploy`, avec Contents en lecture/écriture seulement (Metadata en lecture, imposé), sans Actions ; expiration fixée et renouvellement planifié |

Le jeton de release doit appartenir au propriétaire du dépôt : le déploiement de
production vérifie l'auteur de la GitHub Release. Les cinq paquets
`campement-app-*` publiés sur GHCR doivent être publics, car le dépôt de
déploiement résout leurs digests avec un jeton de lecture anonyme.

## Protection de `main`

- exiger une pull request avant fusion ;
- conserver zéro approbation obligatoire tant que le dépôt repose sur un mainteneur unique ; le mainteneur doit relire le diff final après le dernier changement et avant la fusion ;
- exiger les contrôles **Qualite et tests**, **Configuration de production** et **garde-auteur** ;
- interdire les poussées forcées et la suppression de la branche ;
- activer le squash et utiliser le titre de la PR comme message du commit ;
- autoriser GitHub Actions à créer des pull requests dans les réglages Actions.

Les titres suivent Conventional Commits. `feat` produit une version mineure ;
un breaking change produit une version majeure ; les autres changements
significatifs visibles dans le changelog produisent une version corrective. Les
types purement techniques masqués par la configuration n’ouvrent pas de version.

## Cycle de release

1. Chaque fusion dans `main` lance **Préparer ou publier une version**.
2. Release Please crée ou actualise une PR avec la version et le changelog
   calculés depuis la dernière version.
3. Fusionner cette PR après validation de la CI.
4. Release Please crée la GitHub Release et le tag `vX.Y.Z`.
5. **Publier et déployer une version** construit les cinq images, ajoute SBOM et
   provenance, les signe avec Sigstore, teste leurs digests exacts, les promeut
   dans GHCR et déclenche la recette de `NeitsabLc/homelab-deploy`.

Une version existante peut être retestée et repromue depuis le lancement manuel
du workflow **Publier et déployer une version**.

La production reste manuelle et se lance uniquement depuis le dépôt de
déploiement privé : workflow **Promouvoir Campement en production**, version et
confirmation `production-VERSION`. Ce dépôt n'a aucun workflow de production et
son jeton ne sert qu'à déclencher la recette.

## Maintenance

Dependabot contrôle chaque semaine Composer, npm, les actions GitHub et les
images Docker. Les mises à jour mineures et correctives sont regroupées lorsque
cela réduit le bruit sans mélanger les écosystèmes.
