SET NAMES utf8mb4;



USE skillnest;

INSERT INTO categories (nom, description_) VALUES
('Développement Web', 'Création de sites et applications web modernes'),
('Data Science', 'Analyse de données, intelligence artificielle et machine learning'),
('Design UX/UI', 'Conception d interfaces utilisateur et prototypage'),
('DevOps & Cloud', 'Déploiement continu, conteneurisation et infrastructure cloud'),
('Marketing Digital', 'SEO, réseaux sociaux et stratégies d acquisition'),
('Langues', 'Apprentissage des langues étrangères pour le monde professionnel');

INSERT INTO courses (titre, description_courte, formateur, niveau, langue, duree_heures, prix, note, nbr_inscrits, etat, date_publication, categorie_id) VALUES
('Maîtriser React et Node.js', 'Créez des applications web full-stack de A à Z.', 'Youssef Bennani', 'intermediaire', 'fr', 24.5, 299.00, 4.8, 1250, 'publie', '2026-08-15', 1),
('JavaScript Moderne ES6+', 'Les fondamentaux avancés de JavaScript pour le web.', 'Youssef Bennani', 'debutant', 'fr', 14.0, 150.00, 4.7, 980, 'publie', '2026-09-02', 1),
('HTML5 et CSS3 : Le Guide Complet', 'Apprenez à structurer et styliser vos pages web.', 'Youssef Bennani', 'debutant', 'fr', 10.0, 0.00, 4.5, 3200, 'publie', '2026-07-10', 1),
('API REST sécurisées avec Express', 'Architecture backend robuste et authentification JWT.', 'Karim Tazi', 'avance', 'en', 18.5, 250.00, 4.9, 640, 'publie', '2026-10-12', 1),
('Introduction au Développement Web en Arabe', 'أساسيات برمجة وتصميم مواقع الويب للمبتدئين.', 'Omar Mansouri', 'debutant', 'ar', 12.0, 0.00, 4.6, 1800, 'publie', '2026-09-20', 1),

('Python pour la Data Science', 'Apprenez Pandas, NumPy et la visualisation de données.', 'Salma Alami', 'debutant', 'fr', 18.0, 220.00, 4.7, 980, 'publie', '2026-08-25', 2),
('Machine Learning en Pratique', 'Algorithmes supervisés et non supervisés avec Scikit-Learn.', 'Salma Alami', 'intermediaire', 'fr', 28.0, 350.00, 4.8, 720, 'publie', '2026-10-05', 2),
('Deep Learning avec PyTorch', 'Réseaux de neurones profonds et vision par ordinateur.', 'Salma Alami', 'avance', 'en', 35.0, 450.00, 4.9, 410, 'publie', '2026-11-18', 2),
('SQL et Bases de Données Relationnelles', 'Maîtrisez les requêtes analytiques et la modélisation.', 'Karim Tazi', 'debutant', 'fr', 15.0, 120.00, 4.6, 1500, 'publie', '2026-09-14', 2),
('Analyse de Données avec Excel', 'Tableaux croisés dynamiques et formules avancées.', 'Salma Alami', 'debutant', 'ar', 8.5, 0.00, NULL, 530, 'publie', '2026-11-01', 2),

('Design Systems sur Figma', 'Structurez des interfaces modernes et réutilisables.', 'Sofia Mansouri', 'intermediaire', 'fr', 12.5, 180.00, 4.8, 1540, 'publie', '2026-08-30', 3),
('Bases de l Ergonomie Web (UX)', 'Comprendre les besoins utilisateurs et créer des wireframes.', 'Sofia Mansouri', 'debutant', 'fr', 9.0, 0.00, 4.4, 2100, 'publie', '2026-07-22', 3),
('Prototypage Avancé et Micro-interactions', 'Donnez vie à vos maquettes avec des animations fluides.', 'Sofia Mansouri', 'avance', 'en', 16.0, 240.00, 4.7, 390, 'publie', '2026-11-25', 3),
('Identité Visuelle et Typographie', 'Choisir les bonnes polices et palettes de couleurs.', 'Sofia Mansouri', 'debutant', 'fr', 11.0, 140.00, NULL, 0, 'brouillon', NULL, 3),

('Docker et Kubernetes en Pratique', 'Déployez et orchestrez vos conteneurs en production.', 'Nadia Idrissi', 'avance', 'en', 30.0, 380.00, 4.9, 640, 'publie', '2026-10-19', 4),
('Linux et Administration Système', 'Maîtrisez la ligne de commande et les scripts Bash.', 'Nadia Idrissi', 'debutant', 'fr', 16.5, 160.00, 4.7, 1120, 'publie', '2026-09-08', 4),
('CI/CD avec GitHub Actions', 'Automatisez vos tests et vos déploiements.', 'Nadia Idrissi', 'intermediaire', 'fr', 10.5, 190.00, 4.5, 580, 'publie', '2026-11-10', 4),
('Architecture Cloud AWS', 'Déployer des infrastructures scalables sur Amazon Web Services.', 'Nadia Idrissi', 'avance', 'en', 25.0, 400.00, NULL, 0, 'brouillon', NULL, 4),


