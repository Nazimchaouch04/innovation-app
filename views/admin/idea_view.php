<?php include 'views/admin/header.php'; ?>

<div class="admin-content">
    <h1>Détails de l'idée #<?php echo $this->ideaModel->id; ?></h1>
    
    <div class="idea-detail-admin">
        <div class="idea-header">
            <h2><?php echo htmlspecialchars($this->ideaModel->title); ?></h2>
            <p><strong>Statut:</strong> 
                <span class="status-<?php echo $this->ideaModel->status; ?>">
                    <?php
                    switch ($this->ideaModel->status) {
                        case 'pending': echo "En attente d'évaluation"; break;
                        case 'under_review': echo "En cours d'évaluation"; break;
                        case 'accepted': echo "Acceptée"; break;
                        case 'rejected': echo "Rejetée"; break;
                    }
                    ?>
                </span>
            </p>
        </div>
        
        <div class="idea-meta">
            <p><strong>Thème:</strong> <?php echo htmlspecialchars($this->ideaModel->theme_name); ?></p>
            <p><strong>Soumis par:</strong> <?php echo htmlspecialchars($this->ideaModel->submitted_by_name); ?></p>
            <p><strong>Date de soumission:</strong> <?php echo date('d/m/Y à H:i', strtotime($this->ideaModel->submitted_at)); ?></p>
        </div>
        
        <div class="idea-content">
            <h3>Description</h3>
            <p><?php echo nl2br(htmlspecialchars($this->ideaModel->description)); ?></p>
        </div>
        
        <?php if ($evaluations->rowCount() > 0): ?>
        <div class="evaluations">
            <h3>Évaluations</h3>
            <?php while ($evaluation = $evaluations->fetch(PDO::FETCH_ASSOC)): ?>
                <div class="evaluation-item">
                    <p><strong>Évaluateur:</strong> <?php echo htmlspecialchars($evaluation['evaluator_name']); ?></p>
                    <p><strong>Note:</strong> <?php echo $evaluation['score']; ?>/10</p>
                    <p><strong>Commentaire:</strong> <?php echo nl2br(htmlspecialchars($evaluation['comment'])); ?></p>
                    <p><strong>Date d'évaluation:</strong> <?php echo date('d/m/Y à H:i', strtotime($evaluation['evaluated_at'])); ?></p>
                </div>
            <?php endwhile; ?>
        </div>
        <?php endif; ?>
        
        <div class="idea-actions">
            <form method="POST" action="<?php echo BASE_URL; ?>index.php?action=admin_ideas&action_type=update_status">
                <input type="hidden" name="id" value="<?php echo $this->ideaModel->id; ?>">
                <label for="status">Changer le statut:</label>
                <select name="status" id="status" class="form-select">
                    <option value="pending" <?php echo $this->ideaModel->status == 'pending' ? 'selected' : ''; ?>>En attente</option>
                    <option value="under_review" <?php echo $this->ideaModel->status == 'under_review' ? 'selected' : ''; ?>>En évaluation</option>
                    <option value="accepted" <?php echo $this->ideaModel->status == 'accepted' ? 'selected' : ''; ?>>Acceptée</option>
                    <option value="rejected" <?php echo $this->ideaModel->status == 'rejected' ? 'selected' : ''; ?>>Rejetée</option>
                </select>
                <button type="submit" class="btn btn-primary">Mettre à jour</button>
            </form>
            
            <a href="<?php echo BASE_URL; ?>index.php?action=admin_ideas&action_type=delete&id=<?php echo $this->ideaModel->id; ?>" class="btn btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette idée?')">Supprimer</a>
            <a href="<?php echo BASE_URL; ?>index.php?action=admin_ideas" class="btn btn-secondary">Retour à la liste</a>
        </div>
    </div>
</div>

<?php include 'views/admin/footer.php'; ?>