<?php include 'views/front/header.php'; ?>

<div class="idea-detail">
    <h1><?php echo htmlspecialchars($this->ideaModel->title); ?></h1>
    
    <div class="idea-meta">
        <p><strong>Thème:</strong> 
            <?php 
            if (!empty($this->ideaModel->theme_name)) {
                echo htmlspecialchars($this->ideaModel->theme_name);
            } else {
                echo "Non spécifié";
            }
            ?>
        </p>
        <p><strong>Statut:</strong> 
            <span class="status-<?php echo $this->ideaModel->status; ?>">
                <?php
                switch ($this->ideaModel->status) {
                    case 'pending': echo "En attente d'évaluation"; break;
                    case 'under_review': echo "En cours d'évaluation"; break;
                    case 'accepted': echo "Acceptée"; break;
                    case 'rejected': echo "Rejetée"; break;
                    default: echo "Inconnu";
                }
                ?>
            </span>
        </p>
        <p><strong>Date de soumission:</strong> 
            <?php 
            if (!empty($this->ideaModel->submitted_at)) {
                echo date('d/m/Y à H:i', strtotime($this->ideaModel->submitted_at));
            } else {
                echo "Date non disponible";
            }
            ?>
        </p>
    </div>
    
    <div class="idea-content">
        <h2>Description</h2>
        <p><?php echo nl2br(htmlspecialchars($this->ideaModel->description)); ?></p>
    </div>
    
    <?php if (!empty($evaluations) && $evaluations->rowCount() > 0): ?>
    <div class="evaluations">
        <h2>Évaluations</h2>
        <?php while ($evaluation = $evaluations->fetch(PDO::FETCH_ASSOC)): ?>
            <div class="evaluation-item">
                <p><strong>Évaluateur:</strong> 
                    <?php echo !empty($evaluation['evaluator_name']) ? htmlspecialchars($evaluation['evaluator_name']) : 'Anonyme'; ?>
                </p>
                <p><strong>Note:</strong> <?php echo !empty($evaluation['score']) ? $evaluation['score'] : '0'; ?>/10</p>
                <p><strong>Commentaire:</strong> 
                    <?php echo !empty($evaluation['comment']) ? nl2br(htmlspecialchars($evaluation['comment'])) : 'Aucun commentaire'; ?>
                </p>
                <p><strong>Date d'évaluation:</strong> 
                    <?php 
                    if (!empty($evaluation['evaluated_at'])) {
                        echo date('d/m/Y à H:i', strtotime($evaluation['evaluated_at']));
                    } else {
                        echo "Date non disponible";
                    }
                    ?>
                </p>
            </div>
        <?php endwhile; ?>
    </div>
    <?php endif; ?>
    
    <div class="idea-actions">
        <a href="<?php echo BASE_URL; ?>index.php?action=employee_dashboard" class="btn btn-secondary">Retour au tableau de bord</a>
    </div>
</div>

<?php include 'views/front/footer.php'; ?>