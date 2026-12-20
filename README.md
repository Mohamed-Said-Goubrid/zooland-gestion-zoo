# Zooland

![Illustration du zoo](./docs/images/Nature.jpeg)

## Le projet

Nous avons réalisé en binôme une application web de gestion de zoo. Le projet relie des pages PHP à une base de données relationnelle Oracle. L’objectif est de retrouver les informations sur les animaux et de suivre les activités du zoo au fil du temps.

## Ce qu’on peut consulter et gérer

- **Animaux et habitats** — retrouver un animal, son espèce et son enclos, puis consulter les zones et les compatibilités.
- **Soins et nourriture** — suivre les soins et les doses de nourriture associés aux animaux.
- **Personnel et réparations** — consulter les affectations et suivre les réparations des enclos.
- **Boutiques et visiteurs** — consulter les recettes des boutiques et les parrainages proposés aux visiteurs.
- **Familles** — retrouver les liens de parenté entre animaux.

## Exemple de parcours

Depuis la liste des animaux, on peut ouvrir une fiche pour consulter ses soins, son alimentation et ses liens familiaux. Dans la démonstration, on peut aussi modifier des données puis revenir aux valeurs de départ.

## La base de données

Les tables relient notamment les animaux aux espèces et aux enclos, ainsi que les soins et les repas aux animaux. Le rapport présente la modélisation de la base et des exemples de requêtes.

## Essayer la démonstration

[Ouvrir Zooland dans le navigateur](https://mohamed-said-goubrid.github.io/zooland-gestion-zoo/)

Au premier chargement, la page télécharge le moteur PHP. La démonstration utilise SQLite et des données fictives dans le navigateur. Les changements restent dans la copie locale du visiteur. Le bouton de réinitialisation remet les données de départ.

## Fichiers du dépôt

- `public_html/` contient une partie des pages PHP d’origine, leur mise en forme et les illustrations.
- [Création des tables](./sql/creation_table.sql) et [insertion des données](./sql/insertion.sql) décrivent la structure et les données de départ.
- [Requêtes](./sql/requetes.sql) rassemble les requêtes du projet.
- [Suppression des tables](./sql/Supression_tables.sql) et [copie sous le nom drop.sql](./sql/drop.sql) sont conservées dans le dossier SQL.
- [Rapport](./docs/rapport-zooland.pdf) présente le modèle conceptuel, le modèle relationnel, le dictionnaire des données et des exemples de requêtes.
- `docs/` contient la démonstration. Le code PHP de celle-ci se trouve dans `docs/live/` et l’interface dans `docs/app.js`.

Les numéros étudiants sont masqués sur la couverture du rapport public. Le site universitaire d’origine utilise Oracle et ses autres fichiers PHP restent dans le dépôt privé.

## Ouvrir la démonstration en local

Depuis la racine du dépôt

```sh
python -m http.server 8000 --directory docs
```

Ouvrir `http://localhost:8000`. La [procédure de reconstruction](./demo-runtime/README.md) décrit les étapes pour reconstruire les fichiers de la démonstration.
