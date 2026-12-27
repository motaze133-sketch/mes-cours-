<?php
require_once 'includes/session.php';
require_once 'config/database.php';

$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $password = $_POST['password'] ?? '';
    if ($email && $password) {
        $stmt = $pdo->prepare("SELECT id, email, mot_de_passe, nom FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['mot_de_passe'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['user_nom'] = $user['nom'];
            header('Location: index.php');
            exit;
        } else {
            $erreur = 'Email ou mot de passe incorrect.';
        }
    } else {
        $erreur = 'Veuillez remplir tous les champs.';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - TechMarket</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .auth-container { min-height: 80vh; display: flex; align-items: center; justify-content: center; padding: 40px 20px; }
        .auth-card { background: var(--card-bg); border-radius: 32px; padding: 40px; max-width: 450px; width: 100%; border: 1px solid var(--border-subtle); }
        .auth-card h2 { font-size: 2rem; margin-bottom: 8px; }
        .auth-card p { color: var(--text-secondary); margin-bottom: 32px; }
        .form-group { margin-bottom: 24px; }
        .form-group label { display: block; margin-bottom: 8px; font-weight: 500; }
        .form-group input { width: 100%; padding: 14px 16px; background: #1A1E24; border: 1px solid var(--border-subtle); border-radius: 48px; color: white; font-family: 'Inter', sans-serif; transition: 0.2s; }
        .form-group input:focus { outline: none; border-color: var(--accent-blue); }
        .btn-primary { background: var(--accent-blue); width: 100%; padding: 14px; border: none; border-radius: 48px; font-weight: 600; color: white; cursor: pointer; transition: 0.2s; }
        .btn-primary:hover { background: #0071e3; }
        .auth-footer { text-align: center; margin-top: 24px; color: var(--text-secondary); }
        .auth-footer a { color: var(--accent-blue); text-decoration: none; }
        .error-message { background: rgba(255,69,58,0.2); border-left: 3px solid #FF453A; padding: 12px 16px; border-radius: 12px; margin-bottom: 24px; color: #FF453A; }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <h2>Bienvenue 👋</h2>
            <p>Connectez-vous pour accéder à votre marketplace</p>
            <?php if ($erreur): ?>
                <div class="error-message"><?= htmlspecialchars($erreur) ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required autofocus>
                </div>
                <div class="form-group">
                    <label>Mot de passe</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" class="btn-primary">Se connecter</button>
            </form>
            <div class="auth-footer">
                Pas encore de compte ? <a href="register.php">S'inscrire</a>
            </div>
        </div>
    </div>
</body>
</html>