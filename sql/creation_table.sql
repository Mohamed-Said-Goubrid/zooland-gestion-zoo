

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
