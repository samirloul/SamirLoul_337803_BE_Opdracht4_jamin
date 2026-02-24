-- ==========================================
-- BE Opdracht 4 - Jamin - Userstory 01
-- Database + Tabellen + Relaties + Testdata
-- MySQL / MariaDB (InnoDB)
-- ==========================================

DROP DATABASE IF EXISTS jamin_opdracht4;
CREATE DATABASE jamin_opdracht4;
USE jamin_opdracht4;

-- -------------------------------------------------------
-- 1) Contact
-- -------------------------------------------------------
CREATE TABLE Contact (
  Id INT AUTO_INCREMENT PRIMARY KEY,
  Straat VARCHAR(50) NOT NULL,
  Huisnummer INT NOT NULL,
  Postcode VARCHAR(10) NOT NULL,
  Stad VARCHAR(50) NOT NULL,

  IsActief BIT(1) NOT NULL DEFAULT b'1',
  Opmerking VARCHAR(250) NULL,
  DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6)
) ENGINE=InnoDB;

-- -------------------------------------------------------
-- 2) Leverancier
-- -------------------------------------------------------
CREATE TABLE Leverancier (
  Id INT AUTO_INCREMENT PRIMARY KEY,
  Naam VARCHAR(80) NOT NULL,
  ContactPersoon VARCHAR(80) NOT NULL,
  LeverancierNummer VARCHAR(20) NOT NULL,
  Mobiel VARCHAR(20) NOT NULL,
  ContactId INT NULL,

  IsActief BIT(1) NOT NULL DEFAULT b'1',
  Opmerking VARCHAR(250) NULL,
  DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),

  CONSTRAINT fk_leverancier_contact
    FOREIGN KEY (ContactId) REFERENCES Contact(Id)
    ON DELETE SET NULL
    ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE INDEX idx_leverancier_contactid ON Leverancier(ContactId);

-- -------------------------------------------------------
-- 3) Product
-- -------------------------------------------------------
CREATE TABLE Product (
  Id INT AUTO_INCREMENT PRIMARY KEY,
  Naam VARCHAR(80) NOT NULL,
  Barcode VARCHAR(13) NOT NULL,

  IsActief BIT(1) NOT NULL DEFAULT b'1',
  Opmerking VARCHAR(250) NULL,
  DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),

  UNIQUE KEY uq_product_barcode (Barcode),
  UNIQUE KEY uq_product_naam (Naam)
) ENGINE=InnoDB;

-- -------------------------------------------------------
-- 4) Magazijn
-- -------------------------------------------------------
CREATE TABLE Magazijn (
  Id INT AUTO_INCREMENT PRIMARY KEY,
  ProductId INT NOT NULL,
  VerpakkingsEenheid DECIMAL(4,1) NOT NULL,
  AantalAanwezig INT NULL,

  IsActief BIT(1) NOT NULL DEFAULT b'1',
  Opmerking VARCHAR(250) NULL,
  DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),

  CONSTRAINT fk_magazijn_product
    FOREIGN KEY (ProductId) REFERENCES Product(Id)
    ON DELETE RESTRICT
    ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE INDEX idx_magazijn_productid ON Magazijn(ProductId);

-- -------------------------------------------------------
-- 5) Allergeen
-- -------------------------------------------------------
CREATE TABLE Allergeen (
  Id INT AUTO_INCREMENT PRIMARY KEY,
  Naam VARCHAR(50) NOT NULL,
  Omschrijving VARCHAR(255) NOT NULL,

  IsActief BIT(1) NOT NULL DEFAULT b'1',
  Opmerking VARCHAR(250) NULL,
  DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),

  UNIQUE KEY uq_allergeen_naam (Naam)
) ENGINE=InnoDB;

-- -------------------------------------------------------
-- 6) ProductPerAllergeen (koppeltabel)
-- -------------------------------------------------------
CREATE TABLE ProductPerAllergeen (
  Id INT AUTO_INCREMENT PRIMARY KEY,
  ProductId INT NOT NULL,
  AllergeenId INT NOT NULL,

  IsActief BIT(1) NOT NULL DEFAULT b'1',
  Opmerking VARCHAR(250) NULL,
  DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),

  CONSTRAINT fk_ppa_product
    FOREIGN KEY (ProductId) REFERENCES Product(Id)
    ON DELETE CASCADE
    ON UPDATE CASCADE,

  CONSTRAINT fk_ppa_allergeen
    FOREIGN KEY (AllergeenId) REFERENCES Allergeen(Id)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,

  UNIQUE KEY uq_ppa (ProductId, AllergeenId)
) ENGINE=InnoDB;

CREATE INDEX idx_ppa_allergeenid ON ProductPerAllergeen(AllergeenId);
CREATE INDEX idx_ppa_productid ON ProductPerAllergeen(ProductId);

-- -------------------------------------------------------
-- 7) ProductPerLeverancier
-- -------------------------------------------------------
CREATE TABLE ProductPerLeverancier (
  Id INT AUTO_INCREMENT PRIMARY KEY,
  LeverancierId INT NOT NULL,
  ProductId INT NOT NULL,
  DatumLevering DATE NOT NULL,
  Aantal INT NOT NULL,
  DatumEerstVolgendeLevering DATE NULL,

  IsActief BIT(1) NOT NULL DEFAULT b'1',
  Opmerking VARCHAR(250) NULL,
  DatumAangemaakt DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6),
  DatumGewijzigd DATETIME(6) NOT NULL DEFAULT CURRENT_TIMESTAMP(6) ON UPDATE CURRENT_TIMESTAMP(6),

  CONSTRAINT fk_ppl_leverancier
    FOREIGN KEY (LeverancierId) REFERENCES Leverancier(Id)
    ON DELETE RESTRICT
    ON UPDATE CASCADE,

  CONSTRAINT fk_ppl_product
    FOREIGN KEY (ProductId) REFERENCES Product(Id)
    ON DELETE RESTRICT
    ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE INDEX idx_ppl_productid ON ProductPerLeverancier(ProductId);
