/**
 * WhatsApp Clone - Scripts principaux
 * Fonctionnalités interactives pour l'application
 */

document.addEventListener('DOMContentLoaded', function() {
    // Gestion des messages - Défilement automatique
    const chatMessages = document.getElementById('chat-messages');
    if (chatMessages) {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    // Rafraîchissement périodique des messages (toutes les 5 secondes)
    if (window.location.pathname.includes('chat.php')) {
        setInterval(refreshMessages, 500);
    }

    // Prévisualisation des fichiers avant envoi
    const fileUpload = document.getElementById('file-upload');
    if (fileUpload) {
        fileUpload.addEventListener('change', function(e) {
            if (this.files && this.files[0]) {
                showFilePreview(this.files[0]);
            }
        });
    }

    // Recherche de conversations
    const searchInput = document.querySelector('.search-bar input');
    if (searchInput) {
        searchInput.addEventListener('input', function() {
            filterConversations(this.value.toLowerCase());
        });
    }

    // Gestion du formulaire de message - Envoi avec Enter
    const messageInput = document.querySelector('.chat-input input[type="text"]');
    if (messageInput) {
        messageInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter' && this.value.trim() !== '') {
                this.form.submit();
            }
        });
    }

    // Affichage de l'heure actuelle dans le chat
    updateCurrentTime();
    setInterval(updateCurrentTime, 60000);
});

/**
 * Rafraîchit les messages du chat via AJAX
 */
function refreshMessages() {
    const urlParams = new URLSearchParams(window.location.search);
    const userId = urlParams.get('user_id');
    
    if (!userId) return;

    fetch(`../includes/get_messages.php?user_id=${userId}`)
        .then(response => response.json())
        .then(messages => {
            const chatContainer = document.getElementById('chat-messages');
            if (!chatContainer) return;

            // Vérifier si de nouveaux messages sont arrivés
            const currentMessageIds = Array.from(chatContainer.querySelectorAll('.message'))
                .map(el => el.dataset.messageId);
            const newMessages = messages.filter(msg => !currentMessageIds.includes(msg.id.toString()));

            if (newMessages.length > 0) {
                newMessages.forEach(message => {
                    chatContainer.appendChild(createMessageElement(message));
                });
                chatContainer.scrollTop = chatContainer.scrollHeight;
                
                // Jouer un son de notification si ce n'est pas notre message
                const currentUserId = document.body.dataset.currentUserId;
                if (newMessages.some(msg => msg.sender_id.toString() !== currentUserId)) {
                    playNotificationSound();
                }
            }
        })
        .catch(error => console.error('Erreur:', error));
}

/**
 * Crée un élément DOM pour un message
 */
function createMessageElement(message) {
    const currentUserId = document.body.dataset.currentUserId;
    const isSent = message.sender_id.toString() === currentUserId;
    
    const messageDiv = document.createElement('div');
    messageDiv.className = `message ${isSent ? 'sent' : 'received'}`;
    messageDiv.dataset.messageId = message.id;

    // Contenu du message
    if (message.file_path) {
        const fileDiv = document.createElement('div');
        fileDiv.className = 'file-message';
        
        if (message.file_type.startsWith('image/')) {
            const img = document.createElement('img');
            img.src = message.file_path;
            img.className = 'file-preview';
            fileDiv.appendChild(img);
        } else {
            const link = document.createElement('a');
            link.href = message.file_path;
            link.textContent = 'Télécharger le fichier';
            link.setAttribute('download', '');
            fileDiv.appendChild(link);
        }
        messageDiv.appendChild(fileDiv);
    }

    if (message.message) {
        const textP = document.createElement('p');
        textP.textContent = message.message;
        messageDiv.appendChild(textP);
    }

    const timeSpan = document.createElement('span');
    timeSpan.className = 'message-time';
    timeSpan.textContent = formatTime(message.created_at);
    messageDiv.appendChild(timeSpan);

    return messageDiv;
}

/**
 * Filtre les conversations selon la recherche
 */
function filterConversations(searchTerm) {
    const conversations = document.querySelectorAll('.conversation-item');
    
    conversations.forEach(conv => {
        const name = conv.querySelector('.conversation-name').textContent.toLowerCase();
        const preview = conv.querySelector('.conversation-preview').textContent.toLowerCase();
        
        if (name.includes(searchTerm) || preview.includes(searchTerm)) {
            conv.style.display = 'flex';
        } else {
            conv.style.display = 'none';
        }
    });
}

/**
 * Affiche un aperçu du fichier avant envoi
 */
