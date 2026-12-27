<?php
session_start();
require_once './config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT c.id, c.titre, c.niveau, cat.nom AS categorie_nom, e.enrolled_at, e.progress
    FROM enrollments e
    INNER JOIN courses c ON e.course_id = c.id
    INNER JOIN categories cat ON c.categorie_id = cat.id
    WHERE e.user_id = ?
    ORDER BY e.enrolled_at DESC, c.titre
");
$stmt->execute([$_SESSION['user_id']]);
$my_courses = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes cours - SkillNest</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="brand">SkillNest</a>
            <div class="nav-links">
                <a href="index.php">Catalogue</a>
                <a href="my_courses.php">Mes cours</a>
                <?php if ($_SESSION['user_role'] === 'admin'): ?>
                    <a href="admin_add_course.php">Admin</a>
                <?php endif; ?>
                <span class="user-greeting">Bonjour, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
                <a href="logout.php" class="btn btn-outline">Déconnexion</a>
            </div>
        </div>
    </nav>

    <main class="container">
        <header class="page-header">
            <div>
                <h1>Mes cours</h1>
                <p>Suivez votre progression sur vos formations inscrites.</p>
            </div>
        </header>

        <?php if (empty($my_courses)): ?>
            <div class="empty-state">
                <p>Vous n'êtes inscrit à aucun cours pour le moment.</p>
                <a href="index.php" class="btn btn-primary" style="margin-top: 1rem;">Découvrir le catalogue</a>
            </div>
        <?php else: ?>
            <section class="courses-grid">
                <?php foreach ($my_courses as $course): ?>
                    <article class="course-card">
                        <div>
                            <div class="card-badges">
                                <span class="badge badge-category"><?= htmlspecialchars($course['categorie_nom']) ?></span>
                                <span class="badge badge-level"><?= htmlspecialchars($course['niveau']) ?></span>
                            </div>
                            <h2 class="course-title"><?= htmlspecialchars($course['titre']) ?></h2>
                            <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 1rem;">
                                Inscrit le : <?= htmlspecialchars($course['enrolled_at']) ?>
                            </p>

                            <div style="margin-bottom: 1rem;">
                                <div style="display:flex; justify-content:space-between; font-size:0.85rem; margin-bottom:0.25rem;">
                                    <span>Progression</span>
                                    <strong><?= (int)$course['progress'] ?>%</strong>
                                </div>
                                <div style="width:100%; height:8px; background:#e2e8f0; border-radius:999px; overflow:hidden;">
                                    <div style="width:<?= (int)$course['progress'] ?>%; height:100%; background:var(--primary);"></div>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer">
                            <a href="course.php?id=<?= (int)$course['id'] ?>" class="btn btn-primary" style="width:100%;">
                                Continuer le cours
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>

</body>
</html>