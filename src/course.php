<?php
session_start();
require_once './config/database.php';

$course_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$course_id) {
    header('Location: index.php');
    exit;
}

$message = '';
$message_type = '';

// Traitement de l'inscription (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['enroll'])) {
    if (!isset($_SESSION['user_id'])) {
        header('Location: login.php');
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO enrollments (user_id, course_id) VALUES (?, ?)");
        $stmt->execute([$_SESSION['user_id'], $course_id]);
        $message = "Félicitations ! Vous êtes maintenant inscrit à ce cours.";
        $message_type = 'success';
    } catch (PDOException $e) {
        if (isset($e->errorInfo[1]) && $e->errorInfo[1] === 1062) {
            $message = "Vous êtes déjà inscrit à ce cours.";
            $message_type = 'warning';
        } else {
            $message = "Une erreur est survenue lors de l'inscription.";
            $message_type = 'error';
        }
    }
}

// Récupérer les informations du cours publié
$stmt = $pdo->prepare("
    SELECT c.*, cat.nom AS categorie_nom
    FROM courses c
    INNER JOIN categories cat ON c.categorie_id = cat.id
    WHERE c.id = ? AND c.etat = 'publie'
");
$stmt->execute([$course_id]);
$course = $stmt->fetch();

if (!$course) {
    die("Cours introuvable ou non publié.");
}

// Récupérer les leçons dans l'ordre
$stmtLessons = $pdo->prepare("
    SELECT * FROM lessons
    WHERE course_id = ?
    ORDER BY position ASC
");
$stmtLessons->execute([$course_id]);
$lessons = $stmtLessons->fetchAll();

// Vérifier si l'utilisateur connecté est déjà inscrit
$is_enrolled = false;
if (isset($_SESSION['user_id'])) {
    $stmtCheck = $pdo->prepare("SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?");
    $stmtCheck->execute([$_SESSION['user_id'], $course_id]);
    $is_enrolled = (bool)$stmtCheck->fetch();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($course['titre']) ?> - SkillNest</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="brand">SkillNest</a>
            <div class="nav-links">
                <a href="index.php">Catalogue</a>
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="my_courses.php">Mes cours</a>
                    <?php if ($_SESSION['user_role'] === 'admin'): ?>
                        <a href="admin_add_course.php">Admin</a>
                    <?php endif; ?>
                    <span class="user-greeting">Bonjour, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
                    <a href="logout.php" class="btn btn-outline">Déconnexion</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-outline">Connexion</a>
                    <a href="register.php" class="btn btn-primary">Inscription</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <main class="container">
        <p style="margin-bottom: 1rem;">
            <a href="index.php">&larr; Retour au catalogue</a>
        </p>

        <article class="course-card" style="margin-bottom: 2rem;">
            <div class="card-badges">
                <span class="badge badge-category"><?= htmlspecialchars($course['categorie_nom']) ?></span>
                <span class="badge badge-level"><?= htmlspecialchars($course['niveau']) ?></span>
            </div>

            <h1 class="course-title" style="font-size: 1.8rem;"><?= htmlspecialchars($course['titre']) ?></h1>
            <p class="course-desc"><?= htmlspecialchars($course['description_courte']) ?></p>

            <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 1.25rem;">
                <strong>Formateur :</strong> <?= htmlspecialchars($course['formateur']) ?> |
                <strong>Durée :</strong> <?= htmlspecialchars($course['duree_heures']) ?> h |
                <strong>Langue :</strong> <?= strtoupper(htmlspecialchars($course['langue'])) ?>
            </p>

            <?php if ($message): ?>
                <div style="padding: 0.75rem 1rem; border-radius: 8px; margin-bottom: 1rem;
                    background: <?= $message_type === 'success' ? '#dcfce7; color: #166534;' : ($message_type === 'warning' ? '#fef9c3; color: #854d0e;' : '#fee2e2; color: #991b1b;') ?>">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <div class="card-footer">
                <?php if ((float)$course['prix'] == 0): ?>
                    <span class="course-price free">Gratuit</span>
                <?php else: ?>
                    <span class="course-price"><?= htmlspecialchars($course['prix']) ?> MAD</span>
                <?php endif; ?>

                <?php if (!isset($_SESSION['user_id'])): ?>
                    <a href="login.php" class="btn btn-primary">Connectez-vous pour vous inscrire</a>
                <?php elseif ($is_enrolled): ?>
                    <a href="my_courses.php" class="btn btn-outline">Déjà inscrit — Voir mes cours</a>
                <?php else: ?>
                    <form method="POST">
                        <button type="submit" name="enroll" class="btn btn-primary">S'inscrire à ce cours</button>
                    </form>
                <?php endif; ?>
            </div>
        </article>

        <section class="course-card">
            <h2 style="margin-bottom: 1rem;">Programme du cours (<?= count($lessons) ?> leçons)</h2>

            <?php if (empty($lessons)): ?>
                <p style="color: var(--text-muted);">Aucune leçon n'a encore été ajoutée à ce cours.</p>
            <?php else: ?>
                <ul style="list-style: none;">
                    <?php foreach ($lessons as $lesson): ?>
                        <li style="display: flex; justify-content: space-between; padding: 0.85rem 0; border-bottom: 1px solid var(--border);">
                            <span>
                                <strong><?= (int)$lesson['position'] ?>.</strong>
                                <?= htmlspecialchars($lesson['title']) ?>
                            </span>
                            <span style="color: var(--text-muted); font-size: 0.9rem;">
                                <?= (int)$lesson['duration_minutes'] ?> min
                            </span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </section>
    </main>

</body>
</html>