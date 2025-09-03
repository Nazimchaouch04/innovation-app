<?php include 'views/front/header.php'; ?>

<div class="form-container">
    <h1>Évaluation de l'idée</h1>
    <h2><?php echo htmlspecialchars($this->ideaModel->title); ?></h2>
    
    <div class="idea-preview">
        <h3>Description de l'idée</h3>
        <p><?php echo nl2br(htmlspecialchars($this->ideaModel->description)); ?></p>
        <p><strong>Thème:</strong> <?php echo htmlspecialchars($this->ideaModel->theme_name); ?></p>
        <p><strong>Soumis par:</strong> <?php echo htmlspecialchars($this->ideaModel->submitted_by_name); ?></p>
    </div>
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST" action="<?php echo BASE_URL; ?>index.php?action=evaluate_idea&id=<?php echo $this->ideaModel->id; ?>" onsubmit="return validateEvaluationForm()">
        <div class="form-group">
            <label for="score">Note (1-10) *</label>
            <input type="number" id="score" name="score" min="1" max="10" 
                   value="<?php echo isset($existingEvaluation['score']) ? $existingEvaluation['score'] : ''; ?>" 
                   required>
            <small class="form-text">Notez l'idée de 1 (peu prometteuse) à 10 (excellente)</small>
        </div>
        
        <div class="form-group">
            <label for="comment">Commentaire *</label>
            <textarea id="comment" name="comment" rows="4" required><?php 
                echo isset($existingEvaluation['comment']) ? htmlspecialchars($existingEvaluation['comment']) : ''; 
            ?></textarea>
            <small class="form-text">Donnez votre avis détaillé sur cette idée</small>
        </div>
        
        <button type="submit" class="btn btn-primary">Soumettre l'évaluation</button>
        <a href="<?php echo BASE_URL; ?>index.php?action=evaluator_dashboard" class="btn btn-secondary">Annuler</a>
    </form>
</div>

<script>
function validateEvaluationForm() {
    const score = document.getElementById('score');
    const comment = document.getElementById('comment');
    let isValid = true;
    
    if (!score.value || score.value < 1 || score.value > 10) {
        alert('Veuillez entrer une note entre 1 et 10');
        isValid = false;
        score.focus();
    }
    
    if (!comment.value.trim()) {
        alert('Le commentaire est requis');
        isValid = false;
        comment.focus();
    } else if (comment.value.trim().length < 10) {
        alert('Le commentaire doit contenir au moins 10 caractères');
        isValid = false;
        comment.focus();
    }
    
    return isValid;
}
</script>

<?php include 'views/front/footer.php'; ?>