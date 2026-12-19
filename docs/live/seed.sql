-- Copie de démonstration adaptée à SQLite.
BEGIN;


CREATE TABLE Espece(
   id_esp VARCHAR(20),
   nom_latin VARCHAR(50) NOT NULL,
   nom_usuel VARCHAR(50) NOT NULL,
   menace CHAR(1),
   PRIMARY KEY(id_esp)
);


CREATE TABLE zone(
   id_zone VARCHAR(20),
   type VARCHAR(50) NOT NULL,
   PRIMARY KEY(id_zone)
);


CREATE TABLE Visiteurs(
   id_visiteur VARCHAR(50),
   nom_visiteur VARCHAR(50) NOT NULL,
   prenom_visiteur VARCHAR(50) NOT NULL,
   contact_ VARCHAR(50),
   PRIMARY KEY(id_visiteur)
);


CREATE TABLE Particularites(
   id_particu VARCHAR(50),
   type_particular VARCHAR(50) NOT NULL,
   PRIMARY KEY(id_particu)
);


CREATE TABLE Niveau_contribution(
   id_niv VARCHAR(20),
   type_niv VARCHAR(50) NOT NULL,
   PRIMARY KEY(id_niv)
);


CREATE TABLE Prestation(
   id_prestation VARCHAR(50),
   type_presta VARCHAR(50) NOT NULL,
   PRIMARY KEY(id_prestation)
);


CREATE TABLE Personnels(
   id_personnel VARCHAR(50),
   nom_pers VARCHAR(50) NOT NULL,
   prenom_pers VARCHAR(50) NOT NULL,
   mdps_hash VARCHAR(255) NOT NULL,
   salaire NUMBER(10,2) NOT NULL,
   date_entr DATE NOT NULL,
   id_soign_chef VARCHAR(50),
   PRIMARY KEY(id_personnel),
   FOREIGN KEY(id_soign_chef) REFERENCES Personnels(id_personnel)
);


CREATE TABLE Fonction(
   id_fonct VARCHAR(50),
   type VARCHAR(50) NOT NULL ,
   PRIMARY KEY(id_fonct)
);


CREATE TABLE Boutique(
   id_boutique VARCHAR(50),
   type_boutique VARCHAR(50) NOT NULL,
   nom_boutique VARCHAR(50) NOT NULL,
   id_zone VARCHAR(20) NOT NULL,
   PRIMARY KEY(id_boutique),
   FOREIGN KEY(id_zone) REFERENCES zone(id_zone)
);


CREATE TABLE Organisme_externe(
   id_organisme VARCHAR(50),
   adresse VARCHAR(50) NOT NULL,
   contact VARCHAR(50),
   PRIMARY KEY(id_organisme)
);


CREATE TABLE animal_externe(
   id_anim_externe VARCHAR(50),
   zoo VARCHAR(50) ,
   pays VARCHAR(50),
   PRIMARY KEY(id_anim_externe)
);


CREATE TABLE Enclos(
   id_enclos VARCHAR(50),
   latitude NUMBER NOT NULL,
   longitude NUMBER NOT NULL,
   surface NUMBER,
   id_zone VARCHAR(20) NOT NULL,
   PRIMARY KEY(id_enclos),
   FOREIGN KEY(id_zone) REFERENCES zone(id_zone)
);






CREATE TABLE Reparation(
   id_repara VARCHAR(50),
   date_reparat DATE NOT NULL ,
   nature_reparat VARCHAR(50) NOT NULL,
   id_organisme VARCHAR(50) NOT NULL,
   id_enclos VARCHAR(50) NOT NULL,
   id_personnel VARCHAR(50),
   PRIMARY KEY(id_repara),
   FOREIGN KEY(id_organisme) REFERENCES Organisme_externe(id_organisme),
   FOREIGN KEY(id_enclos) REFERENCES Enclos(id_enclos),
   FOREIGN KEY(id_personnel) REFERENCES Personnels(id_personnel)
);


CREATE TABLE Animal(
   id_animal VARCHAR(50),
   nom_an VARCHAR(50) NOT NULL,
   date_naiss DATE NOT NULL,
   regime_alimen VARCHAR(50) NOT NULL,
   poids NUMBER NOT NULL,
   id_personnel_occup VARCHAR(50) NOT NULL,
   id_enclos VARCHAR(50) NOT NULL,
   id_esp VARCHAR(20) NOT NULL,
   PRIMARY KEY(id_animal),
   FOREIGN KEY(id_personnel_occup) REFERENCES Personnels(id_personnel),
   FOREIGN KEY(id_enclos) REFERENCES Enclos(id_enclos),
   FOREIGN KEY(id_esp) REFERENCES Espece(id_esp)
);


CREATE TABLE soin(
   id_soin VARCHAR(50),
   dose_js VARCHAR(50) NOT NULL ,
   nature_soin VARCHAR(50) NOT NULL ,
   date_soin DATE NOT NULL,
   id_animal VARCHAR(50) NOT NULL,
   PRIMARY KEY(id_soin),
   FOREIGN KEY(id_animal) REFERENCES Animal(id_animal)
);




CREATE TABLE Nourriture(
   id_nourr VARCHAR(50),
   dose_journ VARCHAR(50) NOT NULL,
   date_nour DATE NOT NULL,
   id_animal VARCHAR(50) NOT NULL,
   PRIMARY KEY(id_nourr),
   FOREIGN KEY(id_animal) REFERENCES Animal(id_animal)
);


CREATE TABLE Cohabiter(
   id_esp VARCHAR(20),
   id_esp_1 VARCHAR(20),
   PRIMARY KEY(id_esp, id_esp_1),
   FOREIGN KEY(id_esp) REFERENCES Espece(id_esp),
   FOREIGN KEY(id_esp_1) REFERENCES Espece(id_esp)
);


CREATE TABLE Parent_de(
   id_enfant VARCHAR(50),
   id_parent VARCHAR(50),
   genre_parent VARCHAR(50) NOT NULL ,
   PRIMARY KEY(id_enfant, id_parent),
   FOREIGN KEY(id_enfant) REFERENCES Animal(id_animal),
   FOREIGN KEY(id_parent) REFERENCES Animal(id_animal)
);


CREATE TABLE possede(
   id_enclos VARCHAR(50),
   id_particu VARCHAR(50),
   PRIMARY KEY(id_enclos, id_particu),
   FOREIGN KEY(id_enclos) REFERENCES Enclos(id_enclos),
   FOREIGN KEY(id_particu) REFERENCES Particularites(id_particu)
);


