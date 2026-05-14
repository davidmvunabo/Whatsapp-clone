# Whatsapp clone

## Description

Ce projet est une application de messagerie instantanée type "WhatsApp" développée en PHP avec MySQL. L'application permet à des utilisateurs de s'inscrire, se connecter, rechercher d'autres utilisateurs et discuter en temps réel via un système de conversation simple.

## Fonctionnalités

- Inscription et connexion des utilisateurs
- Recherche d'autres utilisateurs
- Démarrage d'une conversation entre utilisateurs
- Envoi de messages texte
- Envoi de fichiers et d'images dans la conversation
- Interface de chat avec messages envoyés et reçus
- Gestion des sessions PHP

## Structure du projet

- `index.php` : point d'entrée qui redirige vers la page de connexion ou le tableau de bord selon l'état de session.
- `config/database.php` : configuration de la connexion à la base de données MySQL via PDO.
- `includes/auth_functions.php` : fonctions d'inscription, de connexion, et de vérification de session.
- `includes/functions.php` : fonctions métier pour les utilisateurs, les conversations et les messages.
- `includes/header.php` / `includes/footer.php` : éléments partagés de l'interface.
- `pages/login.php` : page de connexion.
- `pages/register.php` : page d'inscription.
- `pages/dashboard.php` : tableau de bord avec liste des utilisateurs et recherche.
- `pages/chat.php` : interface de chat et envoi de message/fichier.
- `assets/css/style.css` : styles principaux.
- `assets/js/script.js` : scripts côté client.
- `assets/uploads/` : dossier de stockage des fichiers téléchargés.

## Installation

1. Cloner le dépôt dans votre serveur local (WAMP, XAMPP, MAMP, etc.).
2. Configurer la base de données dans `config/database.php` :
   - `host`
   - `dbname`
   - `username`
   - `password`
3. Créer la base de données MySQL `whatsapp_clone` et ajouter les tables suivantes :

```sql
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL,
  password VARCHAR(255) NOT NULL,
  profile_pic VARCHAR(255) DEFAULT 'default.png'
);

CREATE TABLE conversations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user1_id INT NOT NULL,
  user2_id INT NOT NULL,
  FOREIGN KEY (user1_id) REFERENCES users(id),
  FOREIGN KEY (user2_id) REFERENCES users(id)
);

CREATE TABLE messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  conversation_id INT NOT NULL,
  sender_id INT NOT NULL,
  message TEXT,
  file_path VARCHAR(255),
  file_type VARCHAR(100),
  file_size INT,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (conversation_id) REFERENCES conversations(id),
  FOREIGN KEY (sender_id) REFERENCES users(id)
);
```

4. Vérifier que le dossier `assets/uploads/` est accessible en écriture pour les fichiers uploadés.
5. Accéder à l'application via le navigateur web et utiliser `index.php`.

## Utilisation

- Créez un compte depuis `pages/register.php`.
- Connectez-vous avec votre nom d'utilisateur et votre mot de passe.
- Utilisez `pages/dashboard.php` pour rechercher des utilisateurs et démarrer une discussion.
- Envoyez des messages texte ou des fichiers dans la page de chat.

## Notes

- Le projet utilise `password_hash()` et `password_verify()` pour la sécurité des mots de passe.
- Certaines pages (comme `forgot_password.php`) sont présentes, mais peuvent nécessiter une implémentation supplémentaire.
- Le code est conçu pour un environnement de développement local.

## Auteurs

- Projet développé comme une démonstration de clone de messagerie instantanée.

## Licence

Ce dépôt est fourni tel quel. Voir le fichier `LICENSE` pour les détails de licence.


