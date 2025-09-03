<?php include 'views/admin/header.php'; ?>

<div class="admin-content">
    <h1>Tableau de bord administrateur</h1>
    
    <div class="stats">
        <div class="stat-card">
            <h3><?php echo $users_count; ?></h3>
            <p>Utilisateurs actifs</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $employees_count; ?></h3>
            <p>Salariés</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $evaluators_count; ?></h3>
            <p>Évaluateurs</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $themes_count; ?></h3>
            <p>Thèmes</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $ideas_count; ?></h3>
            <p>Idées</p>
        </div>
        <div class="stat-card">
            <h3><?php echo $pending_ideas; ?></h3>
            <p>Idées en attente</p>
        </div>
    </div>
    
    <div class="quick-actions">
        <h2>Actions rapides</h2>
        <div class="action-buttons">
            <a href="<?php echo BASE_URL; ?>index.php?action=admin_users" class="btn btn-primary">Gérer les utilisateurs</a>
            <a href="<?php echo BASE_URL; ?>index.php?action=admin_themes" class="btn btn-primary">Gérer les thèmes</a>
            <a href="<?php echo BASE_URL; ?>index.php?action=admin_ideas" class="btn btn-primary">Gérer les idées</a>
        </div>
    </div>
</div>

<?php include 'views/admin/footer.php'; ?>