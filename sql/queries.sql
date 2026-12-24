USE skillnest;


SELECT
    c.id,
    c.titre,
    c.niveau,
    c.prix,
    cat.nom AS categorie
FROM courses c
INNER JOIN categories cat ON c.categorie_id = cat.id
WHERE c.etat = 'publie'
ORDER BY cat.nom, c.titre;

SELECT
    c.titre AS cours,
    l.position,
    l.title AS lecon,
    l.duration_minutes
FROM lessons l
INNER JOIN courses c ON l.course_id = c.id
WHERE l.course_id = 1
ORDER BY l.position ASC;

SELECT
    u.name AS apprenant,
    c.titre AS cours,
    e.enrolled_at,
    e.progress
FROM enrollments e
INNER JOIN users u ON e.user_id = u.id
INNER JOIN courses c ON e.course_id = c.id
WHERE u.email = 'youssef@skillnest.ma'
ORDER BY e.enrolled_at DESC, c.titre;



SELECT
    c.id,
    c.titre,
    COUNT(e.id) AS nb_inscrits
FROM courses c
LEFT JOIN enrollments e ON e.course_id = c.id
GROUP BY c.id, c.titre
ORDER BY nb_inscrits DESC, c.titre;

SELECT
    c.id,
    c.titre,
    COUNT(l.id) AS nb_lecons,
    COALESCE(SUM(l.duration_minutes), 0) AS duree_totale_minutes
FROM courses c
LEFT JOIN lessons l ON l.course_id = c.id
GROUP BY c.id, c.titre
ORDER BY duree_totale_minutes DESC, c.titre;

SELECT
    u.id,
    u.name,
    u.email,
    COUNT(e.id) AS nb_cours
FROM users u
INNER JOIN enrollments e ON e.user_id = u.id
WHERE u.role = 'apprenant'
GROUP BY u.id, u.name, u.email
HAVING COUNT(e.id) >= 2
ORDER BY nb_cours DESC, u.name;



SELECT
    c.id,
    c.titre,
    c.nbr_inscrits AS nbr_inscrits_v1_statique,
    COUNT(e.id) AS nbr_inscrits_v2_reel,
    (c.nbr_inscrits - COUNT(e.id)) AS ecart
FROM courses c
LEFT JOIN enrollments e ON e.course_id = c.id
GROUP BY c.id, c.titre, c.nbr_inscrits
ORDER BY ecart DESC, c.titre;