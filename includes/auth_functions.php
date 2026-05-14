<?php
require_once '../config/database.php';

// Fonction pour enregistrer un utilisateur
function registerUser($username, $email, $password) {
    global $pdo;
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    return $stmt->execute([$username, $email, $hashed_password]);
}

// Fonction pour connecter un utilisateur
// function loginUser($username, $password) {
//     global $pdo;
//     $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
//     $stmt->execute([$username]);
//     $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
//     if ($user && password_verify($password, $user['password'])) {
//         $_SESSION['user_id'] = $user['id'];
//         $_SESSION['username'] = $user['username'];
//         return true;
//     }
//     return false;
// }
function loginUser($username, $password) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Debug : Ajoutez ces lignes temporairement
    error_log("User found: " . print_r($user, true));
    error_log("Password verify: " . password_verify($password, $user['password']));
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        session_regenerate_id(true); // Sécurité supplémentaire
        return true;
    }
    return false;
}

// Fonction pour vérifier si un utilisateur est connecté
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Fonction pour déconnecter un utilisateur
// function logout() {
//     session_destroy();
//     header("Location: ../index.php");
//     exit();
// }
// Gestion des actions (déconnexion)
// if (isset($_POST['action']) && $_POST['action'] == 'logout') {
//     logout();
// }
?>