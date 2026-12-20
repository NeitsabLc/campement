# Historique des versions

## [1.3.2](https://github.com/NeitsabLc/campement/compare/v1.3.1...v1.3.2) (2026-12-20)


### Dépendances

* **deps:** bump doctrine/orm from 3.7.6 to 3.8.0 in /app ([#207](https://github.com/NeitsabLc/campement/issues/207)) ([3f796eb](https://github.com/NeitsabLc/campement/commit/3f796eb556e76e8b82fdd458fff7724689eb5b57))
* **deps:** bump symfony/stimulus-bundle ([#202](https://github.com/NeitsabLc/campement/issues/202)) ([06629ce](https://github.com/NeitsabLc/campement/commit/06629cecf1672be5dd82ef6bf9aa44e5b0142737))


### Documentation

* agent de contrôle de recette, dossier de tests et contrôles exigés ([#212](https://github.com/NeitsabLc/campement/issues/212)) ([91d6923](https://github.com/NeitsabLc/campement/commit/91d692300012da4616191584c5dc045d2090910f))

## [1.3.1](https://github.com/NeitsabLc/campement/compare/v1.3.0...v1.3.1) (2026-12-17)


### Corrections

* **deps:** PHP 8.4.29 ([#211](https://github.com/NeitsabLc/campement/issues/211)) ([82c549c](https://github.com/NeitsabLc/campement/commit/82c549c97aaac2945d5f335dec486882bc90478b))


### Refactorisation

* **types:** rendre le code valide sous PHPStan 2.4 ([#209](https://github.com/NeitsabLc/campement/issues/209)) ([3294512](https://github.com/NeitsabLc/campement/commit/3294512f1c9fb55d70b341f792215dbeedfe6b05))

## [1.3.0](https://github.com/NeitsabLc/campement/compare/v1.2.1...v1.3.0) (2026-12-17)


### Fonctionnalités

* **comptes:** préciser qui modifie l'identité d'un gestionnaire et accepter les documents de 10 Mo ([#204](https://github.com/NeitsabLc/campement/issues/204)) ([36576f1](https://github.com/NeitsabLc/campement/commit/36576f13287ec8531d52a825cfb4ff26f5e92072))


### Dépendances

* **deps:** bump twig/extra-bundle ([#200](https://github.com/NeitsabLc/campement/issues/200)) ([bc944c2](https://github.com/NeitsabLc/campement/commit/bc944c2c2442372298e4d6f8fada9701da17d299))

## [1.2.1](https://github.com/NeitsabLc/campement/compare/v1.2.0...v1.2.1) (2026-12-16)


### Corrections

* **ci:** installer les navigateurs de test depuis le paquet Playwright verrouillé ([#187](https://github.com/NeitsabLc/campement/issues/187)) ([d606cbc](https://github.com/NeitsabLc/campement/commit/d606cbcd3445c57988459d6000711e54a14b72b8))
* **ci:** monter Playwright en 1.65.1 avec l'image de test alignée ([#184](https://github.com/NeitsabLc/campement/issues/184)) ([e1ec250](https://github.com/NeitsabLc/campement/commit/e1ec2505eda152fbffdf28682abf6ffd953bfe11))
* **ci:** rétablir l'image Playwright lue par le testeur de recette ([#192](https://github.com/NeitsabLc/campement/issues/192)) ([67a5233](https://github.com/NeitsabLc/campement/commit/67a523346bb597ead6995aac4c9da2601092265b))
* **deps:** garder Symfony dans la série 8.1 et monter ses correctifs ([#201](https://github.com/NeitsabLc/campement/issues/201)) ([3e65d54](https://github.com/NeitsabLc/campement/commit/3e65d54d6440e183b791a1121680ad45169bdc9f))
* **deps:** monter masterminds/html5 en 2.13.0 ([#194](https://github.com/NeitsabLc/campement/issues/194)) ([201c74e](https://github.com/NeitsabLc/campement/commit/201c74e530ae942250f0545502840abad5bd9627))
* **deps:** monter setasign/fpdi en 2.6.11 ([#196](https://github.com/NeitsabLc/campement/issues/196)) ([55ec02b](https://github.com/NeitsabLc/campement/commit/55ec02b96e014485cf301be8125ec03a0b470139))


### Dépendances

* **deps:** bump @playwright/test, playwright-core ([#186](https://github.com/NeitsabLc/campement/issues/186)) ([c321c5a](https://github.com/NeitsabLc/campement/commit/c321c5aaef6fb5792e1750df51e80e0232ea688a))
* **deps:** bump phpstan/phpdoc-parser ([#189](https://github.com/NeitsabLc/campement/issues/189)) ([124ec76](https://github.com/NeitsabLc/campement/commit/124ec76a7d278ce34d9f25ce33377018968c7136))
* **deps:** bump the actions-github group across 1 directory with 4 updates ([#193](https://github.com/NeitsabLc/campement/issues/193)) ([00ece6f](https://github.com/NeitsabLc/campement/commit/00ece6f3eff3eb126718a5e4bc0492ffead94874))

## [1.2.0](https://github.com/NeitsabLc/campement/compare/v1.1.3...v1.2.0) (2026-12-06)


### Fonctionnalités

* **sante:** route /health publique et healthcheck nginx associé ([#181](https://github.com/NeitsabLc/campement/issues/181)) ([6e204aa](https://github.com/NeitsabLc/campement/commit/6e204aa57c0c60721b731baf65db9a79178e5ce8))

## [1.1.3](https://github.com/NeitsabLc/campement/compare/v1.1.2...v1.1.3) (2026-11-29)


### Corrections

* **ci:** la relance manuelle de la publication déclenche la recette ([#122](https://github.com/NeitsabLc/campement/issues/122)) ([0dae350](https://github.com/NeitsabLc/campement/commit/0dae35057d997499bcfccf20f836439923c15837))
* **deps:** mise à jour de Symfony ([#126](https://github.com/NeitsabLc/campement/issues/126)) ([053c449](https://github.com/NeitsabLc/campement/commit/053c4493faa76b1141e420e991afcdc5a5b48310))
* **deps:** twig 3.31.1 ([#120](https://github.com/NeitsabLc/campement/issues/120)) ([768a008](https://github.com/NeitsabLc/campement/commit/768a0081a0b0f9d7135c0ab5918574459240ba6f))

## [1.1.2](https://github.com/NeitsabLc/campement/compare/v1.1.1...v1.1.2) (2026-11-23)


### Corrections

* **deps:** pgjdbc 42.7.15 ([#117](https://github.com/NeitsabLc/campement/issues/117)) ([317b1d6](https://github.com/NeitsabLc/campement/commit/317b1d6b9bc201c22e2262fd3412160ebb9cc84e))

## [1.1.1](https://github.com/NeitsabLc/campement/compare/v1.1.0...v1.1.1) (2026-11-19)


### Corrections

* **deps:** PHP 8.4.28 ([#114](https://github.com/NeitsabLc/campement/issues/114)) ([7275825](https://github.com/NeitsabLc/campement/commit/72758250dc3d3c0e38b25d1c20544b602aa7e721))

## [1.1.0](https://github.com/NeitsabLc/campement/compare/v1.0.21...v1.1.0) (2026-11-18)


### Fonctionnalités

* **recette:** lanceur sans saisie pour la suite de recette ([#101](https://github.com/NeitsabLc/campement/issues/101)) ([7051dae](https://github.com/NeitsabLc/campement/commit/7051daea56c0838429de3e8cb4ebd2c713a02495))


### Corrections

* **deps:** monter easyadmin-bundle en 5.10.2 (avis de sécurité amont) ([#104](https://github.com/NeitsabLc/campement/issues/104)) ([296a634](https://github.com/NeitsabLc/campement/commit/296a634c7768030946eed56b5f93d89291da01ab))


### Documentation

* **recette:** la suite de recette est lancée par verificateur après le déploiement en recette ([#103](https://github.com/NeitsabLc/campement/issues/103)) ([77f9782](https://github.com/NeitsabLc/campement/commit/77f9782896b7bdf2ea260144ba36f40ed31a3db2))
* **recette:** retirer les détails de lancement de la documentation publique ([#105](https://github.com/NeitsabLc/campement/issues/105)) ([f71ab85](https://github.com/NeitsabLc/campement/commit/f71ab8512e2f7cea2e827e709d364b89b25a0b08))

## [1.0.21](https://github.com/NeitsabLc/campement/compare/v1.0.20...v1.0.21) (2026-11-15)


### Corrections

* **security:** passer l'image PostgreSQL en 18.7 ([#100](https://github.com/NeitsabLc/campement/issues/100)) ([22145f2](https://github.com/NeitsabLc/campement/commit/22145f229f85ea98f00fc849c0911f4359f94302))


### Documentation

* **agents:** aligner la consigne de fusion des PR sur la consigne globale ([#98](https://github.com/NeitsabLc/campement/issues/98)) ([1e4b020](https://github.com/NeitsabLc/campement/commit/1e4b0200bc17da6b15ecf1df957553f8ef7a5456))

## [1.0.20](https://github.com/NeitsabLc/campement/compare/v1.0.19...v1.0.20) (2026-11-12)


### Corrections

* **stocks:** fournir le référentiel des origines de mouvement hors données de développement ([#96](https://github.com/NeitsabLc/campement/issues/96)) ([6cd2025](https://github.com/NeitsabLc/campement/commit/6cd202516819300ccb7a927b1c389c66b5d92858))

## [1.0.19](https://github.com/NeitsabLc/campement/compare/v1.0.18...v1.0.19) (2026-11-12)


### Dépendances

* **deps:** bump doctrine/collections from 2.6.0 to 3.1.0 in /app ([#83](https://github.com/NeitsabLc/campement/issues/83)) ([36dabec](https://github.com/NeitsabLc/campement/commit/36dabec50a09bf4d48c680a19088b0749e5e3595))
* **deps:** bump doctrine/doctrine-bundle from 3.3.2 to 3.3.4 in /app ([#84](https://github.com/NeitsabLc/campement/issues/84)) ([3665a56](https://github.com/NeitsabLc/campement/commit/3665a5693f491a4a66c64088676e96ca4a270447))
* **deps:** bump doctrine/orm from 3.7.5 to 3.7.6 in /app ([#82](https://github.com/NeitsabLc/campement/issues/82)) ([e386d78](https://github.com/NeitsabLc/campement/commit/e386d78b23810c5d369a60016986e380482b16c6))
* **deps:** bump easycorp/easyadmin-bundle from 5.7.0 to 5.9.0 in /app ([#92](https://github.com/NeitsabLc/campement/issues/92)) ([cb71e8e](https://github.com/NeitsabLc/campement/commit/cb71e8eb9861ecf31f98810caddea1e56f942f32))
* **deps:** bump the actions-github group across 1 directory with 2 updates ([#90](https://github.com/NeitsabLc/campement/issues/90)) ([8951ebb](https://github.com/NeitsabLc/campement/commit/8951ebb453dac42c687367ec8a4fe989af02b89b))

## [1.0.18](https://github.com/NeitsabLc/campement/compare/v1.0.17...v1.0.18) (2026-11-10)


### Corrections

* **security:** mise à jour corrective des composants Symfony 8.1 ([#86](https://github.com/NeitsabLc/campement/issues/86)) ([b09f0e5](https://github.com/NeitsabLc/campement/commit/b09f0e558deb86b10a6ca3a5aa804b43db20ee09))

## [1.0.17](https://github.com/NeitsabLc/campement/compare/v1.0.16...v1.0.17) (2026-11-03)


### Corrections

* **security:** passer l'image PostgreSQL en 18.6 ([#80](https://github.com/NeitsabLc/campement/issues/80)) ([111debd](https://github.com/NeitsabLc/campement/commit/111debd10521db1312f39ee9bc88dd84255ae2ac))


### Dépendances

* **deps:** bump the symfony group in /app with 8 updates ([#75](https://github.com/NeitsabLc/campement/issues/75)) ([c759de6](https://github.com/NeitsabLc/campement/commit/c759de69c8c37530c1d7c72361cb197fee6a4cab))


### Documentation

* aligner les fichiers de contexte sur les gabarits communs ([#79](https://github.com/NeitsabLc/campement/issues/79)) ([91e60ef](https://github.com/NeitsabLc/campement/commit/91e60ef6de9ce9e2ab4440c1c378a6bc3feb7483))
* partager les consignes des assistants et le contexte du projet ([#72](https://github.com/NeitsabLc/campement/issues/72)) ([bbf6406](https://github.com/NeitsabLc/campement/commit/bbf6406f4a63dd2e953e6e715fd4d60dcfae5c10))
* structurer AGENTS.md, architecture, infra et design system ([#74](https://github.com/NeitsabLc/campement/issues/74)) ([81311be](https://github.com/NeitsabLc/campement/commit/81311be0b3e9f11456bef39688c8863ada2fe757))

## [1.0.16](https://github.com/NeitsabLc/campement/compare/v1.0.15...v1.0.16) (2026-10-21)


### Corrections

* **deps:** corriger les mises à jour Symfony et les contrôles Dependabot ([#68](https://github.com/NeitsabLc/campement/issues/68)) ([99a45a7](https://github.com/NeitsabLc/campement/commit/99a45a7c4afa1d71827542cab746616088be909a))
* **security:** préparer les images PHP 8.4.27 ([#71](https://github.com/NeitsabLc/campement/issues/71)) ([b42abeb](https://github.com/NeitsabLc/campement/commit/b42abeb13cf902f2d61668770942f9af84a06bb3))


### Dépendances

* **deps:** bump easycorp/easyadmin-bundle from 5.6.1 to 5.7.0 in /app ([#60](https://github.com/NeitsabLc/campement/issues/60)) ([a1e4c22](https://github.com/NeitsabLc/campement/commit/a1e4c22db81b4ba8341ae5b41e85062df3bed83e))
* **deps:** bump github/codeql-action/upload-sarif ([#70](https://github.com/NeitsabLc/campement/issues/70)) ([03cd9c5](https://github.com/NeitsabLc/campement/commit/03cd9c59180ce5b570f0b7e70ff62f2f8e6a41dc))
* **deps:** bump the symfony group across 1 directory with 4 updates ([#69](https://github.com/NeitsabLc/campement/issues/69)) ([fc1aaf9](https://github.com/NeitsabLc/campement/commit/fc1aaf9c223db7ef6149df8b52bee8e6e547d120))
* **deps:** bump twig/extra-bundle from 3.24.0 to 3.29.0 in /app ([#58](https://github.com/NeitsabLc/campement/issues/58)) ([eb914aa](https://github.com/NeitsabLc/campement/commit/eb914aab0535865d497ab11292a7fd20f493d243))

## [1.0.15](https://github.com/NeitsabLc/campement/compare/v1.0.14...v1.0.15) (2026-09-30)

### Corrections

* préserver les mouvements lors de la suppression des comptes ([#53](https://github.com/NeitsabLc/campement/issues/53)) ([079b979](https://github.com/NeitsabLc/campement/commit/079b97962fc7e6b5dc40b73840f364015944170b))

### Refactorisation

* mutualiser le rendu des PDF ([#51](https://github.com/NeitsabLc/campement/issues/51)) ([dddc6ec](https://github.com/NeitsabLc/campement/commit/dddc6ec0d5f26dd52499bc7432092b005da58166))

### Documentation

* formaliser la revue par le mainteneur unique ([#49](https://github.com/NeitsabLc/campement/issues/49)) ([24abd84](https://github.com/NeitsabLc/campement/commit/24abd84a855d73936e89a474f00e0e66e7e18837))

## [1.0.14](https://github.com/NeitsabLc/campement/compare/v1.0.13...v1.0.14) (2026-09-28)

### Corrections

* **deps:** isoler la mise à jour EasyAdmin ([#37](https://github.com/NeitsabLc/campement/issues/37)) ([2d97b27](https://github.com/NeitsabLc/campement/commit/2d97b27ed7d47f733d2d3e952deba21d9dede3fe))
* **release:** restaurer la génération du changelog ([#46](https://github.com/NeitsabLc/campement/issues/46)) ([02711cc](https://github.com/NeitsabLc/campement/commit/02711ccd641f924f29132c6cdfe2130b91b4933d))
* **rgpd:** garantir l'anonymisation malgré une panne SMTP ([#45](https://github.com/NeitsabLc/campement/issues/45)) ([2e222e1](https://github.com/NeitsabLc/campement/commit/2e222e103913d6525de7d5900c8aa188a4c89bb6))

### Dépendances

* **deps-dev:** bump conventional-changelog-conventionalcommits ([#42](https://github.com/NeitsabLc/campement/issues/42)) ([c3b581b](https://github.com/NeitsabLc/campement/commit/c3b581b2b5cbc345144b6b8d974a96fb48420117))
* **deps-dev:** bump friendsofphp/php-cs-fixer in /app ([#44](https://github.com/NeitsabLc/campement/issues/44)) ([27569fa](https://github.com/NeitsabLc/campement/commit/27569fa8d46c27a12b0750fe696115e6210a5347))
* **deps-dev:** bump the tests-navigateur group across 1 directory with 2 updates ([#31](https://github.com/NeitsabLc/campement/issues/31)) ([33814cc](https://github.com/NeitsabLc/campement/commit/33814cc8c363d622687a5e103d629b796a1392c6))
* **deps:** bump doctrine/doctrine-bundle from 3.3.1 to 3.3.2 in /app ([#34](https://github.com/NeitsabLc/campement/issues/34)) ([521be19](https://github.com/NeitsabLc/campement/commit/521be19e2cfa4a6c731931d24cda034c94502820))
* **deps:** bump doctrine/orm from 3.6.8 to 3.7.2 in /app ([#43](https://github.com/NeitsabLc/campement/issues/43)) ([6c3dcb2](https://github.com/NeitsabLc/campement/commit/6c3dcb2789f654f4cb6c54d218b64be267f40e86))
* **deps:** bump the actions-github group across 1 directory with 2 updates ([#38](https://github.com/NeitsabLc/campement/issues/38)) ([a62977c](https://github.com/NeitsabLc/campement/commit/a62977cac3f6f2c0c4a9dda024530d57faabaf74))
* **deps:** bump the symfony group across 1 directory with 17 updates ([#40](https://github.com/NeitsabLc/campement/issues/40)) ([beebcee](https://github.com/NeitsabLc/campement/commit/beebceea551e485c7c9790a1046af8815b0edcc7))

## [1.0.13](https://github.com/NeitsabLc/campement/compare/v1.0.12...v1.0.13) (2026-09-10)

### Corrections

* **ci:** cibler le fichier portant la version ([9bbbed2](https://github.com/NeitsabLc/campement/commit/9bbbed24b1c1cab97bb14751f42e5cef5af54e69))
* **ci:** faire passer les releases par une merge request ([585d1aa](https://github.com/NeitsabLc/campement/commit/585d1aa34c4da4eb4e1f76cc77da106cc941dc3a))
* **ci:** supporter les tests avec Docker-in-Docker ([310312a](https://github.com/NeitsabLc/campement/commit/310312acbf6d4beb61db122f569fc38d3eefeb88))

### Performances

* **ci:** reduce local runner workload ([2fadb9e](https://github.com/NeitsabLc/campement/commit/2fadb9e28c53ab86405c4d9393739ebebb7f2f70))

## [1.0.12](https://github.com/NeitsabLc/campement/compare/v1.0.11...v1.0.12) (2026-09-10)

### Corrections

* **ci:** aligner Cosign sur la version des serveurs ([7236962](https://github.com/NeitsabLc/campement/commit/7236962ffac75ab1b67cbf9adc44acf845ef148d))

## [1.0.11](https://github.com/NeitsabLc/campement/compare/v1.0.10...v1.0.11) (2026-09-10)

### Corrections

* **ci:** utiliser un hôte HTTP autorisé dans les smoke tests ([966de14](https://github.com/NeitsabLc/campement/commit/966de14e9d66141482d8c1afe14484cfbc36ab79))

## [1.0.10](https://github.com/NeitsabLc/campement/compare/v1.0.9...v1.0.10) (2026-09-10)

### Corrections

* **ci:** joindre le service DinD pendant les smoke tests ([3e3d05a](https://github.com/NeitsabLc/campement/commit/3e3d05a86fa8f887c86d1ad9b902b8fbae9a94be))

## [1.0.9](https://github.com/NeitsabLc/campement/compare/v1.0.8...v1.0.9) (2026-09-09)

### Corrections

* **ci:** partager les fichiers temporaires avec DinD ([fc1ea75](https://github.com/NeitsabLc/campement/commit/fc1ea7539a288fff8435ee22f26911534b3b1ac6))

## [1.0.8](https://github.com/NeitsabLc/campement/compare/v1.0.7...v1.0.8) (2026-09-09)

### Corrections

* **ci:** créer un contexte TLS pour Buildx ([aef6044](https://github.com/NeitsabLc/campement/commit/aef6044e0a47425f3ccbe57ea60b3d3571725d81))