CREATE TABLE Parraine(
   id_animal VARCHAR(50),
   id_visiteur VARCHAR(50),
   id_niv VARCHAR(20),
   date_par DATE,
   montant_par NUMBER(10,2) NOT NULL ,
   PRIMARY KEY(id_animal, id_visiteur, id_niv, date_par),
   FOREIGN KEY(id_animal) REFERENCES Animal(id_animal),
   FOREIGN KEY(id_visiteur) REFERENCES Visiteurs(id_visiteur),
   FOREIGN KEY(id_niv) REFERENCES Niveau_contribution(id_niv)
);


CREATE TABLE a_acces(
   id_niv VARCHAR(20),
   id_prestation VARCHAR(50),
   PRIMARY KEY(id_niv, id_prestation),
   FOREIGN KEY(id_niv) REFERENCES Niveau_contribution(id_niv),
   FOREIGN KEY(id_prestation) REFERENCES Prestation(id_prestation)
);


CREATE TABLE Occupe(
   id_personnel VARCHAR(50),
   id_fonct VARCHAR(50),
   date_debut DATE,
   date_fin DATE,
   PRIMARY KEY(id_personnel, id_fonct, date_debut),
   FOREIGN KEY(id_personnel) REFERENCES Personnels(id_personnel),
   FOREIGN KEY(id_fonct) REFERENCES Fonction(id_fonct)
);


CREATE TABLE Travailler(
   id_personnel VARCHAR(50),
   id_boutique VARCHAR(50),
   responsable CHAR(1) NOT NULL,
   PRIMARY KEY(id_personnel, id_boutique),
   FOREIGN KEY(id_personnel) REFERENCES Personnels(id_personnel),
   FOREIGN KEY(id_boutique) REFERENCES Boutique(id_boutique)
);


CREATE TABLE Chiffre_affaire(
   id_boutique VARCHAR(50),
   date_ DATE,
   montant NUMBER(10,2) NOT NULL ,
   PRIMARY KEY(id_boutique, date_),
   FOREIGN KEY(id_boutique) REFERENCES Boutique(id_boutique)
);


CREATE TABLE remplacer_soigneur(
   id_personnel_remplace VARCHAR(50),
   id_personnel_remplacant VARCHAR(50),
   date_rempl DATE,
   PRIMARY KEY(id_personnel_remplace, id_personnel_remplacant, date_rempl),
   FOREIGN KEY(id_personnel_remplace) REFERENCES Personnels(id_personnel),
   FOREIGN KEY(id_personnel_remplacant) REFERENCES Personnels(id_personnel)
);


CREATE TABLE sont_affectes(
   id_zone VARCHAR(20),
   id_personnel VARCHAR(50),
   PRIMARY KEY(id_zone, id_personnel),
   FOREIGN KEY(id_zone) REFERENCES zone(id_zone),
   FOREIGN KEY(id_personnel) REFERENCES Personnels(id_personnel)
);


CREATE TABLE Specialiste(
   id_esp VARCHAR(20),
   id_personnel VARCHAR(50),
   PRIMARY KEY(id_esp, id_personnel),
   FOREIGN KEY(id_esp) REFERENCES Espece(id_esp),
   FOREIGN KEY(id_personnel) REFERENCES Personnels(id_personnel)
);


CREATE TABLE parent_externe(
   id_enfant VARCHAR(50),
   id_parent VARCHAR(50),
   genre_parent VARCHAR(50) NOT NULL,
   PRIMARY KEY(id_enfant, id_parent),
   FOREIGN KEY(id_enfant) REFERENCES Animal(id_animal),
   FOREIGN KEY(id_parent) REFERENCES animal_externe(id_anim_externe)
);
COMMIT;

BEGIN;


INSERT INTO Espece VALUES ('ESP001', 'Panthera leo', 'Lion', 'O');
INSERT INTO Espece VALUES ('ESP002', 'Elephas maximus', 'Elephant d''Asie', 'O');
INSERT INTO Espece VALUES ('ESP003', 'Giraffa camelopardalis', 'Girafe', 'N');
INSERT INTO Espece VALUES ('ESP004', 'Gorilla gorilla', 'Gorille', 'O');
INSERT INTO Espece VALUES ('ESP005', 'Zebra quagga', 'Zebre', 'N');
INSERT INTO Espece VALUES ('ESP006', 'Hippopotamus amphibius', 'Hippopotame', 'N');
INSERT INTO Espece VALUES ('ESP007', 'Crocodylus niloticus', 'Crocodile du Nil', 'N');
INSERT INTO Espece VALUES ('ESP008', 'Lemur catta', 'Maki catta', 'O');
INSERT INTO Espece VALUES ('ESP009', 'Ursus arctos', 'Ours brun', 'N');

INSERT INTO zone  VALUES ('Z001', 'Savane');
INSERT INTO zone  VALUES ('Z002', 'Foret tropicale');
INSERT INTO zone  VALUES ('Z003', 'Zone aquatique');
INSERT INTO zone  VALUES ('Z004', 'Zone veterinaire');
INSERT INTO zone  VALUES ('Z005', 'Zone visiteurs');
INSERT INTO zone  VALUES ('Z006', 'Zone primates');
INSERT INTO zone VALUES ('Z007', 'Zone ours');

INSERT INTO Visiteurs (id_visiteur, nom_visiteur, prenom_visiteur, contact_) VALUES ('VIS001', 'Dupont', 'Marie', 'marie.dupont@email.com');
INSERT INTO Visiteurs (id_visiteur, nom_visiteur, prenom_visiteur, contact_) VALUES ('VIS002', 'Martin', 'Lucas', 'lucas.martin@email.com');
INSERT INTO Visiteurs (id_visiteur, nom_visiteur, prenom_visiteur, contact_) VALUES ('VIS003', 'Bernard', 'Sofia', '0611223344');
INSERT INTO Visiteurs (id_visiteur, nom_visiteur, prenom_visiteur, contact_) VALUES ('VIS004', 'Petit', 'Nora', 'nora.petit@email.com');
INSERT INTO Visiteurs (id_visiteur, nom_visiteur, prenom_visiteur, contact_) VALUES ('VIS005', 'Robert', 'Yanis', '0755443322');
INSERT INTO Visiteurs (id_visiteur, nom_visiteur, prenom_visiteur, contact_) VALUES ('VIS006', 'Lefevre', 'Camille', 'camille.lefevre@email.com');
INSERT INTO Visiteurs (id_visiteur, nom_visiteur, prenom_visiteur, contact_) VALUES ('VIS007', 'Garin', 'Mehdi', '0688776655');
INSERT INTO Visiteurs (id_visiteur, nom_visiteur, prenom_visiteur, contact_) VALUES ('VIS008', 'Lopez', 'Ines', 'ines.lopez@email.com');

