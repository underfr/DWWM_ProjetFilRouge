/*----------------
Création de la BDD
----------------*/

CREATE DATABASE IF NOT EXISTS portfolio CHARSET utf8mb4;

USE portfolio;

CREATE TABLE IF NOT EXISTS roles (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL UNIQUE
)ENGINE=innoDB;

CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    login VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(100) NOT NULL,
    lastname VARCHAR(50) NOT NULL,
    firstname VARCHAR(50) NOT NULL,
    mail VARCHAR(255) NOT NULL UNIQUE,
    id_role INT NOT NULL,
    CONSTRAINT fk_users_roles FOREIGN KEY (id_role) REFERENCES roles(id)
)ENGINE=innoDB;

CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(50) NOT NULL UNIQUE
)ENGINE=innoDB;

CREATE TABLE IF NOT EXISTS photos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT NOT NULL,
    link VARCHAR(255) NOT NULL UNIQUE,
    alt TEXT NOT NULL,
    visible BOOLEAN DEFAULT TRUE,
    date_upload DATETIME DEFAULT CURRENT_TIMESTAMP,
    id_category INT NOT NULL,
    id_user INT NOT NULL,
    CONSTRAINT fk_photos_users FOREIGN KEY (id_user) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_photos_categories FOREIGN KEY (id_category) REFERENCES categories(id)
)ENGINE=innoDB;

CREATE TABLE IF NOT EXISTS albums (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL UNIQUE,
    description TEXT NOT NULL,
    visible BOOLEAN DEFAULT TRUE,
    id_category INT NOT NULL,
    id_user INT NOT NULL,
    CONSTRAINT fk_albums_users FOREIGN KEY (id_user) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_albums_categorie FOREIGN KEY (id_category) REFERENCES categories(id)
)ENGINE=innoDB;

CREATE TABLE IF NOT EXISTS albums_photos (
    id_photo INT,
    id_album INT,
    PRIMARY KEY (id_photo,id_album),
    CONSTRAINT fk_albums_photos_photos FOREIGN KEY (id_photo) REFERENCES photos(id),
    CONSTRAINT fk_albums_photos_albums FOREIGN KEY (id_album) REFERENCES albums(id) ON DELETE CASCADE
)ENGINE=innoDB;