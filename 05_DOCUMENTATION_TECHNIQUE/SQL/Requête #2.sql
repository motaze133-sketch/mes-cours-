
CREATE DATABASE bd_admin;
USE bd_admin;
CREATE TABLE Region(
   Codereg VARCHAR(2) NOT NULL,
   nomReg VARCHAR(30) NOT NULL,
   PRIMARY KEY (Codereg)
) ENGINE=INNODB;
CREATE TABLE Departement(
   nomdept VARCHAR(30) NOT NULL,
   Codereg VARCHAR(2) NOT NULL,
   PRIMARY KEY (nomdept),
   CONSTRAINT FK_departement_region_codedept FOREIGN KEY (Codereg) REFERENCES Region(Codereg)
)ENGINE=INNODB;
INSERT INTO region VALUES ('OU','Ouest');
INSERT INTO region VALUES ('CE','Centre');
INSERT INTO region VALUES ('SW','Sud-Ouest');
INSERT INTO Departement VALUES ('Haut-Nkam','Ouest');
INSERT INTO Departement VALUES ('Yaoude','Centre');
INSERT INTO Departement VALUES ('FAKO','SW');
INSERT INTO Departement VALUES ('BUEA','Sud-Ouest');
INSERT INTO Departement VALUES ('MEFOU ET AFAMBA','CE');
INSERT INTO Departement VALUES ('NYONG','CE');
INSERT INTO Departement VALUES ('MFOUNDI','CE');
INSERT INTO region VALUES ('LT','Lttoral');
INSERT INTO Departement VALUES ('WOURI','LT');
SELECT * FROM Region;
SELECT * FROM departement;
ALTER TABLE region
ADD chef_lieu VARCHAR (50) NOT NULL;
ALTER TABLE region
ADD POULATION INT NOT NULL DEFAULT 100;
UPDATE region 
SET chef_lieu='Yaounde'
WHERE codereg='CE';
UPDATE region 
SET chef_lieu='Bafoussam'
WHERE codereg='OU';
UPDATE region 
SET chef_lieu='Buea'
WHERE codereg='SW';