INSERT INTO Particularites (id_particu, type_particular) VALUES ('PAR001', 'Point d''eau');
INSERT INTO Particularites (id_particu, type_particular) VALUES ('PAR002', 'Abri chauffe');
INSERT INTO Particularites (id_particu, type_particular) VALUES ('PAR003', 'Arbres');
INSERT INTO Particularites (id_particu, type_particular) VALUES ('PAR004', 'Rochers');
INSERT INTO Particularites (id_particu, type_particular) VALUES ('PAR005', 'Bassin');
INSERT INTO Particularites (id_particu, type_particular) VALUES ('PAR006', 'Zone ombragee');
INSERT INTO Particularites (id_particu, type_particular) VALUES ('PAR007', 'Barriere renforcee');
INSERT INTO Particularites (id_particu, type_particular) VALUES ('PAR008', 'Espace de jeu');

INSERT INTO Niveau_contribution (id_niv, type_niv) VALUES ('NIV001', 'Bronze');
INSERT INTO Niveau_contribution (id_niv, type_niv) VALUES ('NIV002', 'Argent');
INSERT INTO Niveau_contribution (id_niv, type_niv) VALUES ('NIV003', 'Or');
INSERT INTO Niveau_contribution (id_niv, type_niv) VALUES ('NIV004', 'Platine');

INSERT INTO Prestation (id_prestation, type_presta) VALUES ('PRE001', 'Entree gratuite');
INSERT INTO Prestation (id_prestation, type_presta) VALUES ('PRE002', 'Visite guidee');
INSERT INTO Prestation (id_prestation, type_presta) VALUES ('PRE003', 'Reduction boutique');
INSERT INTO Prestation (id_prestation, type_presta) VALUES ('PRE004', 'Acces VIP');
INSERT INTO Prestation (id_prestation, type_presta) VALUES ('PRE005', 'Photo souvenir offerte');
INSERT INTO Prestation (id_prestation, type_presta) VALUES ('PRE006', 'Acces aux coulisses');

INSERT INTO Personnels (id_personnel, nom_pers, prenom_pers, mdps_hash, salaire, date_entr, id_soign_chef) 
VALUES ('PER001', 'Moreau', 'Claire', 'hash_claire_001', 3200.00, '2022-01-10', NULL);
INSERT INTO Personnels (id_personnel, nom_pers, prenom_pers, mdps_hash, salaire, date_entr, id_soign_chef) 
VALUES ('PER002', 'Lemoine', 'Hugo', 'hash_hugo_002', 3100.00, '2023-03-15', NULL);
INSERT INTO Personnels (id_personnel, nom_pers, prenom_pers, mdps_hash, salaire, date_entr, id_soign_chef) 
VALUES ('PER003', 'Garcia', 'Emma', 'hash_emma_003', 2200.00, '2023-06-01', 'PER001');
INSERT INTO Personnels (id_personnel, nom_pers, prenom_pers, mdps_hash, salaire, date_entr, id_soign_chef) 
VALUES ('PER004', 'Faure', 'Adam', 'hash_adam_004', 2000.00, '2024-01-12', 'PER001');
INSERT INTO Personnels (id_personnel, nom_pers, prenom_pers, mdps_hash, salaire, date_entr, id_soign_chef) 
VALUES ('PER005', 'Roux', 'Lina', 'hash_lina_005', 1900.00, '2024-02-20', 'PER001');
INSERT INTO Personnels (id_personnel, nom_pers, prenom_pers, mdps_hash, salaire, date_entr, id_soign_chef) 
VALUES ('PER006', 'Noel', 'Tom', 'hash_tom_006', 2500.00, '2022-09-05', 'PER001');
INSERT INTO Personnels (id_personnel, nom_pers, prenom_pers, mdps_hash, salaire, date_entr, id_soign_chef) 
VALUES ('PER007', 'Pires', 'Sarah', 'hash_sarah_007', 2150.00, '2023-11-08', 'PER001');
INSERT INTO Personnels (id_personnel, nom_pers, prenom_pers, mdps_hash, salaire, date_entr, id_soign_chef) 
VALUES ('PER008', 'Blanc', 'Nassim', 'hash_nassim_008', 2050.00, '2024-04-17', 'PER001');
INSERT INTO Personnels (id_personnel, nom_pers, prenom_pers, mdps_hash, salaire, date_entr, id_soign_chef) 
VALUES ('PER009', 'Durand', 'Lucas', 'hash_lucas_009', 2100.00, '2023-05-12', 'PER001');
INSERT INTO Personnels (id_personnel, nom_pers, prenom_pers, mdps_hash, salaire, date_entr, id_soign_chef) 
VALUES ('PER016', 'Martin', 'Claire', 'hash_claire_016', 3300.00, '2021-05-01', NULL);
INSERT INTO Personnels (id_personnel, nom_pers, prenom_pers, mdps_hash, salaire, date_entr, id_soign_chef) 
VALUES ('PER010', 'Lefevre', 'Ines', 'hash_ines_010', 2000.00, '2024-03-01', 'PER016');
INSERT INTO Personnels (id_personnel, nom_pers, prenom_pers, mdps_hash, salaire, date_entr, id_soign_chef) 
VALUES ('PER011', 'Bernard', 'Yanis', 'hash_yanis_011', 2300.00, '2022-11-20', 'PER016');
INSERT INTO Personnels (id_personnel, nom_pers, prenom_pers, mdps_hash, salaire, date_entr, id_soign_chef) 
VALUES ('PER012', 'Petit', 'Nora', 'hash_nora_012', 1950.00, '2024-01-05', 'PER002');
INSERT INTO Personnels (id_personnel, nom_pers, prenom_pers, mdps_hash, salaire, date_entr, id_soign_chef) 
VALUES ('PER013', 'Robert', 'Mehdi', 'hash_mehdi_013', 2200.00, '2023-07-18', 'PER002');
INSERT INTO Personnels (id_personnel, nom_pers, prenom_pers, mdps_hash, salaire, date_entr, id_soign_chef) 
VALUES ('PER014', 'Garcia', 'Sofia', 'hash_sofia_014', 2400.00, '2022-06-30', 'PER002');
INSERT INTO Personnels (id_personnel, nom_pers, prenom_pers, mdps_hash, salaire, date_entr, id_soign_chef) 
VALUES ('PER015', 'Lopez', 'Amine', 'hash_amine_015', 2050.00, '2023-09-10', 'PER002');
INSERT INTO Personnels (id_personnel, nom_pers, prenom_pers, mdps_hash, salaire, date_entr, id_soign_chef) 
VALUES ('PER017', 'Dubois', 'Hugo', 'hash_hugo_017', 2100.00, '2024-02-10', 'PER016');

