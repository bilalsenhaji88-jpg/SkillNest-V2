<?php
session_start();
require_once './config/database.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || $email === '' || $password === '') {
        $error = "Tous les champs sont obligatoires.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "L'adresse email n'est pas valide.";
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        try {
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'apprenant')");
            $stmt->execute([$name, $email, $hashed_password]);
            $success = "Compte créé avec succès ! Vous pouvez maintenant vous connecter.";
        } catch (PDOException $e) {
            if (isset($e->errorInfo[1]) && $e->errorInfo[1] === 1062) {
                $error = "Cette adresse email est déjà utilisée.";
            } else {
                $error = "Une erreur est survenue lors de l'inscription.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription - SkillNest</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="brand">SkillNest</a>
            <div class="nav-links">
                <a href="index.php">Catalogue</a>
                <a href="login.php" class="btn btn-outline">Connexion</a>
            </div>
        </div>
    </nav>

    <main class="container" style="max-width: 480px;">
        <div class="course-card">
            <h1 style="margin-bottom: 0.5rem;">Créer un compte</h1>
            <p style="color: var(--text-muted); margin-bottom: 1.5rem;">Rejoignez SkillNest pour suivre vos cours.</p>

            <?php if ($error): ?>
                <div style="background: #fee2e2; color: #991b1b; padding: 0.75rem; border-radius: 8px; margin-bottom: 1rem;">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div style="background: #dcfce7; color: #166534; padding: 0.75rem; border-radius: 8px; margin-bottom: 1rem;">
                    <?= htmlspecialchars($success) ?>
                    <br><a href="login.php"><strong>Se connecter →</strong></a>
                </div>
            <?php endif; ?>

            <form method="POST" style="display: flex; flex-direction: column; gap: 1rem;">
                <div>
                    <label for="name" style="display:block; font-weight:600; margin-bottom:0.35rem;">Nom complet</label>
                    <input type="text" id="name" name="name" required
                        style="width:100%; padding:0.65rem; border:1px solid var(--border); border-radius:8px;">
                </div>

                <div>
                    <label for="email" style="display:block; font-weight:600; margin-bottom:0.35rem;">Adresse email</label>
                    <input type="email" id="email" name="email" required
                        style="width:100%; padding:0.65rem; border:1px solid var(--border); border-radius:8px;">
                </div>

                <div>
                    <label for="password" style="display:block; font-weight:600; margin-bottom:0.35rem;">Mot de passe</label>
                    <input type="password" id="password" name="password" required
                        style="width:100%; padding:0.65rem; border:1px solid var(--border); border-radius:8px;">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.75rem;">
                    S'inscrire
                </button>
            </form>

            <p style="text-align: center; margin-top: 1.25rem; font-size: 0.9rem; color: var(--text-muted);">
                Déjà un compte ? <a href="login.php">Se connecter</a>
            </p>
        </div>
    </main>

</body>
</html>