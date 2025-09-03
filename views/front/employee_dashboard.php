<?php include 'views/front/header.php'; ?>

<div class="dashboard">
    <h1>Tableau de bord Employé</h1>
    
    <?php if (isset($_GET['message'])): ?>
        <div class="alert alert-success">
            <?php
            switch ($_GET['message']) {
                case 'idea_submitted': echo "Votre idée a été soumise avec succès!"; break;
                case 'access_denied': echo "Accès refusé."; break;
                case 'not_found': echo "Idée non trouvée."; break;
            }
            ?>
        </div>
    <?php endif; ?>
    
    <div class="dashboard-actions">
        <a href="<?php echo BASE_URL; ?>index.php?action=submit_idea" class="btn btn-primary">Proposer une nouvelle idée</a>
    </div>
    
    <div class="dashboard-section">
        <h2>Mes idées soumises</h2>
        
        <?php if ($ideas->rowCount() > 0): ?>
            <div class="ideas-list">
                <?php while ($idea = $ideas->fetch(PDO::FETCH_ASSOC)): ?>
                    <div class="idea-card">
                        <div class="idea-header">
                            <h3><?php echo htmlspecialchars($idea['title']); ?></h3>
                            <span class="status-badge status-<?php echo $idea['status']; ?>">
                                <?php
                                switch ($idea['status']) {
                                    case 'pending': echo "En attente"; break;
                                    case 'under_review': echo "En évaluation"; break;
                                    case 'accepted': echo "Acceptée"; break;
                                    case 'rejected': echo "Rejetée"; break;
                                }
                                ?>
                            </span>
                        </div>
                        
                        <div class="idea-meta">
                            <p><strong>Thème:</strong> <?php echo htmlspecialchars($idea['theme_name']); ?></p>
                            <p><strong>Soumis le:</strong> <?php echo date('d/m/Y à H:i', strtotime($idea['submitted_at'])); ?></p>
                        </div>
                        
                        <div class="idea-actions">
                            <a href="<?php echo BASE_URL; ?>index.php?action=view_idea&id=<?php echo $idea['id']; ?>" class="btn btn-sm btn-info">Voir détails</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <p>Vous n'avez pas encore soumis d'idée.</p>
                <a href="<?php echo BASE_URL; ?>index.php?action=submit_idea" class="btn btn-primary">Proposer votre première idée</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'views/front/footer.php'; ?>