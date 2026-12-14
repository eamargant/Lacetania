DROP DATABASE IF EXISTS mini_mvc;
CREATE DATABASE mini_mvc
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE mini_mvc;

CREATE TABLE tasques (
    id  INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

INSERT INTO tasques (nom) VALUES
    ('Comprar pa'),
    ('Estudiar PHP'),
    ('Fer exercici'),
    ('Fer una presentació'),
    ('Preparar la defensa del projecte');
