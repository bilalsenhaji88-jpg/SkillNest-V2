<?php
session_start();
require_once './config/database.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = "Veuillez remplir tous les champs.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];

            header('Location: index.php');
            exit;
        } else {
            $error = "Email ou mot de passe incorrect.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - SkillNest</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>

    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="brand">SkillNest</a>
            <div class="nav-links">
                <a href="index.php">Catalogue</a>
                <a href="register.php" class="btn btn-primary">Inscription</a>
            </div>
        </div>
    </nav>

    <main class="container" style="max-width: 480px;">
        <div class="course-card">
            <h1 style="margin-bottom: 0.5rem;">Connexion</h1>
            <p style="color: var(--text-muted); margin-bottom: 1.5rem;">Accédez à votre espace SkillNest.</p>

            <?php if ($error): ?>
                <div style="background: #fee2e2; color: #991b1b; padding: 0.75rem; border-radius: 8px; margin-bottom: 1rem;">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" style="display: flex; flex-direction: column; gap: 1rem;">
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
                    Se connecter
                </button>
            </form>

            <p style="text-align: center; margin-top: 1.25rem; font-size: 0.9rem; color: var(--text-muted);">
                Pas encore de compte ? <a href="register.php">Créer un compte</a>
            </p>
        </div>
    </main>

</body>
</html>