INSERT INTO Fonction (id_fonct, type) VALUES ('F001', 'Veterinaire');
INSERT INTO Fonction (id_fonct, type) VALUES ('F002', 'Soigneur');
INSERT INTO Fonction (id_fonct, type) VALUES ('F003', 'Agent entretien');
INSERT INTO Fonction (id_fonct, type) VALUES ('F004', 'Responsable boutique');
INSERT INTO Fonction (id_fonct, type) VALUES ('F005', 'Administrateur');
INSERT INTO Fonction (id_fonct, type) VALUES ('F006', 'Guide');
INSERT INTO Fonction (id_fonct, type) VALUES ('F007', 'Agent accueil');

INSERT INTO Boutique (id_boutique, type_boutique, nom_boutique, id_zone) VALUES ('B001', 'Souvenirs', 'Savane Shop', 'Z005');
INSERT INTO Boutique (id_boutique, type_boutique, nom_boutique, id_zone) VALUES ('B002', 'Restauration', 'Zoo Snack', 'Z005');
INSERT INTO Boutique (id_boutique, type_boutique, nom_boutique, id_zone) VALUES ('B003', 'Souvenirs', 'Tropical Store', 'Z005');

INSERT INTO Organisme_externe (id_organisme, adresse, contact) VALUES ('ORG001', '12 rue des Lilas, Amiens', 'contact@renovbat.fr');
INSERT INTO Organisme_externe (id_organisme, adresse, contact) VALUES ('ORG002', '8 avenue Victor Hugo, Lille', '0320000000');
INSERT INTO Organisme_externe (id_organisme, adresse, contact) VALUES ('ORG003', '5 rue Pasteur, Arras', 'maintenance@aquatech.fr');

INSERT INTO animal_externe (id_anim_externe, zoo, pays) VALUES ('AEXT001', 'Zoo de Bruxelles', 'Belgique');
INSERT INTO animal_externe (id_anim_externe, zoo, pays) VALUES ('AEXT002', 'Zoo de Madrid', 'Espagne');
INSERT INTO animal_externe (id_anim_externe, zoo, pays) VALUES ('AEXT003', 'Zoo d''Alger', 'Algerie');
INSERT INTO animal_externe (id_anim_externe, zoo, pays) VALUES ('AEXT004', 'Zoo de Rome', 'Italie');
INSERT INTO animal_externe (id_anim_externe, zoo, pays) VALUES ('AEXT005', 'Zoo de Casablanca', 'Maroc');
INSERT INTO animal_externe (id_anim_externe, zoo, pays) VALUES ('AEXT006', 'Zoo de Berlin', 'Allemagne');

INSERT INTO Enclos (id_enclos, latitude, longitude, surface, id_zone) VALUES ('ENC001', 49.8940, 2.2950, 500, 'Z001');
INSERT INTO Enclos (id_enclos, latitude, longitude, surface, id_zone) VALUES ('ENC002', 49.8945, 2.2955, 800, 'Z001');
INSERT INTO Enclos (id_enclos, latitude, longitude, surface, id_zone) VALUES ('ENC003', 49.8950, 2.2960, 650, 'Z002');
INSERT INTO Enclos (id_enclos, latitude, longitude, surface, id_zone) VALUES ('ENC004', 49.8955, 2.2965, 700, 'Z002');
INSERT INTO Enclos (id_enclos, latitude, longitude, surface, id_zone) VALUES ('ENC005', 49.8960, 2.2970, 900, 'Z003');
INSERT INTO Enclos (id_enclos, latitude, longitude, surface, id_zone) VALUES ('ENC006', 49.8965, 2.2975, 1100, 'Z003');
INSERT INTO Enclos (id_enclos, latitude, longitude, surface, id_zone) VALUES ('ENC007', 49.8970, 2.2980, 550, 'Z006');
INSERT INTO Enclos (id_enclos, latitude, longitude, surface, id_zone) VALUES ('ENC008', 49.8975, 2.2985, 1200, 'Z007');

INSERT INTO Reparation (id_repara, date_reparat, nature_reparat, id_organisme, id_enclos, id_personnel) 
VALUES ('REP001', '2025-01-15', 'Reparation cloture', 'ORG001', 'ENC001', 'PER006');
INSERT INTO Reparation (id_repara, date_reparat, nature_reparat, id_organisme, id_enclos, id_personnel) 
VALUES ('REP002', '2025-02-10', 'Entretien bassin', 'ORG002', 'ENC005', 'PER006');
INSERT INTO Reparation (id_repara, date_reparat, nature_reparat, id_organisme, id_enclos, id_personnel) 
VALUES ('REP003', '2025-02-25', 'Maintenance pompe a eau', 'ORG003', 'ENC006', 'PER004');
INSERT INTO Reparation (id_repara, date_reparat, nature_reparat, id_organisme, id_enclos, id_personnel) 
VALUES ('REP004', '2025-03-03', 'Renforcement portail', 'ORG001', 'ENC007', 'PER006');

INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI001', 'Simba', '2018-05-20', 'Carnivore', 190, 'PER002', 'ENC001', 'ESP001');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI002', 'Nala', '2019-07-11', 'Carnivore', 145, 'PER002', 'ENC001', 'ESP001');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI003', 'Dumbo', '2015-09-03', 'Herbivore', 5400, 'PER002', 'ENC002', 'ESP002');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI004', 'Longneck', '2020-03-14', 'Herbivore', 800, 'PER007', 'ENC003', 'ESP003');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI005', 'Koko', '2017-12-01', 'Herbivore', 160, 'PER003', 'ENC004', 'ESP004');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI006', 'Ziggy', '2021-06-18', 'Herbivore', 320, 'PER007', 'ENC005', 'ESP005');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI007', 'Bubbles', '2016-04-21', 'Herbivore', 1500, 'PER007', 'ENC006', 'ESP006');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI008', 'Nile', '2014-08-30', 'Carnivore', 420, 'PER003', 'ENC006', 'ESP007');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI009', 'Milo', '2022-02-10', 'Omnivore', 4, 'PER003', 'ENC007', 'ESP008');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI010', 'Luna', '2021-09-27', 'Omnivore', 3, 'PER003', 'ENC007', 'ESP008');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI011', 'Leo', '2020-04-12', 'Carnivore', 180, 'PER002', 'ENC001', 'ESP001');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI012', 'Kira', '2021-08-23', 'Carnivore', 130, 'PER002', 'ENC001', 'ESP001');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI013', 'Baloo', '2016-11-05', 'Herbivore', 200, 'PER003', 'ENC004', 'ESP004');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI014', 'Maya', '2018-02-17', 'Herbivore', 155, 'PER003', 'ENC004', 'ESP004');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI015', 'Flash', '2022-06-30', 'Herbivore', 350, 'PER007', 'ENC003', 'ESP003');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI016', 'Speedy', '2021-01-19', 'Herbivore', 300, 'PER007', 'ENC003', 'ESP003');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI017', 'Rocky', '2017-09-10', 'Herbivore', 1600, 'PER007', 'ENC006', 'ESP006');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI018', 'Bella', '2019-12-25', 'Herbivore', 1400, 'PER007', 'ENC006', 'ESP006');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI019', 'Croc', '2015-05-14', 'Carnivore', 500, 'PER003', 'ENC006', 'ESP007');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI020', 'Snap', '2020-10-02', 'Carnivore', 420, 'PER003', 'ENC006', 'ESP007');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI021', 'Lilo', '2022-03-12', 'Omnivore', 3, 'PER003', 'ENC007', 'ESP008');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI022', 'Timo', '2021-07-25', 'Omnivore', 4, 'PER003', 'ENC007', 'ESP008');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI023', 'Zara', '2020-11-08', 'Omnivore', 250, 'PER003', 'ENC008', 'ESP009');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI024', 'Nino', '2019-09-30', 'Omnivore', 220, 'PER003', 'ENC008', 'ESP009');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI025', 'Rex', '2017-03-11', 'Carnivore', 210, 'PER002', 'ENC001', 'ESP001');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI026', 'Luna', '2018-06-22', 'Carnivore', 170, 'PER002', 'ENC001', 'ESP001');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI027', 'Titan', '2014-09-05', 'Herbivore', 6000, 'PER002', 'ENC002', 'ESP002');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI028', 'Jumbo', '2016-12-18', 'Herbivore', 5800, 'PER002', 'ENC002', 'ESP002');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI029', 'Sky', '2019-01-10', 'Herbivore', 900, 'PER007', 'ENC003', 'ESP003');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI030', 'Leaf', '2020-05-14', 'Herbivore', 850, 'PER007', 'ENC003', 'ESP003');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI031', 'Gogo', '2015-07-07', 'Herbivore', 180, 'PER003', 'ENC004', 'ESP004');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI032', 'Zed', '2021-02-28', 'Herbivore', 330, 'PER007', 'ENC005', 'ESP005');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI033', 'Hippo', '2013-08-19', 'Herbivore', 1800, 'PER007', 'ENC006', 'ESP006');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI034', 'River', '2017-11-03', 'Herbivore', 1600, 'PER007', 'ENC006', 'ESP006');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI035', 'Spike', '2012-04-25', 'Carnivore', 480, 'PER003', 'ENC006', 'ESP007');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI036', 'Shadow', '2018-10-09', 'Carnivore', 450, 'PER003', 'ENC006', 'ESP007');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI037', 'Mini', '2023-01-15', 'Omnivore', 2, 'PER003', 'ENC007', 'ESP008');
INSERT INTO Animal (id_animal, nom_an, date_naiss, regime_alimen, poids, id_personnel_occup, id_enclos, id_esp) 
VALUES ('ANI038', 'Choco', '2022-09-20', 'Omnivore', 3, 'PER003', 'ENC007', 'ESP008');

INSERT INTO soin (id_soin, dose_js, nature_soin, date_soin, id_animal) 
VALUES ('SOI001', '5 ml', 'Vaccination', '2025-02-05', 'ANI001');
INSERT INTO soin (id_soin, dose_js, nature_soin, date_soin, id_animal) 
VALUES ('SOI002', '1 dose', 'Controle dentaire', '2025-02-06', 'ANI003');
INSERT INTO soin (id_soin, dose_js, nature_soin, date_soin, id_animal) 
VALUES ('SOI003', '2 comprimes', 'Bilan de sante', '2025-02-07', 'ANI005');
INSERT INTO soin (id_soin, dose_js, nature_soin, date_soin, id_animal) 
VALUES ('SOI004', '10 ml', 'Examen veterinaire', '2025-02-12', 'ANI007');
INSERT INTO soin (id_soin, dose_js, nature_soin, date_soin, id_animal) 
VALUES ('SOI005', '3 ml', 'Soin cutane', '2025-02-18', 'ANI008');
INSERT INTO soin (id_soin, dose_js, nature_soin, date_soin, id_animal) 
VALUES ('SOI006', '4 ml', 'Controle general', '2025-02-20', 'ANI002');
INSERT INTO soin (id_soin, dose_js, nature_soin, date_soin, id_animal) 
VALUES ('SOI007', '6 ml', 'Soin musculaire', '2025-02-22', 'ANI006');

INSERT INTO Nourriture (id_nourr, dose_journ, date_nour, id_animal) VALUES ('NOU001', '7 kg viande', '2025-03-01', 'ANI001');
INSERT INTO Nourriture (id_nourr, dose_journ, date_nour, id_animal) VALUES ('NOU002', '6 kg viande', '2025-03-01', 'ANI002');
INSERT INTO Nourriture (id_nourr, dose_journ, date_nour, id_animal) VALUES ('NOU003', '120 kg vegetaux', '2025-03-01', 'ANI003');
INSERT INTO Nourriture (id_nourr, dose_journ, date_nour, id_animal) VALUES ('NOU004', '30 kg feuilles', '2025-03-01', 'ANI004');
INSERT INTO Nourriture (id_nourr, dose_journ, date_nour, id_animal) VALUES ('NOU005', '12 kg fruits', '2025-03-01', 'ANI005');
INSERT INTO Nourriture (id_nourr, dose_journ, date_nour, id_animal) VALUES ('NOU006', '18 kg foin', '2025-03-01', 'ANI006');
INSERT INTO Nourriture (id_nourr, dose_journ, date_nour, id_animal) VALUES ('NOU007', '45 kg vegetaux', '2025-03-01', 'ANI007');
INSERT INTO Nourriture (id_nourr, dose_journ, date_nour, id_animal) VALUES ('NOU008', '8 kg poisson', '2025-03-01', 'ANI008');
INSERT INTO Nourriture (id_nourr, dose_journ, date_nour, id_animal) VALUES ('NOU009', '1 kg fruits', '2025-03-01', 'ANI009');
INSERT INTO Nourriture (id_nourr, dose_journ, date_nour, id_animal) VALUES ('NOU010', '1 kg fruits', '2025-03-01', 'ANI010');
INSERT INTO Nourriture (id_nourr, dose_journ, date_nour, id_animal) VALUES ('NOU011', '7 kg viande', '2025-03-02', 'ANI001');
INSERT INTO Nourriture (id_nourr, dose_journ, date_nour, id_animal) VALUES ('NOU012', '6 kg viande', '2025-03-02', 'ANI002');
INSERT INTO Nourriture (id_nourr, dose_journ, date_nour, id_animal) VALUES ('NOU013', '120 kg vegetaux', '2025-03-02', 'ANI003');
INSERT INTO Nourriture (id_nourr, dose_journ, date_nour, id_animal) VALUES ('NOU014', '30 kg feuilles', '2025-03-02', 'ANI004');

