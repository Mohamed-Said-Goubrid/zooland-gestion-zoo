-- Afficher les visiteurs ayant parrainé au moins un animal :
SELECT DISTINCT v.nom_visiteur, v.prenom_visiteur
FROM Visiteurs v
JOIN Parraine p
ON v.id_visiteur = p.id_visiteur;

-- Afficher les identifiants des animaux qui sont soit parrainés, soit ayant reçu au moins un soin :
(SELECT id_animal
FROM Parraine)
UNION
(SELECT id_animal
FROM soin) ;

-- Afficher les zones qui contiennent à la fois un enclos et une boutique :
(SELECT id_zone
FROM Enclos)
INTERSECT
(SELECT id_zone
FROM Boutique);

-- Calculer le chiffre d’affaires annuel global : 
SELECT TO_CHAR(date_, 'YYYY') AS annee,
SUM(montant) AS ca_annuel
FROM Chiffre_affaire
GROUP BY TO_CHAR(date_, 'YYYY')
ORDER BY annee;

-- Afficher le nombre de personnels affectés à chaque zone : 
SELECT id_zone,
COUNT(id_personnel) AS nb_personnels
FROM sont_affectes
GROUP BY id_zone;

-- Afficher le nombre de fonctions différentes occupées par chaque employé :
SELECT id_personnel,
COUNT(DISTINCT id_fonct) AS nb_fonctions
FROM Occupe
GROUP BY id_personnel;

-- Afficher les zones ayant plus de deux personnels affectés : 
SELECT id_zone
FROM sont_affectes
GROUP BY id_zone
HAVING COUNT(id_personnel) > 2;


-- Afficher les visiteurs ayant parrainé plus d’un animal différent : 
SELECT id_visiteur
FROM Parraine
GROUP BY id_visiteur
HAVING COUNT(DISTINCT id_animal) > 1;


-- Afficher l’historique des fonctions occupées par chaque employé avec les dates de début et de fin :
SELECT p.id_personnel,
p.nom_pers,
p.prenom_pers,
f.type,
o.date_debut,
o.date_fin
FROM Personnels p
JOIN Occupe o
ON p.id_personnel = o.id_personnel
JOIN Fonction f
ON o.id_fonct = f.id_fonct
ORDER BY p.id_personnel, o.date_debut;


-- Afficher, pour chaque espèce, le nombre d’animaux et le poids moyen des animaux : 
SELECT e.id_esp,
e.nom_usuel,
COUNT(a.id_animal) AS nb_animaux,
AVG(a.poids) AS poids_moyen
FROM Espece e
JOIN Animal a
ON e.id_esp = a.id_esp
GROUP BY e.id_esp, e.nom_usuel;


-- Afficher les espèces dont le poids moyen des animaux est supérieur à 150 kg : 
SELECT e.id_esp,
e.nom_usuel,
AVG(a.poids) AS poids_moyen
FROM Espece e
JOIN Animal a
ON e.id_esp = a.id_esp
GROUP BY e.id_esp, e.nom_usuel
HAVING AVG(a.poids) > 150;


-- Calculer le chiffre d’affaires mensuel de chaque boutique :
SELECT b.id_boutique,
b.nom_boutique,
TO_CHAR(c.date_, 'YYYY-MM') AS mois,
SUM(c.montant) AS ca_mensuel
FROM Boutique b
JOIN Chiffre_affaire c
ON b.id_boutique = c.id_boutique
GROUP BY b.id_boutique,
b.nom_boutique,
TO_CHAR(c.date_, 'YYYY-MM')
ORDER BY b.id_boutique, mois;


-- Afficher les animaux qui n’ont reçu aucun soin :
(SELECT id_animal, nom_an
FROM Animal)
MINUS
(SELECT a.id_animal, a.nom_an
FROM Animal a
JOIN soin s
ON a.id_animal = s.id_animal);


-- Afficher tous les enclos et les réparations associées, y compris les enclos n’ayant jamais eu de réparation:
SELECT e.id_enclos, e.latitude, e.longitude, r.id_repara, r.date_reparat,r.nature_reparat
FROM Enclos e
LEFT JOIN Reparation r
ON e.id_enclos = r.id_enclos
ORDER BY e.id_enclos;


-- Afficher les animaux ayant reçu des soins mais pas de nourriture le 12 janvier 2025 :
(SELECT id_animal
FROM soin
WHERE date_soin = TO_DATE('12-01-2025','DD-MM-YYYY') )
MINUS
(SELECT id_animal
FROM Nourriture
WHERE date_nour = TO_DATE('12-01-2025','DD-MM-YYYY') ) ; 


-- 16)	 Afficher les boutiques dont le chiffre d’affaires total dépasse 20 000 : 
SELECT id_boutique,
SUM(montant) AS ca_total
FROM Chiffre_affaire
GROUP BY id_boutique
HAVING SUM(montant) > 20000;


-- Afficher les espèces qui ne sont compatibles avec aucune autre espèce :
( SELECT id_esp
FROM Espece )
MINUS (
( SELECT id_esp
FROM Cohabiter )
UNION
( SELECT id_esp_1
FROM Cohabiter )
);


-- Afficher pour chaque soin le personnel ayant effectué le soin :
SELECT s.id_soin,
s.date_soin,
a.id_animal,
NVL(r.id_personnel_remplacant, a.id_personnel_occup) AS id_personnel_soigneur
FROM soin s
JOIN Animal a ON s.id_animal = a.id_animal
LEFT JOIN remplacer_soigneur r
ON r.id_personnel_remplace = a.id_personnel_occup
AND r.date_rempl = s.date_soin;


-- Afficher les enclos qui possèdent toutes les particularités enregistrées :
SELECT p.id_enclos
FROM possede p
GROUP BY p.id_enclos
HAVING COUNT(DISTINCT p.id_particu) =
(
SELECT COUNT(*)
FROM Particularites
);


-- Afficher les espèces compatibles avec toutes les autres espèces : 
SELECT x.id_esp
FROM (
SELECT id_esp, id_esp_1
FROM Cohabiter
UNION
SELECT id_esp_1, id_esp
FROM Cohabiter
) x
GROUP BY x.id_esp
HAVING COUNT(DISTINCT x.id_esp_1) = (
SELECT COUNT(*) - 1
FROM Espece
);