function showFilePreview(file) {
    const chatInput = document.querySelector('.chat-input');
    if (!chatInput) return;

    // Supprimer tout aperçu existant
    const existingPreview = document.getElementById('file-preview');
    if (existingPreview) {
        existingPreview.remove();
    }

    const previewDiv = document.createElement('div');
    previewDiv.id = 'file-preview';
    previewDiv.style.marginBottom = '10px';
    previewDiv.style.padding = '10px';
    previewDiv.style.background = '#f0f0f0';
    previewDiv.style.borderRadius = '5px';
    previewDiv.style.display = 'flex';
    previewDiv.style.alignItems = 'center';
    previewDiv.style.justifyContent = 'space-between';

    const fileInfo = document.createElement('div');
    fileInfo.style.display = 'flex';
    fileInfo.style.alignItems = 'center';

    const icon = document.createElement('i');
    icon.className = getFileIconClass(file.type);
    icon.style.marginRight = '10px';
    icon.style.fontSize = '20px';

    const fileName = document.createElement('span');
    fileName.textContent = file.name;
    fileName.style.maxWidth = '200px';
    fileName.style.overflow = 'hidden';
    fileName.style.textOverflow = 'ellipsis';
    fileName.style.whiteSpace = 'nowrap';

    const cancelBtn = document.createElement('button');
    cancelBtn.innerHTML = '&times;';
    cancelBtn.style.background = 'none';
    cancelBtn.style.border = 'none';
    cancelBtn.style.cursor = 'pointer';
    cancelBtn.style.fontSize = '18px';
    cancelBtn.addEventListener('click', function() {
        document.getElementById('file-upload').value = '';
        previewDiv.remove();
    });

    fileInfo.appendChild(icon);
    fileInfo.appendChild(fileName);
    previewDiv.appendChild(fileInfo);
    previewDiv.appendChild(cancelBtn);

    chatInput.insertBefore(previewDiv, chatInput.firstChild);
}

/**
 * Retourne la classe d'icône appropriée selon le type de fichier
 */
function getFileIconClass(fileType) {
    if (fileType.startsWith('image/')) return 'fas fa-image';
    if (fileType.startsWith('audio/')) return 'fas fa-music';
    if (fileType.startsWith('video/')) return 'fas fa-video';
    if (fileType.includes('pdf')) return 'fas fa-file-pdf';
    if (fileType.includes('word')) return 'fas fa-file-word';
    if (fileType.includes('excel')) return 'fas fa-file-excel';
    if (fileType.includes('powerpoint')) return 'fas fa-file-powerpoint';
    if (fileType.includes('zip') || fileType.includes('compressed')) return 'fas fa-file-archive';
    return 'fas fa-file';
}

/**
 * Formate l'heure pour l'affichage
 */
function formatTime(timestamp) {
    const date = new Date(timestamp);
    return date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
}

/**
 * Met à jour l'heure actuelle dans le header
 */
function updateCurrentTime() {
    const timeElements = document.querySelectorAll('.current-time');
    if (timeElements.length > 0) {
        const now = new Date();
        const timeString = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        timeElements.forEach(el => {
            el.textContent = timeString;
        });
    }
}

/**
 * Joue un son de notification
 */
function playNotificationSound() {
    const audio = new Audio('../assets/sounds/notification.mp3');
    audio.volume = 0.3;
    audio.play().catch(e => console.log('Notification sound could not play:', e));
}

/**
 * Marque les messages comme lus
 */
function markMessagesAsRead(conversationId) {
    fetch(`../includes/mark_as_read.php?conversation_id=${conversationId}`, {
        method: 'POST'
    }).catch(error => console.error('Erreur:', error));
}
// Gestion de la force du mot de passe
const passwordInput = document.getElementById('password');
if (passwordInput) {
    passwordInput.addEventListener('input', function() {
        const strengthBar = document.querySelector('.strength-bar');
        if (!strengthBar) return;
        
        const strength = calculatePasswordStrength(this.value);
        strengthBar.style.width = strength.percentage + '%';
        strengthBar.style.backgroundColor = strength.color;
    });
}

function calculatePasswordStrength(password) {
    let strength = 0;
    
    // Longueur minimale
    if (password.length > 0) strength += 10;
    if (password.length >= 6) strength += 20;
    if (password.length >= 8) strength += 20;
    
    // Complexité
    if (/[A-Z]/.test(password)) strength += 10;
    if (/[0-9]/.test(password)) strength += 20;
    if (/[^A-Za-z0-9]/.test(password)) strength += 20;
    
    // Limiter à 100%
    strength = Math.min(strength, 100);
    
    // Déterminer la couleur
    let color;
    if (strength < 40) {
        color = '#dc3545'; // Rouge
    } else if (strength < 70) {
        color = '#ffc107'; // Jaune
    } else {
        color = '#28a745'; // Vert
    }
    
    return { percentage: strength, color: color };
}

// Basculer la visibilité du mot de passe
function setupPasswordToggle() {
    const togglePassword = document.querySelector('.toggle-password');
    if (togglePassword) {
        togglePassword.addEventListener('click', function() {
            const passwordField = this.previousElementSibling;
            const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordField.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    }
}

// Initialiser les fonctions au chargement
document.addEventListener('DOMContentLoaded', function() {
    setupPasswordToggle();
});