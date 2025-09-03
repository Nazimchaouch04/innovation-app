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
    <title>Système de Gestion d'Idées et d'Innovation</title>
    <link rel="stylesheet" href="<?php echo CSS_PATH; ?>front.css">
</head>
<body>
    <div class="header">
        <h1>Plateforme d'Innovation</h1>
        <div class="user-info">
            <?php if (isset($_SESSION['username'])): ?>
                Connecté en tant que <strong><?php echo $_SESSION['username']; ?></strong> 
                (<?php echo $_SESSION['role']; ?>)
            <?php endif; ?>
        </div>
    </div>
    
    <div class="nav">
        <?php if (isset($_SESSION['user_id'])): ?>
            <a href="<?php echo BASE_URL; ?>index.php?action=<?php echo $_SESSION['role']; ?>_dashboard">Tableau de bord</a>
            <a href="<?php echo BASE_URL; ?>index.php?action=logout">Déconnexion</a>
        <?php else: ?>
            <a href="<?php echo BASE_URL; ?>index.php?action=login">Connexion</a>
        <?php endif; ?>
    </div>
    
    <div class="container">