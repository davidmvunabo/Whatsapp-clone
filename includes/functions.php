<?php
require_once '../config/database.php';

// Fonction pour obtenir l'utilisateur par ID
function getUserById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Fonction pour obtenir la conversation entre deux utilisateurs
function getConversation($user1_id, $user2_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM conversations 
                          WHERE (user1_id = ? AND user2_id = ?) 
                          OR (user1_id = ? AND user2_id = ?)");
    $stmt->execute([$user1_id, $user2_id, $user2_id, $user1_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Fonction pour créer une nouvelle conversation
function createConversation($user1_id, $user2_id) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO conversations (user1_id, user2_id) VALUES (?, ?)");
    return $stmt->execute([$user1_id, $user2_id]);
}

// Fonction pour envoyer un message
function sendMessage($conversation_id, $sender_id, $message, $file_info = null) {
    global $pdo;
    
    $file_path = null;
    $file_type = null;
    $file_size = null;
    
    if ($file_info && $file_info['error'] == UPLOAD_ERR_OK) {
        $upload_dir = '../assets/uploads/';
        $file_name = uniqid() . '_' . basename($file_info['name']);
        $file_path = $upload_dir . $file_name;
        $file_type = $file_info['type'];
        $file_size = $file_info['size'];
        
        if (!move_uploaded_file($file_info['tmp_name'], $file_path)) {
            return false;
        }
    }
    
    $stmt = $pdo->prepare("INSERT INTO messages 
                          (conversation_id, sender_id, message, file_path, file_type, file_size) 
                          VALUES (?, ?, ?, ?, ?, ?)");
    return $stmt->execute([
        $conversation_id, 
        $sender_id, 
        $message, 
        $file_path, 
        $file_type, 
        $file_size
    ]);
}

// // Fonction pour obtenir les messages d'une conversation
// function getMessages($conversation_id, $limit = 100) {
//     global $pdo;
//     $stmt = $pdo->prepare("SELECT * FROM messages 
//                           WHERE conversation_id = ? 
//                           ORDER BY created_at DESC 
//                           LIMIT ?");
//     $stmt->execute([$conversation_id, $limit]);
//     return $stmt->fetchAll(PDO::FETCH_ASSOC);
// }
function getMessages($conversation_id, $limit = 100) {
    global $pdo;
    
    $stmt = $pdo->prepare("SELECT * FROM messages 
                          WHERE conversation_id = ? 
                          ORDER BY created_at DESC 
                          LIMIT ?");
    $stmt->bindParam(1, $conversation_id, PDO::PARAM_INT);
    $stmt->bindParam(2, $limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Fonction pour obtenir les conversations d'un utilisateur
function getUserConversations($user_id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT c.id, 
                          CASE 
                              WHEN c.user1_id = ? THEN u2.id 
                              ELSE u1.id 
                          END as other_user_id,
                          CASE 
                              WHEN c.user1_id = ? THEN u2.username 
                              ELSE u1.username 
                          END as other_username,
                          CASE 
                              WHEN c.user1_id = ? THEN u2.profile_pic 
                              ELSE u1.profile_pic 
                          END as other_profile_pic,
                          m.message as last_message,
                          m.created_at as last_message_time
                          FROM conversations c
                          LEFT JOIN users u1 ON c.user1_id = u1.id
                          LEFT JOIN users u2 ON c.user2_id = u2.id
                          LEFT JOIN messages m ON m.id = (
                              SELECT id FROM messages 
                              WHERE conversation_id = c.id 
                              ORDER BY created_at DESC 
                              LIMIT 1
                          )
                          WHERE c.user1_id = ? OR c.user2_id = ?
                          ORDER BY last_message_time DESC");
    $stmt->execute([$user_id, $user_id, $user_id, $user_id, $user_id]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>