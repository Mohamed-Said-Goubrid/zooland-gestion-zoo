# Zooland

Dans ce projet en binôme, nous avons travaillé sur une application web de gestion de zoo avec PHP et SQL. Le sujet couvre le suivi des animaux et plusieurs activités du zoo.

## Essayer la démo

[**Ouvrir Zooland dans le navigateur**](https://mohamed-said-goubrid.github.io/zooland-gestion-zoo/)

La démo reprend quelques fonctions en JavaScript avec des données fictives. On peut rechercher, ajouter ou modifier un animal, ajouter un soin ou un parrainage, puis recommencer. Les changements disparaissent quand on recharge la page.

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

Le dépôt public contient une partie de l’application PHP. Certains fichiers de l’application restent dans le dépôt privé. Les pages publiées ne suffisent pas encore à lancer l’application complète.