('SEO : Référencement Naturel', 'Positionnez votre site en première page de Google.', 'Mehdi Chraibi', 'debutant', 'fr', 13.0, 170.00, 4.6, 890, 'publie', '2026-08-12', 5),
('Publicité Facebook et Instagram Ads', 'Créez des campagnes rentables et ciblez votre audience.', 'Mehdi Chraibi', 'intermediaire', 'fr', 14.5, 210.00, 4.3, 670, 'publie', '2026-10-28', 5),
('Stratégie de Contenu en Arabe', 'كتابة المحتوى التسويقي وبناء العلامة التجارية.', 'Omar Mansouri', 'debutant', 'ar', 9.5, 0.00, 4.5, 1450, 'publie', '2026-09-29', 5),
('Email Marketing et Automatisation', 'Convertissez vos prospects grâce à des séquences efficaces.', 'Mehdi Chraibi', 'intermediaire', 'fr', 11.5, 150.00, NULL, 0, 'brouillon', NULL, 5),


('Anglais Technique pour Développeurs', 'Vocabulaire IT, lecture de documentation et entretiens.', 'Sarah Jenkins', 'intermediaire', 'en', 20.0, 190.00, 4.9, 1760, 'publie', '2026-07-18', 6),
('Français Professionnel et Communication', 'Rédiger des emails et réussir ses présentations.', 'Claire Dupont', 'debutant', 'fr', 15.0, 130.00, 4.6, 920, 'publie', '2026-10-01', 6),
('Anglais des Affaires (Business English)', 'Négociation et réunions internationales.', 'Sarah Jenkins', 'avance', 'en', 22.0, 260.00, NULL, 0, 'brouillon', NULL, 6);





INSERT INTO users (name, email, password, role) VALUES
('Admin SkillNest', 'admin@skillnest.ma', '<HASH_ICI>', 'admin');

INSERT INTO users (name, email, password) VALUES
('Youssef Amrani',  'youssef@skillnest.ma', '<HASH_ICI>'),
('Salma Benali',    'salma@skillnest.ma',   '<HASH_ICI>'),
('Omar Tazi',       'omar@skillnest.ma',    '<HASH_ICI>'),
('Khadija Idrissi', 'khadija@skillnest.ma', '<HASH_ICI>'),
('Amine Fassi',     'amine@skillnest.ma',   '<HASH_ICI>'),
('Nadia Berrada',   'nadia@skillnest.ma',   '<HASH_ICI>'),
('Hamza Lahlou',    'hamza@skillnest.ma',   '<HASH_ICI>'),
('Meryem Chraibi',  'meryem@skillnest.ma',  '<HASH_ICI>');

INSERT INTO lessons (course_id, title, position, duration_minutes) VALUES
(1, 'Introduction et objectifs',        1, 15),
(1, 'Concepts de base',                 2, 25),
(1, 'Mini-projet pratique',             3, 40),
(2, 'Installation de l environnement',  1, 10),
(2, 'Premiers exercices guidés',        2, 30),
(2, 'Bonnes pratiques',                 3, 20),

(3, 'Présentation du module',           1, 12),
(3, 'Mise en pratique',                 2, 35),
(3, 'Correction et bilan',              3, 18),
(4, 'Découverte des outils',            1, 15),
(4, 'Atelier étape par étape',          2, 45),
(4, 'Aller plus loin',                  3, 25),

(5, 'Les fondamentaux',                 1, 20),
(5, 'Cas concret en entreprise',        2, 30),
(5, 'Quiz et récapitulation',           3, 15),

(6, 'Préparation du projet',            1, 15),
(6, 'Développement de la fonctionnalité', 2, 50),
(6, 'Tests et déploiement',             3, 20);

INSERT INTO enrollments (user_id, course_id, progress) VALUES
(2, 1, 100), 
(2, 2, 60),  
(2, 3, 20),  
(2, 6, 10),
(3, 1, 80),  
(3, 2, 40),  
(3, 5, 10),
(4, 1, 50),  
(4, 3, 100), 
(4, 6, 30),
(5, 2, 75),  
(5, 4, 25),  
(5, 5, 0),
(6, 1, 100), 
(6, 4, 50),  
(6, 3, 25),
(7, 2, 30),  
(7, 3, 15),
(8, 5, 90),
(9, 1, 40); 