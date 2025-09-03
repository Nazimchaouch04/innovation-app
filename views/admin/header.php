<?php
// Démarrer la session si elle n'est pas déjà démarrée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - Système d'Innovation</title>
    <link rel="stylesheet" href="<?php echo CSS_PATH; ?>admin.css">
    <style>
        .admin-nav a {
            display: inline-block;
            padding: 10px 15px;
            margin: 0 5px;
            background: #495057;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            transition: background 0.3s;
        }
        
        .admin-nav a:hover, .admin-nav a.active {
            background: #007bff;
        }
        
        .admin-user-info {
            font-size: 14px;
        }
        
        .admin-user-info a {
            color: #ff6b6b;
            text-decoration: none;
            margin-left: 10px;
        }
        
        .admin-user-info a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="admin-header">
        <h1>Administration du Système d'Innovation</h1>
        <div class="admin-user-info">
            <?php if (isset($_SESSION['username'])): ?>
                Connecté en tant que <strong><?php echo $_SESSION['username']; ?></strong> 
                <a href="<?php echo BASE_URL; ?>index.php?action=logout">Déconnexion</a>
            <?php endif; ?>
        </div>
    </div>
    
    <div class="admin-nav">
        <a href="<?php echo BASE_URL; ?>index.php?action=admin_dashboard" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' && isset($_GET['action']) && $_GET['action'] == 'admin_dashboard' ? 'active' : ''; ?>">Tableau de bord</a>
        <a href="<?php echo BASE_URL; ?>index.php?action=admin_users" class="<?php echo isset($_GET['action']) && $_GET['action'] == 'admin_users' ? 'active' : ''; ?>">Gestion des utilisateurs</a>
        <a href="<?php echo BASE_URL; ?>index.php?action=admin_themes" class="<?php echo isset($_GET['action']) && $_GET['action'] == 'admin_themes' ? 'active' : ''; ?>">Gestion des thèmes</a>
        <a href="<?php echo BASE_URL; ?>index.php?action=admin_ideas" class="<?php echo isset($_GET['action']) && $_GET['action'] == 'admin_ideas' ? 'active' : ''; ?>">Gestion des idées</a>
    </div>
    
    <div class="admin-container">