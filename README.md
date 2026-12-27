# SkillNest V2 — Plateforme de Formation en Ligne

![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.x-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?style=flat-square&logo=docker&logoColor=white)
![PDO](https://img.shields.io/badge/Security-PDO%20%7C%20Bcrypt%20%7C%20XSS-success?style=flat-square)

**SkillNest V2** est une plateforme web de e-learning développée avec **PHP (PDO)**, **MySQL** et **Docker**. Cette deuxième version fait évoluer le catalogue initial en ajoutant la gestion des utilisateurs, les leçons ordonnées, les inscriptions avec suivi de progression, ainsi qu'un espace d'administration sécurisé.

---

## Fonctionnalités

### Espace Visiteur
- Consulter le catalogue des cours publiés (`index.php`).
- Filtrer les cours par catégorie via une requête `GET`.
- Consulter la fiche détaillée d'un cours et son programme de leçons (`course.php`).
- Créer un compte apprenant (`register.php`) ou se connecter (`login.php`).

### Espace Apprenant
- S'inscrire à un cours publié (protection contre les doublons).
- Consulter la liste de ses cours et sa progression dans **Mes cours** (`my_courses.php`).
- Se déconnecter de manière sécurisée (`logout.php`).

### Espace Administrateur
- Accès protégé par vérification du rôle (`role === 'admin'`).
- Ajouter de nouveaux cours (brouillon ou publié) via `admin_add_course.php`.

---

## Architecture de la Base de Données

La base de données `skillnest` repose sur **5 tables relationnelles** avec intégrité référentielle :

| Table | Rôle | Contraintes principales |
| :--- | :--- | :--- |
| `categories` | Catégories des formations | `nom UNIQUE` |
| `courses` | Catalogue des cours | `FOREIGN KEY (categorie_id)` `ON DELETE RESTRICT`, `CHECK` (durée, prix, note) |
| `users` | Comptes utilisateurs | `email UNIQUE`, `role ENUM('apprenant', 'admin')` |
| `lessons` | Leçons ordonnées d'un cours (1:N) | `UNIQUE (course_id, position)`, `ON DELETE CASCADE` |
| `enrollments` | Inscriptions et progression (N:N) | `UNIQUE (user_id, course_id)`, `ON DELETE RESTRICT` |

---

## Sécurité Implémentée

- **Injection SQL** : Utilisation systématique de **requêtes préparées PDO** (`prepare` / `execute`) pour toutes les entrées utilisateur et de `filter_input()` pour la validation des paramètres.
- **Faille XSS** : Échappement de toutes les données affichées avec `htmlspecialchars()`.
- **Mots de passe** : Hachage sécurisé avec `password_hash(..., PASSWORD_DEFAULT)` et vérification avec `password_verify()`.
- **Contrôle d'accès (RBAC)** : Gestion des sessions PHP (`session_start()`) avec redirection automatique pour les pages protégées (`my_courses.php`, `admin_add_course.php`).

---

## Structure du Projet

```text
skillnest-v2/
├── docker-compose.yml
├── Dockerfile
├── sql/
│   ├── schema.sql          # Structure des 5 tables
│   └── seed.sql            # Données de test
└── src/
    ├── assets/
    │   └── style.css       # Design Dark Mode & Glassmorphism responsive
    ├── config/
    │   └── database.php    # Connexion PDO centralisée
    ├── index.php           # Catalogue et filtre par catégorie
    ├── course.php          # Détails du cours, leçons et inscription
    ├── register.php        # Inscription utilisateur
    ├── login.php           # Connexion et création de session
    ├── logout.php          # Déconnexion
    ├── my_courses.php      # Espace apprenant
    └── admin_add_course.php # Ajout de cours (Admin)
```

---

## Installation et Lancement (Docker)

1. **Cloner le projet**
   ```bash
   git clone <url-du-depot>
   cd skillnest-v2
   ```

2. **Démarrer les conteneurs**
   ```bash
   docker compose up -d --build
   ```

3. **Vérifier les tables MySQL**
   ```bash
   docker exec -it skillnest-v2-db mysql -uroot -proot -e "USE skillnest; SHOW TABLES;"
   ```

4. **Accéder à l'application**
   Ouvrez votre navigateur à l'adresse : [http://localhost:8080](http://localhost:8080)

> **Réinitialisation complète de la base de données** (si vous modifiez `schema.sql` ou `seed.sql`) :
> ```bash
> docker compose down -v
> docker compose up -d --build
> ```

---

## Compte Administrateur (Test)

- **Email** : `admin@skillnest.ma`
- **Mot de passe** : `Password123!` *(à définir via `password_hash()` dans `sql/seed.sql`)*

---

## Tests de Validation Effectués

- **Inscription / Connexion** : Création d'un compte, hachage vérifié en base, connexion/déconnexion fonctionnelles.
- **Double inscription** : Empêchée par la contrainte `UNIQUE (user_id, course_id)`.
- **Contrôle d'accès** : Un visiteur ou un `apprenant` accédant à `admin_add_course.php` est redirigé vers `login.php`.
- **Test Injection SQL** : Saisie de `' OR '1'='1` dans `login.php` et `course.php?id=' OR '1'='1` → bloquée proprement par PDO.
