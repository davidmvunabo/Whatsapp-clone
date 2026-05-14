<?php
// session_start();
require_once '../includes/header.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$current_user_id = $_SESSION['user_id'];
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';

// Récupération des utilisateurs (sauf l'utilisateur courant)
try {
    $sql = "SELECT id, username, profile_pic FROM users WHERE id != ?";
    $params = [$current_user_id];
    
    if (!empty($search_query)) {
        $sql .= " AND (username LIKE ? OR email LIKE ?)";
        $search_param = "%$search_query%";
        $params = array_merge($params, [$search_param, $search_param]);
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    error_log("Utilisateurs trouvés: " . print_r($users, true)); // Debug
    
} catch (PDOException $e) {
    error_log("Erreur SQL: " . $e->getMessage());
    $users = [];
}
?>

<div class="dashboard-container">
    <!-- Barre de recherche -->
    <div class="search-bar">
        <form method="get" action="dashboard.php">
            <input type="text" name="search" placeholder="Rechercher des utilisateurs..." 
                   value="<?= htmlspecialchars($search_query) ?>">
            <button type="submit"><i class="fas fa-search"></i></button>
        </form>
    </div>

    <!-- Liste des utilisateurs -->
    <div class="users-list">
        <?php if (empty($users)): ?>
            <div class="no-users">
                <i class="fas fa-user-friends fa-3x"></i>
                <p>Aucun utilisateur trouvé</p>
                <?php if (!empty($search_query)): ?>
                    <p>Essayez avec d'autres termes de recherche</p>
                <?php else: ?>
                    <p>Tous les utilisateurs sont déjà dans vos contacts</p>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <?php foreach ($users as $user): ?>
                <div class="user-item">
                    <img src="../assets/uploads/<?= htmlspecialchars($user['profile_pic']) ?>" 
                         alt="<?= htmlspecialchars($user['username']) ?>" class="user-avatar">
                    <div class="user-info">
                        <h3><?= htmlspecialchars($user['username']) ?></h3>
                        <a href="chat.php?user_id=<?= $user['id'] ?>" class="start-chat">
                            <i class="fas fa-comment-dots"></i> Discuter
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>