CREATE INDEX idx_ppl_leverancierid ON ProductPerLeverancier(LeverancierId);

-- =======================================================
-- TESTDATA (uit de opdracht PDF)
-- =======================================================

-- Contact (6 records)
INSERT INTO Contact (Id, Straat, Huisnummer, Postcode, Stad) VALUES
(1,'Van Gilslaan',34,'1045CB','Hilvarenbeek'),
(2,'Den Dolderpad',2,'1067RC','Utrecht'),
(3,'Fredo Raalteweg',257,'1236OP','Nijmegen'),
(4,'Bertrand Russellhof',21,'2034AP','Den Haag'),
(5,'Leon van Bonstraat',213,'145XC','Lunteren'),
(6,'Bea van Lingenlaan',234,'2197FG','Sint Pancras');

-- Leverancier (7 records, ContactId bij #7 is NULL)
INSERT INTO Leverancier (Id, Naam, ContactPersoon, LeverancierNummer, Mobiel, ContactId) VALUES
(1,'Venco','Bert van Linge','L1029384719','06-28493827',1),
(2,'Astra Sweets','Jasper del Monte','L1029284315','06-39398734',2),
(3,'Haribo','Sven Stalman','L1029324748','06-24383291',3),
(4,'Basset','Joyce Stelterberg','L1023845773','06-48293823',4),
(5,'De Bron','Remco Veenstra','L1023857736','06-34291234',5),
(6,'Quality Street','Johan Nooij','L1029234586','06-23458456',6),
(7,'Hom Ken Food','Hom Ken','L1029234599','06-23458477',NULL);

-- Product (14 records)
INSERT INTO Product (Id, Naam, Barcode) VALUES
(1,'Mintnopjes','8719587231278'),
(2,'Schoolkrijt','8719587326713'),
(3,'Honingdrop','8719587327836'),
(4,'Zure Beren','8719587321441'),
(5,'Cola Flesjes','8719587321237'),
(6,'Turtles','8719587322245'),
(7,'Witte Muizen','8719587328256'),
(8,'Reuzen Slangen','8719587325641'),
(9,'Zoute Rijen','8719587322739'),
(10,'Winegums','8719587327527'),
(11,'Drop Munten','8719587322345'),
(12,'Kruis Drop','8719587322265'),
(13,'Zoute Ruitjes','8719587323256'),
(14,'Drop ninja''s','8719587323277');

-- Magazijn (13 records; record #10 AantalAanwezig = NULL)
INSERT INTO Magazijn (Id, ProductId, VerpakkingsEenheid, AantalAanwezig) VALUES
(1,1,5.0,453),
(2,2,2.5,400),
(3,3,5.0,1),
(4,4,1.0,800),
(5,5,3.0,234),
(6,6,2.0,345),
(7,7,1.0,795),
(8,8,10.0,233),
(9,9,2.5,123),
(10,10,3.0,NULL),
(11,11,2.0,367),
(12,12,1.0,467),
(13,13,5.0,20);

-- Allergeen (5 records)
INSERT INTO Allergeen (Id, Naam, Omschrijving) VALUES
(1,'Gluten','Dit product bevat gluten'),
(2,'Gelatine','Dit product bevat gelatine'),
(3,'AZO-Kleurstof','Dit product bevat AZO-kleurstoffen'),
(4,'Lactose','Dit product bevat lactose'),
(5,'Soja','Dit product bevat soja');

-- ProductPerAllergeen (13 records)
INSERT INTO ProductPerAllergeen (Id, ProductId, AllergeenId) VALUES
(1,1,2),
(2,1,1),
(3,1,3),
(4,3,4),
(5,6,5),
(6,9,2),
(7,9,5),
(8,10,2),
(9,12,4),
(10,13,1),
(11,13,4),
(12,13,5),
(13,14,5);

-- ProductPerLeverancier (18 records)
INSERT INTO ProductPerLeverancier (Id, LeverancierId, ProductId, DatumLevering, Aantal, DatumEerstVolgendeLevering) VALUES
(1,1,1,'2023-04-09',23,'2023-04-16'),
(2,1,1,'2023-04-18',21,'2023-04-25'),
(3,1,2,'2023-04-09',12,'2023-04-16'),
(4,1,3,'2023-04-10',11,'2023-04-17'),
(5,2,4,'2023-04-14',16,'2023-04-21'),
(6,2,4,'2023-04-21',23,'2023-04-28'),
(7,2,5,'2023-04-14',45,'2023-04-21'),
(8,2,6,'2023-04-14',30,'2023-04-21'),
(9,3,7,'2023-04-12',12,'2023-04-19'),
(10,3,7,'2023-04-19',23,'2023-04-26'),
(11,3,8,'2023-04-10',12,'2023-04-17'),
(12,3,9,'2023-04-11',1,'2023-04-18'),
(13,4,10,'2023-04-16',24,'2023-04-30'),
(14,5,11,'2023-04-10',47,'2023-04-17'),
(15,5,11,'2023-04-19',60,'2023-04-26'),
(16,5,12,'2023-04-11',45,NULL),
(17,5,13,'2023-04-12',23,NULL),
(18,7,14,'2023-04-14',20,NULL);



