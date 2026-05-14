<?php
require_once '../includes/header.php';
require_once '../includes/functions.php';

if (!isLoggedIn()) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$user = getUserById($user_id);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    
    // Gestion de l'upload de photo de profil
    if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] == UPLOAD_ERR_OK) {
        $upload_dir = '../assets/uploads/';
        $file_name = uniqid() . '_' . basename($_FILES['profile_pic']['name']);
        $file_path = $upload_dir . $file_name;
        
        if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $file_path)) {
            // Supprimer l'ancienne photo si ce n'est pas la photo par défaut
            if ($user['profile_pic'] != 'default.png') {
                @unlink($upload_dir . $user['profile_pic']);
            }
            $user['profile_pic'] = $file_name;
        }
    }
    
    // Mise à jour des informations
    global $pdo;
    $stmt = $pdo->prepare("UPDATE users SET username = ?, email = ?, profile_pic = ? WHERE id = ?");
    $stmt->execute([$username, $email, $user['profile_pic'], $user_id]);
    
    $_SESSION['username'] = $username;
    header("Location: profile.php?success=1");
    exit();
}
?>

<div class="profile-container">
    <h1>Mon Profil</h1>
    
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Profil mis à jour avec succès!</div>
    <?php endif; ?>
    
    <form action="profile.php" method="post" enctype="multipart/form-data">
        <div class="profile-picture-section">
            <div class="profile-pic-container">
                <img src="../assets/uploads/<?php echo $user['profile_pic']; ?>" alt="Photo de profil" id="profile-pic-preview">
                <label for="profile-pic-upload" class="edit-icon">
                    <i class="fas fa-camera"></i>
                </label>
                <input type="file" id="profile-pic-upload" name="profile_pic" accept="image/*" style="display: none;">
            </div>
        </div>
        
        <div class="form-group">
            <label for="username">Nom d'utilisateur</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
        </div>
        
        <div class="form-group">
            <label>Date d'inscription</label>
            <p class="static-value"><?php echo date('d/m/Y H:i', strtotime($user['created_at'])); ?></p>
        </div>
        
        <button type="submit" class="btn">Mettre à jour</button>
    </form>
</div>

<script>
// Prévisualisation de l'image de profil
document.getElementById('profile-pic-upload').addEventListener('change', function(e) {
    if (this.files && this.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('profile-pic-preview').src = e.target.result;
        }
        reader.readAsDataURL(this.files[0]);
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>