INSERT INTO Cohabiter (id_esp, id_esp_1) VALUES ('ESP003', 'ESP005');
INSERT INTO Cohabiter (id_esp, id_esp_1) VALUES ('ESP005', 'ESP003');
INSERT INTO Cohabiter (id_esp, id_esp_1) VALUES ('ESP006', 'ESP007');
INSERT INTO Cohabiter (id_esp, id_esp_1) VALUES ('ESP008', 'ESP004');
INSERT INTO Cohabiter (id_esp, id_esp_1) VALUES ('ESP001', 'ESP002');
INSERT INTO Cohabiter (id_esp, id_esp_1) VALUES ('ESP002', 'ESP001');
INSERT INTO Cohabiter (id_esp, id_esp_1) VALUES ('ESP003', 'ESP008');
INSERT INTO Cohabiter (id_esp, id_esp_1) VALUES ('ESP008', 'ESP003');

INSERT INTO Parent_de (id_enfant, id_parent, genre_parent) VALUES ('ANI002', 'ANI001', 'mere');
INSERT INTO Parent_de (id_enfant, id_parent, genre_parent) VALUES ('ANI010', 'ANI009', 'mere');
INSERT INTO Parent_de (id_enfant, id_parent, genre_parent) VALUES ('ANI011', 'ANI001', 'pere');
INSERT INTO Parent_de (id_enfant, id_parent, genre_parent) VALUES ('ANI011', 'ANI002', 'mere');
INSERT INTO Parent_de (id_enfant, id_parent, genre_parent) VALUES ('ANI012', 'ANI025', 'pere');
INSERT INTO Parent_de (id_enfant, id_parent, genre_parent) VALUES ('ANI012', 'ANI002', 'mere');
INSERT INTO Parent_de (id_enfant, id_parent, genre_parent) VALUES ('ANI015', 'ANI029', 'pere');
INSERT INTO Parent_de (id_enfant, id_parent, genre_parent) VALUES ('ANI015', 'ANI004', 'mere');
INSERT INTO Parent_de (id_enfant, id_parent, genre_parent) VALUES ('ANI016', 'ANI030', 'pere');
INSERT INTO Parent_de (id_enfant, id_parent, genre_parent) VALUES ('ANI016', 'ANI004', 'mere');
INSERT INTO Parent_de (id_enfant, id_parent, genre_parent) VALUES ('ANI017', 'ANI033', 'pere');
INSERT INTO Parent_de (id_enfant, id_parent, genre_parent) VALUES ('ANI017', 'ANI007', 'mere');
INSERT INTO Parent_de (id_enfant, id_parent, genre_parent) VALUES ('ANI018', 'ANI034', 'pere');
INSERT INTO Parent_de (id_enfant, id_parent, genre_parent) VALUES ('ANI018', 'ANI007', 'mere');
INSERT INTO Parent_de (id_enfant, id_parent, genre_parent) VALUES ('ANI021', 'ANI010', 'pere');
INSERT INTO Parent_de (id_enfant, id_parent, genre_parent) VALUES ('ANI021', 'ANI009', 'mere');
INSERT INTO Parent_de (id_enfant, id_parent, genre_parent) VALUES ('ANI022', 'ANI010', 'pere');
INSERT INTO Parent_de (id_enfant, id_parent, genre_parent) VALUES ('ANI022', 'ANI021', 'mere');
INSERT INTO Parent_de (id_enfant, id_parent, genre_parent) VALUES ('ANI024', 'ANI023', 'mere');

INSERT INTO possede (id_enclos, id_particu) VALUES ('ENC001', 'PAR004');
INSERT INTO possede (id_enclos, id_particu) VALUES ('ENC001', 'PAR001');
INSERT INTO possede (id_enclos, id_particu) VALUES ('ENC001', 'PAR007');
INSERT INTO possede (id_enclos, id_particu) VALUES ('ENC002', 'PAR001');
INSERT INTO possede (id_enclos, id_particu) VALUES ('ENC002', 'PAR006');
INSERT INTO possede (id_enclos, id_particu) VALUES ('ENC003', 'PAR003');
INSERT INTO possede (id_enclos, id_particu) VALUES ('ENC003', 'PAR006');
INSERT INTO possede (id_enclos, id_particu) VALUES ('ENC004', 'PAR002');
INSERT INTO possede (id_enclos, id_particu) VALUES ('ENC004', 'PAR008');
INSERT INTO possede (id_enclos, id_particu) VALUES ('ENC005', 'PAR005');
INSERT INTO possede (id_enclos, id_particu) VALUES ('ENC006', 'PAR005');
INSERT INTO possede (id_enclos, id_particu) VALUES ('ENC006', 'PAR007');
INSERT INTO possede (id_enclos, id_particu) VALUES ('ENC007', 'PAR003');
INSERT INTO possede (id_enclos, id_particu) VALUES ('ENC007', 'PAR008');
INSERT INTO possede (id_enclos, id_particu) VALUES ('ENC002', 'PAR007');
INSERT INTO possede (id_enclos, id_particu) VALUES ('ENC003', 'PAR008');
INSERT INTO possede (id_enclos, id_particu) VALUES ('ENC005', 'PAR001');
INSERT INTO possede (id_enclos, id_particu) VALUES ('ENC005', 'PAR006');
INSERT INTO possede (id_enclos, id_particu) VALUES ('ENC007', 'PAR004');
INSERT INTO possede (id_enclos, id_particu) VALUES ('ENC008', 'PAR001');
INSERT INTO possede (id_enclos, id_particu) VALUES ('ENC008', 'PAR004');
INSERT INTO possede (id_enclos, id_particu) VALUES ('ENC008', 'PAR006');
INSERT INTO possede (id_enclos, id_particu) VALUES ('ENC008', 'PAR007');

