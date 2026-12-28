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
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('apprenant', 'admin') NOT NULL DEFAULT 'apprenant',
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE lessons (
    id INT PRIMARY KEY AUTO_INCREMENT,
    course_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    position INT NOT NULL CHECK (position > 0),
    duration_minutes INT NOT NULL CHECK (duration_minutes > 0),
    UNIQUE (course_id, position),
    CONSTRAINT fk_lesson_course
        FOREIGN KEY (course_id)
        REFERENCES courses(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);

CREATE TABLE enrollments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    enrolled_at DATE NOT NULL DEFAULT (CURRENT_DATE),
    progress INT NOT NULL DEFAULT 0 CHECK (progress >= 0 AND progress <= 100),
    UNIQUE (user_id, course_id),
    CONSTRAINT fk_enrollment_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    CONSTRAINT fk_enrollment_course
        FOREIGN KEY (course_id)
        REFERENCES courses(id)
        ON DELETE RESTRICT
        ON UPDATE CASCADE
);