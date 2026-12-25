-- Pharmacy Shopping Cart - EAV model
-- Import this file in phpMyAdmin (or: mysql -u root < database.sql)

CREATE DATABASE IF NOT EXISTS pharmacy_cart_eav CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE pharmacy_cart_eav;

DROP TABLE IF EXISTS product_s_o_v;
DROP TABLE IF EXISTS product;
DROP TABLE IF EXISTS product_type_s_o;
DROP TABLE IF EXISTS options;
DROP TABLE IF EXISTS product_type;

-- Product categories (Face Mask, Hand Sanitizer, ...)
CREATE TABLE product_type (
  ID   INT(11) NOT NULL AUTO_INCREMENT,
  Type VARCHAR(200) NOT NULL,
  PRIMARY KEY (ID)
) ENGINE=InnoDB;

-- Attribute definitions (Size, Amount, Drug Strength, ...)
CREATE TABLE options (
  ID   INT(11) NOT NULL AUTO_INCREMENT,
  Name VARCHAR(20) NOT NULL,
  PRIMARY KEY (ID)
) ENGINE=InnoDB;

-- Which options belong to which product type (metadata table)
CREATE TABLE product_type_s_o (
  ID           INT(11) NOT NULL AUTO_INCREMENT,
  Product_Type INT(11) NOT NULL,
  Options      INT(11) NOT NULL,
  PRIMARY KEY (ID),
  FOREIGN KEY (Product_Type) REFERENCES product_type(ID) ON DELETE CASCADE,
  FOREIGN KEY (Options)      REFERENCES options(ID)      ON DELETE CASCADE
) ENGINE=InnoDB;

-- Entity: the products
CREATE TABLE product (
  id           INT(8) NOT NULL AUTO_INCREMENT,
  name         VARCHAR(255) NOT NULL,
  image        TEXT,
  Price        INT(11) NOT NULL,
  Product_Type INT(11) NOT NULL,
  PRIMARY KEY (id),
  FOREIGN KEY (Product_Type) REFERENCES product_type(ID)
) ENGINE=InnoDB;

-- Values: the actual value of each attribute for each product
CREATE TABLE product_s_o_v (
  ID                INT(11) NOT NULL AUTO_INCREMENT,
  Product_ID        INT(11) NOT NULL,
  Product_Type_S_O  INT(11) NOT NULL,
  Value             VARCHAR(50) NOT NULL,
  PRIMARY KEY (ID),
  FOREIGN KEY (Product_ID)       REFERENCES product(id)          ON DELETE CASCADE,
  FOREIGN KEY (Product_Type_S_O) REFERENCES product_type_s_o(ID) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- Data ----------
INSERT INTO product_type (ID, Type) VALUES
 (1,'Face Mask'), (2,'Hand Sanitizer'), (3,'Tablets'), (4,'Syrup');

INSERT INTO options (ID, Name) VALUES
 (1,'Amount'), (2,'Size'), (3,'Drug Strength'), (4,'Pills'), (5,'Expiry Date');

INSERT INTO product_type_s_o (ID, Product_Type, Options) VALUES
 (1,1,1),                 -- Face Mask: Amount
 (2,2,2), (3,2,1),        -- Hand Sanitizer: Size, Amount
 (4,3,3), (5,3,4), (6,3,5), -- Tablets: Drug Strength, Pills, Expiry Date
 (7,4,3), (8,4,2), (9,4,5); -- Syrup: Drug Strength, Size, Expiry Date

INSERT INTO product (id, name, image, Price, Product_Type) VALUES
 (1,'Face Mask with Filter',      'images/face-mask.svg',        10, 1),
 (2,'Hand Sanitizer',             'images/hand-sanitizer.svg',   20, 2),
 (3,'Hand Sanitizer Alcohol Free','images/sanitizer-free.svg',   20, 2),
 (4,'Panadol',                    'images/panadol.svg',          25, 3),
 (5,'Panadol Syrup',              'images/panadol-syrup.svg',    27, 4);

INSERT INTO product_s_o_v (ID, Product_ID, Product_Type_S_O, Value) VALUES
 (1, 1, 1, '20'),
 (2, 2, 2, '30ml'),  (3, 2, 3, '1'),
 (4, 3, 2, '30ml'),  (5, 3, 3, '1'),
 (6, 4, 4, '500mg'), (7, 4, 5, '12'),  (8, 4, 6, '6 Months'),
 (9, 5, 7, '120mg/5ml'), (10, 5, 8, '70ml'), (11, 5, 9, '1 week');
