# Démonstration PHP de Zooland

La page GitHub Pages charge PHP dans un worker du navigateur. Les données sont dans une base SQLite locale à la démonstration. Chaque visiteur peut modifier sa copie et revenir aux données de départ.

## Recréer les fichiers de la démonstration

Depuis `demo-runtime/`, avec Node.js et npm installés

```sh
npm install
npm run build
```

Le script écrit le moteur dans `docs/live/`. Pour reconstruire les données depuis les fichiers SQL du dépôt, lancer aussi `python build-seed.py`.

## Ouvrir la page en local

Depuis la racine du dépôt

```sh
python -m http.server 8000 --directory docs
```

Ouvrir ensuite http://localhost:8000. Le premier chargement télécharge le moteur PHP. Le code de la démonstration se trouve dans `docs/live/api.php`, `docs/live/catalog.json` et `docs/app.js`.

La démonstration utilise SQLite et des données fictives. L’application universitaire d’origine utilise Oracle.
