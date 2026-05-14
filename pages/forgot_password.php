<?php
session_start();
require_once '../includes/auth_functions.php';

if (isLoggedIn()) {
    header("Location: dashboard.php");
    exit();
}

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    
    if (empty($email)) {
        $message = "L'email est requis";
        $message_type = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "L'email n'est pas valide";
        $message_type = "error";
    } else {
        global $pdo;
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            // Generate a reset token
            $token = bin2hex(random_bytes(50));
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));
            
            // Store token in database (you would need to add a password_resets table)
            // For now, we'll just show a success message
            // In a real implementation, you would:
            // 1. Store the token and expiry in a password_resets table
            // 2. Send an email with a reset link containing the token
            
            $message = "Si cet email est associé à un compte, vous recevrez bientôt un lien de réinitialisation.";
            $message_type = "success";
        } else {
            // For security, don't reveal that the email doesn't exist
            $message = "Si cet email est associé à un compte, vous recevrez bientôt un lien de réinitialisation.";
            $message_type = "success";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mot de passe oublié - Ada Discussion</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1><i class="fas fa-key"></i> Ada Discussion</h1>
                <h2>Mot de passe oublié</h2>
            </div>
            
            <?php if (!empty($message)): ?>
                <div class="alert alert-<?php echo $message_type; ?>">
                    <?php echo $message; ?>
                </div>
            <?php endif; ?>
            
            <form action="forgot_password.php" method="post" class="auth-form">
                <div class="form-group">
                    <label for="email">Adresse email</label>
                    <div class="input-with-icon">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-paper-plane"></i> Envoyer le lien de réinitialisation
                    </button>
                </div>
            </form>
            
            <div class="auth-footer">
                <p>Vous vous souvenez de votre mot de passe? <a href="login.php">Se connecter</a></p>
                <p>Pas encore de compte? <a href="register.php">S'inscrire</a></p>
            </div>
        </div>
    </div>
    
    <script src="../assets/js/script.js"></script>
</body>
</html>