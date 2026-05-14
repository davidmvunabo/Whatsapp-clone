<?php
// Doit être tout en haut du fichier
session_start();
require_once("../includes/auth_functions.php");
// Debug session
error_log("Session data: " . print_r($_SESSION, true));

if (!isset($_SESSION['user_id'])) {
    // Debug
    error_log("User not logged in, redirecting to login");
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ada Discussion</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
    <?php if (isLoggedIn()): ?>
    <header class="main-header">
        <div class="header-content">
            <div class="logo">
                <a href="dashboard.php">Ada Discussion</a>
            </div>
            <nav class="main-nav">
                <ul>
                    <li><a href="dashboard.php"><i class="fas fa-home"></i> Accueil</a></li>
                    <li><a href="profile.php"><i class="fas fa-user"></i> Profil</a></li>
                    <li><a href="#" id="logout-btn"><i class="fas fa-sign-out-alt"></i> Déconnexion</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <form id="logout-form" action="../pages/deconnexion.php" method="post" style="display: none;">
        <input type="hidden" name="action" value="logout">
    </form>

    <script>
        document.getElementById('logout-btn').addEventListener('click', function(e) {
            e.preventDefault();
            document.getElementById('logout-form').submit();
        });
    </script>
    <?php endif; ?>

    <main>