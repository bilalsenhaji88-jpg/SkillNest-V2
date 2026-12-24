SET NAMES utf8mb4;

DROP DATABASE IF EXISTS skillnest;
CREATE DATABASE skillnest;
USE skillnest;


CREATE TABLE categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL UNIQUE,
    description_ TEXT,
    date_creation DATE NOT NULL DEFAULT (CURRENT_DATE)
);


CREATE TABLE courses (
    id INT PRIMARY KEY AUTO_INCREMENT,
    titre VARCHAR(150) NOT NULL,
    description_courte TEXT NOT NULL,
    formateur VARCHAR(100) NOT NULL,
    niveau ENUM('debutant', 'intermediaire', 'avance') NOT NULL,
    langue ENUM('fr', 'ar', 'en') NOT NULL DEFAULT 'fr',
    duree_heures DECIMAL(5,2) NOT NULL CHECK (duree_heures > 0),
    prix DECIMAL(10,2) NOT NULL DEFAULT 0.00 CHECK (prix >= 0),
    note DECIMAL(2,1) DEFAULT NULL CHECK (note >= 0 AND note <= 5),
    nbr_inscrits INT NOT NULL DEFAULT 0 CHECK (nbr_inscrits >= 0),
    etat ENUM('publie', 'brouillon') NOT NULL DEFAULT 'brouillon',
    date_publication DATE DEFAULT NULL,
    categorie_id INT NOT NULL,
    CONSTRAINT fk_course_category
        FOREIGN KEY (categorie_id)
        REFERENCES categories(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);

CREATE TABLE users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(100) NOT NULL,
    email       VARCHAR(150) NOT NULL,
    password    VARCHAR(255) NOT NULL,
    role        ENUM('apprenant', 'admin') NOT NULL DEFAULT 'apprenant',
    created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT uq_users_email UNIQUE (email)
);

CREATE TABLE lessons (
    id                INT AUTO_INCREMENT PRIMARY KEY,
    course_id         INT NOT NULL,
    title             VARCHAR(150) NOT NULL,
    position          INT NOT NULL,
    duration_minutes  INT NOT NULL,
    CONSTRAINT chk_lessons_position CHECK (position > 0),
    CONSTRAINT chk_lessons_duration CHECK (duration_minutes > 0),
    CONSTRAINT uq_lessons_course_position UNIQUE (course_id, position),
    CONSTRAINT fk_lessons_course
        FOREIGN KEY (course_id) REFERENCES courses (id)
        ON DELETE CASCADE
);

CREATE TABLE enrollments (
    id           INT AUTO_INCREMENT PRIMARY KEY,
    user_id      INT NOT NULL,
    course_id    INT NOT NULL,
    enrolled_at  DATE NOT NULL DEFAULT (CURDATE()),
    progress     INT NOT NULL DEFAULT 0,
    CONSTRAINT chk_enrollments_progress CHECK (progress BETWEEN 0 AND 100),
    CONSTRAINT uq_enrollments_user_course UNIQUE (user_id, course_id),
    CONSTRAINT fk_enrollments_user
        FOREIGN KEY (user_id) REFERENCES users (id)
        ON DELETE CASCADE,
    CONSTRAINT fk_enrollments_course
        FOREIGN KEY (course_id) REFERENCES courses (id)
        ON DELETE RESTRICT
);