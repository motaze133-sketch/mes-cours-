<?php
require_once 'includes/session.php';
require_once 'config/database.php';

$erreur = '';
$succes = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    
    if (!$nom || !$email || !$password) {
        $erreur = 'Tous les champs sont requis.';
    } elseif ($password !== $confirm) {
        $erreur = 'Les mots de passe ne correspondent pas.';
    } elseif (strlen($password) < 6) {
        $erreur = 'Le mot de passe doit contenir au moins 6 caractères.';
    } else {
        $stmt = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $erreur = 'Cet email est déjà utilisé.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO utilisateurs (nom, email, mot_de_passe) VALUES (?, ?, ?)");
            if ($stmt->execute([$nom, $email, $hash])) {
                $succes = 'Inscription réussie ! Vous pouvez maintenant vous connecter.';
            } else {
                $erreur = 'Erreur technique, réessayez.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Inscription - TechMarket</title>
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
        .form-group input { width: 100%; padding: 14px 16px; background: #1A1E24; border: 1px solid var(--border-subtle); border-radius: 48px; color: white; }
        .btn-primary { background: var(--accent-blue); width: 100%; padding: 14px; border: none; border-radius: 48px; font-weight: 600; color: white; cursor: pointer; }
        .btn-primary:hover { background: #0071e3; }
        .auth-footer { text-align: center; margin-top: 24px; color: var(--text-secondary); }
        .auth-footer a { color: var(--accent-blue); text-decoration: none; }
        .success-message { background: rgba(48,209,88,0.2); border-left: 3px solid var(--accent-neon); padding: 12px 16px; border-radius: 12px; margin-bottom: 24px; color: var(--accent-neon); }
        .error-message { background: rgba(255,69,58,0.2); border-left: 3px solid #FF453A; padding: 12px 16px; border-radius: 12px; margin-bottom: 24px; color: #FF453A; }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <h2>Créer un compte</h2>
            <p>Rejoignez TechMarket</p>
            <?php if ($erreur): ?><div class="error-message"><?= htmlspecialchars($erreur) ?></div><?php endif; ?>
            <?php if ($succes): ?><div class="success-message"><?= htmlspecialchars($succes) ?></div><?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label>Nom complet</label>
                    <input type="text" name="nom" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">
                    <label>Mot de passe</label>
                    <input type="password" name="password" required>
                </div>
                <div class="form-group">
                    <label>Confirmer le mot de passe</label>
                    <input type="password" name="confirm_password" required>
                </div>
                <button type="submit" class="btn-primary">S'inscrire</button>
            </form>
            <div class="auth-footer">
                Déjà inscrit ? <a href="login.php">Se connecter</a>
            </div>
        </div>
    </div>
</body>
</html>