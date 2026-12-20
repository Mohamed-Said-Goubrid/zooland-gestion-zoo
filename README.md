# Zooland

![Illustration du zoo](./docs/images/Nature.jpeg)

Dans ce projet en binôme, nous avons travaillé sur une application web de gestion de zoo avec PHP et SQL. Le sujet couvre le suivi des animaux et plusieurs activités du zoo.

## Essayer la démo

[**Ouvrir Zooland dans le navigateur**](https://mohamed-said-goubrid.github.io/zooland-gestion-zoo/)

La démonstration charge PHP et une base SQLite dans le navigateur. Au premier lancement, le moteur PHP représente environ 20 Mo.

On peut consulter les fiches des animaux, gérer les soins et la nourriture, parcourir les enclos, les réparations, les boutiques et les parrainages. Les données utilisées sont fictives. Les modifications restent dans le navigateur et le bouton de réinitialisation remet les données de départ.

La démonstration reprend les principales fonctionnalités du projet. Elle utilise SQLite pour fonctionner dans le navigateur. L’application universitaire d’origine utilise Oracle.

## Ce qu’on trouve dans le projet

- Des pages pour consulter les animaux, leurs soins et leur alimentation.
- Des pages sur le personnel, les affectations et les réparations.
- Le suivi des parrainages et du chiffre d’affaires des boutiques.
- Le schéma SQL des tables et de leurs relations.

## Fichiers du dépôt

- `public_html/` contient les pages PHP publiées, leur mise en forme et les illustrations.
- [`sql/creation_table.sql`](./sql/creation_table.sql) crée les tables et leurs relations.
- [`sql/requetes.sql`](./sql/requetes.sql) regroupe les requêtes du projet.
- [`sql/insertion.sql`](./sql/insertion.sql) ajoute les données fictives du zoo.
- [`sql/Supression_tables.sql`](./sql/Supression_tables.sql) contient les commandes de suppression des tables.
- [`sql/drop.sql`](./sql/drop.sql) est une copie de ce dernier fichier, sous le nom utilisé dans l’archive web.
- [Le rapport](./docs/rapport-zooland.pdf) présente le modèle conceptuel, le modèle relationnel, le dictionnaire des données et des exemples de requêtes.

Les numéros étudiants sont masqués sur la couverture du rapport public.

Le dossier `docs/` contient la démonstration et son code PHP dans `docs/live/`. La [procédure de reconstruction](./demo-runtime/README.md) explique comment la lancer et reconstruire le moteur.

Le dépôt public contient aussi une partie de l’application PHP d’origine dans `public_html/`. Les autres fichiers de cette version restent dans le dépôt privé.
