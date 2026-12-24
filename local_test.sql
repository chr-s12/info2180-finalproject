-- For testing on your own computer only. Do not commit.
CREATE DATABASE IF NOT EXISTS dolphin_crm;
USE dolphin_crm;
CREATE TABLE IF NOT EXISTS users (id INT AUTO_INCREMENT PRIMARY KEY, firstname VARCHAR(50),
  lastname VARCHAR(50), password VARCHAR(255), email VARCHAR(100), role VARCHAR(20), created_at DATETIME);
CREATE TABLE IF NOT EXISTS contacts (id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(10),
  firstname VARCHAR(50), lastname VARCHAR(50), email VARCHAR(100), telephone VARCHAR(20),
  company VARCHAR(100), type VARCHAR(20), assigned_to INT, created_by INT,
  created_at DATETIME, updated_at DATETIME);
CREATE TABLE IF NOT EXISTS notes (id INT AUTO_INCREMENT PRIMARY KEY, contact_id INT,
  comment TEXT, created_by INT, created_at DATETIME);
INSERT INTO contacts (title, firstname, lastname, email, telephone, company, type, assigned_to, created_by, created_at, updated_at) VALUES
('Mr','Michael','Scott','michael.scott@paper.co','876-999-9999','The Paper Company','Sales Lead',1,1,NOW(),NOW()),
('Mr','Dwight','Schrute','dwight.schrute@paper.co','876-999-9998','The Paper Company','Support',1,1,NOW(),NOW()),
('Ms','Pam','Beesley','pam.beesley@dunder.co','876-999-9997','Dunder Mifflin','Support',2,1,NOW(),NOW());
