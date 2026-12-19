# Zooland — application web de gestion de zoo

## Essayer la démonstration

[Ouvrir la démonstration interactive de Zooland](https://mohamed-said-goubrid.github.io/zooland-gestion-zoo/)

La démonstration s’utilise directement dans le navigateur. Elle propose une adaptation en JavaScript avec des données fictives pour explorer les animaux, les soins et les parrainages. Les changements restent dans la session du navigateur. Le code PHP et le schéma SQL du projet universitaire restent disponibles ci-dessous.


Projet universitaire réalisé en binôme autour d’une application PHP et SQL destinée au suivi des activités d’un zoo. Ce dépôt présente une sélection de pages et le schéma relationnel.

## Besoin et fonctionnalités

L’application organise plusieurs activités métier.

- Consulter les animaux, leurs particularités et leurs informations de suivi.
- Présenter les soins et l’alimentation associés aux animaux.
- Consulter des informations sur le personnel et les affectations.
- Suivre les réparations et les données de chiffre d’affaires des boutiques.
- Présenter les fonctionnalités de parrainage et les recherches disponibles.

## Organisation

| Élément | Contenu |
| --- | --- |
| `public_html/` | Pages PHP et feuille de style présentées |
| `public_html/includes/layout.php` | Structure commune des pages |
| `public_html/assets/` | Mise en forme et illustrations de l’interface |
| `sql/creation_table.sql` | Définition des tables et relations |

Le schéma couvre notamment les espèces, les animaux, les enclos, les soins, la nourriture, le personnel et les parrainages.

## Lecture du projet

Les pages de consultation et les formulaires illustrent la circulation des données entre l’interface et le modèle relationnel. Le schéma SQL permet de comprendre les liens entre les entités métier.

## Portée de la version publique

Ce dépôt contient des extraits de l’application. Les illustrations du projet sont présentes dans `public_html/assets/`. Certains composants nécessaires au lancement et les données de démonstration ne sont pas inclus. La version publique ne peut donc pas être exécutée seule. Les fichiers originaux du projet sont conservés dans le dépôt privé.

## Aperçu des illustrations

![Illustration de la page d’accueil](./public_html/assets/home-hero.png)

Les [illustrations](./public_html/assets/) accompagnent les pages consacrées aux animaux, aux soins, au parrainage et au suivi des activités.

## Rapport de base de données

Le [rapport du projet](./docs/rapport-zooland.pdf) présente le modèle conceptuel, le schéma relationnel, le dictionnaire des données et des exemples de requêtes. Les numéros étudiants sont masqués sur la couverture de la copie publique.

## Compétences mobilisées

PHP · SQL · HTML · CSS · Modélisation relationnelle · Développement web