INSERT INTO Parraine (id_animal, id_visiteur, id_niv, date_par, montant_par) 
VALUES ('ANI001', 'VIS001', 'NIV003', '2025-01-05', 150.00);
INSERT INTO Parraine (id_animal, id_visiteur, id_niv, date_par, montant_par) 
VALUES ('ANI003', 'VIS002', 'NIV002', '2025-01-10', 90.00);
INSERT INTO Parraine (id_animal, id_visiteur, id_niv, date_par, montant_par) 
VALUES ('ANI005', 'VIS003', 'NIV001', '2025-01-15', 50.00);
INSERT INTO Parraine (id_animal, id_visiteur, id_niv, date_par, montant_par) 
VALUES ('ANI006', 'VIS004', 'NIV002', '2025-01-20', 100.00);
INSERT INTO Parraine (id_animal, id_visiteur, id_niv, date_par, montant_par) 
VALUES ('ANI007', 'VIS005', 'NIV003', '2025-01-25', 180.00);
INSERT INTO Parraine (id_animal, id_visiteur, id_niv, date_par, montant_par) 
VALUES ('ANI008', 'VIS006', 'NIV004', '2025-02-01', 250.00);
INSERT INTO Parraine (id_animal, id_visiteur, id_niv, date_par, montant_par) 
VALUES ('ANI009', 'VIS007', 'NIV001', '2025-02-03', 60.00);
INSERT INTO Parraine (id_animal, id_visiteur, id_niv, date_par, montant_par) 
VALUES ('ANI010', 'VIS008', 'NIV002', '2025-02-08', 95.00);
INSERT INTO Parraine (id_animal, id_visiteur, id_niv, date_par, montant_par) 
VALUES ('ANI002', 'VIS001', 'NIV002', '2025-02-10', 95.00);
INSERT INTO Parraine (id_animal, id_visiteur, id_niv, date_par, montant_par) 
VALUES ('ANI004', 'VIS004', 'NIV001', '2025-02-12', 55.00);
INSERT INTO Parraine (id_animal, id_visiteur, id_niv, date_par, montant_par) 
VALUES ('ANI006', 'VIS006', 'NIV003', '2025-02-15', 170.00);
INSERT INTO Parraine (id_animal, id_visiteur, id_niv, date_par, montant_par) 
VALUES ('ANI007', 'VIS008', 'NIV004', '2025-02-18', 260.00);

INSERT INTO a_acces (id_niv, id_prestation) VALUES ('NIV001', 'PRE001');
INSERT INTO a_acces (id_niv, id_prestation) VALUES ('NIV002', 'PRE001');
INSERT INTO a_acces (id_niv, id_prestation) VALUES ('NIV002', 'PRE002');
INSERT INTO a_acces (id_niv, id_prestation) VALUES ('NIV002', 'PRE005');
INSERT INTO a_acces (id_niv, id_prestation) VALUES ('NIV003', 'PRE001');
INSERT INTO a_acces (id_niv, id_prestation) VALUES ('NIV003', 'PRE002');
INSERT INTO a_acces (id_niv, id_prestation) VALUES ('NIV003', 'PRE003');
INSERT INTO a_acces (id_niv, id_prestation) VALUES ('NIV003', 'PRE004');
INSERT INTO a_acces (id_niv, id_prestation) VALUES ('NIV004', 'PRE001');
INSERT INTO a_acces (id_niv, id_prestation) VALUES ('NIV004', 'PRE002');
INSERT INTO a_acces (id_niv, id_prestation) VALUES ('NIV004', 'PRE003');
INSERT INTO a_acces (id_niv, id_prestation) VALUES ('NIV004', 'PRE004');
INSERT INTO a_acces (id_niv, id_prestation) VALUES ('NIV004', 'PRE005');
INSERT INTO a_acces (id_niv, id_prestation) VALUES ('NIV004', 'PRE006');
INSERT INTO a_acces (id_niv, id_prestation) VALUES ('NIV001', 'PRE002');
INSERT INTO a_acces (id_niv, id_prestation) VALUES ('NIV003', 'PRE005');

INSERT INTO Occupe (id_personnel, id_fonct, date_debut, date_fin) VALUES ('PER001', 'F005', '2022-01-10', NULL);
INSERT INTO Occupe (id_personnel, id_fonct, date_debut, date_fin) VALUES ('PER002', 'F002', '2023-03-15', NULL);
INSERT INTO Occupe (id_personnel, id_fonct, date_debut, date_fin) VALUES ('PER003', 'F001', '2023-06-01', NULL);
INSERT INTO Occupe (id_personnel, id_fonct, date_debut, date_fin) VALUES ('PER004', 'F003', '2024-01-12', NULL);
INSERT INTO Occupe (id_personnel, id_fonct, date_debut, date_fin) VALUES ('PER005', 'F004', '2024-02-20', NULL);
INSERT INTO Occupe (id_personnel, id_fonct, date_debut, date_fin) VALUES ('PER006', 'F003', '2022-09-05', NULL);
INSERT INTO Occupe (id_personnel, id_fonct, date_debut, date_fin) VALUES ('PER007', 'F002', '2023-11-08', NULL);
INSERT INTO Occupe (id_personnel, id_fonct, date_debut, date_fin) VALUES ('PER008', 'F007', '2024-04-17', NULL);
INSERT INTO Occupe (id_personnel, id_fonct, date_debut, date_fin) VALUES ('PER009', 'F002', '2023-05-12', NULL);
INSERT INTO Occupe (id_personnel, id_fonct, date_debut, date_fin) VALUES ('PER012', 'F004', '2024-01-05', NULL);
INSERT INTO Occupe (id_personnel, id_fonct, date_debut, date_fin) VALUES ('PER013', 'F001', '2023-07-18', NULL);
INSERT INTO Occupe (id_personnel, id_fonct, date_debut, date_fin) VALUES ('PER014', 'F001', '2022-06-30', NULL);
INSERT INTO Occupe (id_personnel, id_fonct, date_debut, date_fin) VALUES ('PER015', 'F003', '2023-09-10', NULL);
INSERT INTO Occupe (id_personnel, id_fonct, date_debut, date_fin) VALUES ('PER016', 'F005', '2021-05-01', NULL);
INSERT INTO Occupe (id_personnel, id_fonct, date_debut, date_fin) VALUES ('PER017', 'F002', '2024-02-10', NULL);

