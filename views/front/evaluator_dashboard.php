<?php include 'views/front/header.php'; ?>

<div class="dashboard">
    <h1>Tableau de bord Évaluateur</h1>
    
    <?php if (isset($_GET['message'])): ?>
        <div class="alert alert-success">
            <?php
            switch ($_GET['message']) {
                case 'evaluation_submitted': echo "Votre évaluation a été enregistrée avec succès!"; break;
                case 'not_found': echo "Idée non trouvée."; break;
            }
            ?>
        </div>
    <?php endif; ?>
    
    <div class="dashboard-section">
        <h2>Idées à évaluer</h2>
        
        <?php if ($ideas_to_evaluate->rowCount() > 0): ?>
            <div class="ideas-list">
                <?php while ($idea = $ideas_to_evaluate->fetch(PDO::FETCH_ASSOC)): ?>
                    <div class="idea-card">
                        <div class="idea-header">
                            <h3><?php echo htmlspecialchars($idea['title']); ?></h3>
                            <span class="status-badge status-<?php echo $idea['status']; ?>">
                                À évaluer
                            </span>
                        </div>
                        
                        <div class="idea-meta">
                            <p><strong>Thème:</strong> <?php echo htmlspecialchars($idea['theme_name']); ?></p>
                            <p><strong>Proposé par:</strong> <?php echo htmlspecialchars($idea['submitted_by_name']); ?></p>
                            <p><strong>Soumis le:</strong> <?php echo date('d/m/Y à H:i', strtotime($idea['submitted_at'])); ?></p>
                        </div>
                        
                        <div class="idea-description">
                            <p><?php echo nl2br(htmlspecialchars(substr($idea['description'], 0, 150) . '...')); ?></p>
                        </div>
                        
                        <div class="idea-actions">
                            <a href="<?php echo BASE_URL; ?>index.php?action=evaluate_idea&id=<?php echo $idea['id']; ?>" class="btn btn-primary">Évaluer cette idée</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <p>Aucune idée à évaluer pour le moment.</p>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="dashboard-section">
        <h2>Mes évaluations</h2>
        
        <?php if ($evaluated_ideas->rowCount() > 0): ?>
            <div class="ideas-list">
                <?php while ($idea = $evaluated_ideas->fetch(PDO::FETCH_ASSOC)): ?>
                    <div class="idea-card">
                        <div class="idea-header">
                            <h3><?php echo htmlspecialchars($idea['title']); ?></h3>
                            <span class="score-badge">
                                Note: <?php echo $idea['score']; ?>/10
                            </span>
                        </div>
                        
                        <div class="idea-meta">
                            <p><strong>Évalué le:</strong> <?php echo date('d/m/Y à H:i', strtotime($idea['evaluated_at'])); ?></p>
                        </div>
                        
                        <div class="idea-actions">
                            <a href="<?php echo BASE_URL; ?>index.php?action=evaluate_idea&id=<?php echo $idea['id']; ?>" class="btn btn-sm btn-warning">Modifier l'évaluation</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <p>Vous n'avez pas encore évalué d'idée.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include 'views/front/footer.php'; ?>