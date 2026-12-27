<?php
session_start();
require_once './config/database.php';

$categorie_id = filter_input(INPUT_GET, 'categorie_id', FILTER_VALIDATE_INT);

// Récupérer toutes les catégories pour le filtre
$categories = $pdo->query("SELECT id, nom FROM categories ORDER BY nom")->fetchAll();

// Récupérer les cours publiés
if ($categorie_id) {
    $sql = "SELECT c.*, cat.nom AS categorie_nom
            FROM courses c
            INNER JOIN categories cat ON c.categorie_id = cat.id
            WHERE c.etat = 'publie' AND c.categorie_id = ?
            ORDER BY c.titre";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$categorie_id]);
} else {
    $sql = "SELECT c.*, cat.nom AS categorie_nom
            FROM courses c
            INNER JOIN categories cat ON c.categorie_id = cat.id
            WHERE c.etat = 'publie'
            ORDER BY cat.nom, c.titre";
    $stmt = $pdo->query($sql);
}

$courses = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillNest - Catalogue des cours</title>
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
        <header class="page-header">
            <div>
                <h1>Catalogue des cours</h1>
                <p>Développez vos compétences avec nos formations pratiques.</p>
            </div>

            <form method="GET" action="index.php" class="filter-form">
                <label for="categorie_id">Catégorie :</label>
                <select name="categorie_id" id="categorie_id" onchange="this.form.submit()">
                    <option value="">Toutes les catégories</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= (int)$cat['id'] ?>" <?= ($categorie_id === (int)$cat['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </form>
        </header>

        <?php if (empty($courses)): ?>
            <div class="empty-state">
                <p>Aucun cours disponible dans cette catégorie pour le moment.</p>
            </div>
        <?php else: ?>
            <section class="courses-grid">
                <?php foreach ($courses as $course): ?>
                    <article class="course-card">
                        <div>
                            <div class="card-badges">
                                <span class="badge badge-category"><?= htmlspecialchars($course['categorie_nom']) ?></span>
                                <span class="badge badge-level"><?= htmlspecialchars($course['niveau']) ?></span>
                            </div>
                            <h2 class="course-title"><?= htmlspecialchars($course['titre']) ?></h2>
                            <p class="course-desc"><?= htmlspecialchars($course['description_courte']) ?></p>
                        </div>

                        <div class="card-footer">
                            <?php if ((float)$course['prix'] == 0): ?>
                                <span class="course-price free">Gratuit</span>
                            <?php else: ?>
                                <span class="course-price"><?= htmlspecialchars($course['prix']) ?> MAD</span>
                            <?php endif; ?>

                            <a href="course.php?id=<?= (int)$course['id'] ?>" class="btn btn-primary">
                                Voir le cours
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>

</body>
</html>