INSERT INTO Travailler (id_personnel, id_boutique, responsable) VALUES ('PER005', 'B001', 'O');
INSERT INTO Travailler (id_personnel, id_boutique, responsable) VALUES ('PER006', 'B002', 'O');
INSERT INTO Travailler (id_personnel, id_boutique, responsable) VALUES ('PER008', 'B003', 'N');
INSERT INTO Travailler (id_personnel, id_boutique, responsable) VALUES ('PER008', 'B001', 'N');
INSERT INTO Travailler (id_personnel, id_boutique, responsable) VALUES ('PER005', 'B003', 'O');
INSERT INTO Travailler (id_personnel, id_boutique, responsable) VALUES ('PER012', 'B001', 'N');
INSERT INTO Travailler (id_personnel, id_boutique, responsable) VALUES ('PER015', 'B002', 'N');

INSERT INTO Chiffre_affaire (id_boutique, date_, montant) VALUES ('B001', '2025-01-31', 2450.75);
INSERT INTO Chiffre_affaire (id_boutique, date_, montant) VALUES ('B001', '2025-02-28', 2210.40);
INSERT INTO Chiffre_affaire (id_boutique, date_, montant) VALUES ('B001', '2025-03-31', 2685.20);
INSERT INTO Chiffre_affaire (id_boutique, date_, montant) VALUES ('B002', '2025-01-31', 3180.90);
INSERT INTO Chiffre_affaire (id_boutique, date_, montant) VALUES ('B002', '2025-02-28', 2955.10);
INSERT INTO Chiffre_affaire (id_boutique, date_, montant) VALUES ('B002', '2025-03-31', 3320.45);
INSERT INTO Chiffre_affaire (id_boutique, date_, montant) VALUES ('B003', '2025-01-31', 1540.60);
INSERT INTO Chiffre_affaire (id_boutique, date_, montant) VALUES ('B003', '2025-02-28', 1675.80);
INSERT INTO Chiffre_affaire (id_boutique, date_, montant) VALUES ('B003', '2025-03-31', 1890.40);

INSERT INTO remplacer_soigneur (id_personnel_remplace, id_personnel_remplacant, date_rempl) VALUES ('PER002', 'PER003', '2025-03-01');
INSERT INTO remplacer_soigneur (id_personnel_remplace, id_personnel_remplacant, date_rempl) VALUES ('PER007', 'PER002', '2025-03-01');
INSERT INTO remplacer_soigneur (id_personnel_remplace, id_personnel_remplacant, date_rempl) VALUES ('PER003', 'PER006', '2025-02-05');
INSERT INTO remplacer_soigneur (id_personnel_remplace, id_personnel_remplacant, date_rempl) VALUES ('PER002', 'PER007', '2025-02-07');
INSERT INTO remplacer_soigneur (id_personnel_remplace, id_personnel_remplacant, date_rempl) VALUES ('PER007', 'PER003', '2025-02-20');
INSERT INTO remplacer_soigneur (id_personnel_remplace, id_personnel_remplacant, date_rempl) VALUES ('PER002', 'PER006', '2025-03-02');
INSERT INTO remplacer_soigneur (id_personnel_remplace, id_personnel_remplacant, date_rempl) VALUES ('PER003', 'PER007', '2025-02-22');

INSERT INTO sont_affectes (id_zone, id_personnel) VALUES ('Z001', 'PER002');
INSERT INTO sont_affectes (id_zone, id_personnel) VALUES ('Z002', 'PER003');
INSERT INTO sont_affectes (id_zone, id_personnel) VALUES ('Z003', 'PER004');
INSERT INTO sont_affectes (id_zone, id_personnel) VALUES ('Z005', 'PER005');
INSERT INTO sont_affectes (id_zone, id_personnel) VALUES ('Z006', 'PER007');
INSERT INTO sont_affectes (id_zone, id_personnel) VALUES ('Z005', 'PER008');
INSERT INTO sont_affectes (id_zone, id_personnel) VALUES ('Z001', 'PER001');
INSERT INTO sont_affectes (id_zone, id_personnel) VALUES ('Z004', 'PER006');
INSERT INTO sont_affectes (id_zone, id_personnel) VALUES ('Z006', 'PER005');
INSERT INTO sont_affectes (id_zone, id_personnel) VALUES ('Z001', 'PER009');
INSERT INTO sont_affectes (id_zone, id_personnel) VALUES ('Z005', 'PER012');
INSERT INTO sont_affectes (id_zone, id_personnel) VALUES ('Z004', 'PER013');
INSERT INTO sont_affectes (id_zone, id_personnel) VALUES ('Z004', 'PER014');
INSERT INTO sont_affectes (id_zone, id_personnel) VALUES ('Z003', 'PER015');
INSERT INTO sont_affectes (id_zone, id_personnel) VALUES ('Z007', 'PER017');

INSERT INTO Specialiste (id_esp, id_personnel) VALUES ('ESP001', 'PER002');
INSERT INTO Specialiste (id_esp, id_personnel) VALUES ('ESP002', 'PER002');
INSERT INTO Specialiste (id_esp, id_personnel) VALUES ('ESP004', 'PER003');
INSERT INTO Specialiste (id_esp, id_personnel) VALUES ('ESP006', 'PER007');
INSERT INTO Specialiste (id_esp, id_personnel) VALUES ('ESP008', 'PER003');
INSERT INTO Specialiste (id_esp, id_personnel) VALUES ('ESP003', 'PER007');
INSERT INTO Specialiste (id_esp, id_personnel) VALUES ('ESP005', 'PER003');
INSERT INTO Specialiste (id_esp, id_personnel) VALUES ('ESP007', 'PER003');
INSERT INTO Specialiste (id_esp, id_personnel) VALUES ('ESP001', 'PER007');

INSERT INTO parent_externe (id_enfant, id_parent, genre_parent) VALUES ('ANI003', 'AEXT001', 'pere');
INSERT INTO parent_externe (id_enfant, id_parent, genre_parent) VALUES ('ANI008', 'AEXT002', 'mere');
INSERT INTO parent_externe (id_enfant, id_parent, genre_parent) VALUES ('ANI004', 'AEXT004', 'pere');
INSERT INTO parent_externe (id_enfant, id_parent, genre_parent) VALUES ('ANI007', 'AEXT005', 'mere');
INSERT INTO parent_externe (id_enfant, id_parent, genre_parent) VALUES ('ANI009', 'AEXT006', 'pere');
COMMIT;

