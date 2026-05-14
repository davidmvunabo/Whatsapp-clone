<?php
require_once '../includes/header.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$current_user_id = $_SESSION['user_id'];
$other_user_id = isset($_GET['user_id']) ? (int)$_GET['user_id'] : 0;

// Vérifier si l'utilisateur existe
$other_user = getUserById($other_user_id);
if (!$other_user) {
    header("Location: dashboard.php");
    exit();
}

// Obtenir ou créer la conversation
$conversation = getConversation($current_user_id, $other_user_id);
if (!$conversation) {
    createConversation($current_user_id, $other_user_id);
    $conversation = getConversation($current_user_id, $other_user_id);
}

// Envoyer un message
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['message'])) {
    $message = trim($_POST['message']);
    $file_info = isset($_FILES['file']) ? $_FILES['file'] : null;
    
    if (!empty($message) || ($file_info && $file_info['error'] == UPLOAD_ERR_OK)) {
        sendMessage($conversation['id'], $current_user_id, $message, $file_info);
    }
}

// Obtenir les messages
$messages = getMessages($conversation['id']);
?>

<div class="chat-container">
    <div class="chat-header">
        <a href="dashboard.php" class="back-btn">←</a>
        <img src="../assets/uploads/<?php echo $other_user['profile_pic']; ?>" alt="Profile" class="profile-pic">
        <h2><?php echo htmlspecialchars($other_user['username']); ?></h2>
    </div>
    
    <div class="chat-messages" id="chat-messages">
        <?php foreach (array_reverse($messages) as $message): ?>
            <div class="message <?php echo $message['sender_id'] == $current_user_id ? 'sent' : 'received'; ?>">
                <?php if ($message['file_path']): ?>
                    <div class="file-message">
                        <?php if (strpos($message['file_type'], 'image/') === 0): ?>
                            <img src="<?php echo $message['file_path']; ?>" class="file-preview">
                        <?php else: ?>
                            <a href="<?php echo $message['file_path']; ?>" download>Télécharger le fichier</a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($message['message'])): ?>
                    <p><?php echo htmlspecialchars($message['message']); ?></p>
                <?php endif; ?>
                <span class="message-time"><?php echo date('H:i', strtotime($message['created_at'])); ?></span>
            </div>
        <?php endforeach; ?>
    </div>
    
    <div class="chat-input">
        <form action="chat.php?user_id=<?php echo $other_user_id; ?>" method="post" enctype="multipart/form-data">
            <label for="file-upload" class="file-upload-label">📎</label>
            <input type="file" id="file-upload" name="file" style="display: none;">
            <input type="text" name="message" placeholder="Tapez un message..." autocomplete="off">
            <button type="submit">Envoyer</button>
        </form>
    </div>
</div>

<script>
// Faire défiler vers le bas automatiquement
document.getElementById('chat-messages').scrollTop = document.getElementById('chat-messages').scrollHeight;
</script>

<?php require_once '../includes/footer.php'; ?>