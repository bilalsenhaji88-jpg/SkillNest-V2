<?php
session_start();
require_once './config/database.php';

// Protection : seuls les administrateurs connectés peuvent accéder à cette page
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$categories = $pdo->query("SELECT id, nom FROM categories ORDER BY nom")->fetchAll();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre'] ?? '');
    $description_courte = trim($_POST['description_courte'] ?? '');
    $formateur = trim($_POST['formateur'] ?? '');
    $niveau = $_POST['niveau'] ?? 'debutant';
    $langue = $_POST['langue'] ?? 'fr';
    $duree_heures = filter_input(INPUT_POST, 'duree_heures', FILTER_VALIDATE_FLOAT);
    $prix = filter_input(INPUT_POST, 'prix', FILTER_VALIDATE_FLOAT);
    $etat = $_POST['etat'] ?? 'brouillon';
    $categorie_id = filter_input(INPUT_POST, 'categorie_id', FILTER_VALIDATE_INT);

    if ($titre === '' || $description_courte === '' || $formateur === '' || !$duree_heures || $duree_heures <= 0 || $prix === false || $prix < 0 || !$categorie_id) {
        $error = "Veuillez remplir correctement tous les champs obligatoires.";
    } else {
        $date_publication = ($etat === 'publie') ? date('Y-m-d') : null;

        try {
            $stmt = $pdo->prepare("
                INSERT INTO courses (titre, description_courte, formateur, niveau, langue, duree_heures, prix, etat, date_publication, categorie_id)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $titre,
                $description_courte,
                $formateur,
                $niveau,
                $langue,
                $duree_heures,
                $prix,
                $etat,
                $date_publication,
                $categorie_id
            ]);
            $success = "Le cours « " . $titre . " » a été ajouté avec succès !";
        } catch (PDOException $e) {
            $error = "Erreur lors de l'ajout du cours.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Ajouter un cours - SkillNest</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="brand">SkillNest</a>
            <div class="nav-links">
                <a href="index.php">Catalogue</a>
                <a href="my_courses.php">Mes cours</a>
                <a href="admin_add_course.php">Admin</a>
                <span class="user-greeting">Bonjour, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
                <a href="logout.php" class="btn btn-outline">Déconnexion</a>
            </div>
        </div>
    </nav>

    <main class="container" style="max-width: 680px;">
        <div class="course-card">
            <h1 style="margin-bottom: 0.5rem;">Ajouter un nouveau cours</h1>
            <p style="color: var(--text-muted); margin-bottom: 1.5rem;">Espace réservé à l'administrateur.</p>

            <?php if ($error): ?>
                <div style="background: #fee2e2; color: #991b1b; padding: 0.75rem; border-radius: 8px; margin-bottom: 1rem;">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div style="background: #dcfce7; color: #166534; padding: 0.75rem; border-radius: 8px; margin-bottom: 1rem;">
                    <?= htmlspecialchars($success) ?>
                    <br><a href="index.php"><strong>Voir le catalogue →</strong></a>
                </div>
            <?php endif; ?>

            <form method="POST" style="display: flex; flex-direction: column; gap: 1rem;">
                <div>
                    <label for="titre" style="display:block; font-weight:600; margin-bottom:0.35rem;">Titre du cours</label>
                    <input type="text" id="titre" name="titre" required
                        style="width:100%; padding:0.65rem; border:1px solid var(--border); border-radius:8px;">
                </div>

                <div>
                    <label for="description_courte" style="display:block; font-weight:600; margin-bottom:0.35rem;">Description courte</label>
                    <textarea id="description_courte" name="description_courte" rows="3" required
                        style="width:100%; padding:0.65rem; border:1px solid var(--border); border-radius:8px;"></textarea>
                </div>

                <div>
                    <label for="formateur" style="display:block; font-weight:600; margin-bottom:0.35rem;">Formateur</label>
                    <input type="text" id="formateur" name="formateur" required
                        style="width:100%; padding:0.65rem; border:1px solid var(--border); border-radius:8px;">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div>
                        <label for="categorie_id" style="display:block; font-weight:600; margin-bottom:0.35rem;">Catégorie</label>
                        <select id="categorie_id" name="categorie_id" required
                            style="width:100%; padding:0.65rem; border:1px solid var(--border); border-radius:8px; background:#fff;">
                            <?php foreach ($categories as $cat): ?>
                                <option value="<?= (int)$cat['id'] ?>"><?= htmlspecialchars($cat['nom']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label for="niveau" style="display:block; font-weight:600; margin-bottom:0.35rem;">Niveau</label>
                        <select id="niveau" name="niveau"
                            style="width:100%; padding:0.65rem; border:1px solid var(--border); border-radius:8px; background:#fff;">
                            <option value="debutant">Débutant</option>
                            <option value="intermediaire">Intermédiaire</option>
                            <option value="avance">Avancé</option>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 1rem;">
                    <div>
                        <label for="langue" style="display:block; font-weight:600; margin-bottom:0.35rem;">Langue</label>
                        <select id="langue" name="langue"
                            style="width:100%; padding:0.65rem; border:1px solid var(--border); border-radius:8px; background:#fff;">
                            <option value="fr">Français</option>
                            <option value="ar">Arabe</option>
                            <option value="en">Anglais</option>
                        </select>
                    </div>

                    <div>
                        <label for="duree_heures" style="display:block; font-weight:600; margin-bottom:0.35rem;">Durée (heures)</label>
                        <input type="number" step="0.5" min="0.5" id="duree_heures" name="duree_heures" required
                            style="width:100%; padding:0.65rem; border:1px solid var(--border); border-radius:8px;">
                    </div>

                    <div>
                        <label for="prix" style="display:block; font-weight:600; margin-bottom:0.35rem;">Prix (MAD)</label>
                        <input type="number" step="0.01" min="0" id="prix" name="prix" value="0" required
                            style="width:100%; padding:0.65rem; border:1px solid var(--border); border-radius:8px;">
                    </div>
                </div>

                <div>
                    <label for="etat" style="display:block; font-weight:600; margin-bottom:0.35rem;">État</label>
                    <select id="etat" name="etat"
                        style="width:100%; padding:0.65rem; border:1px solid var(--border); border-radius:8px; background:#fff;">
                        <option value="brouillon">Brouillon</option>
                        <option value="publie">Publié</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.75rem; margin-top: 0.5rem;">
                    Enregistrer le cours
                </button>
            </form>
        </div>
    </main>

</body>
</html>