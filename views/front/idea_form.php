<?php include 'views/front/header.php'; ?>

<div class="form-container">
    <h1>Proposer une nouvelle idée</h1>
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST" action="<?php echo BASE_URL; ?>index.php?action=submit_idea" onsubmit="return validateIdeaForm()">
        <div class="form-group">
            <label for="title">Titre de l'idée *</label>
            <input type="text" id="title" name="title" required maxlength="255">
            <small class="form-text">Donnez un titre clair et concis à votre idée</small>
        </div>
        
        <div class="form-group">
            <label for="theme_id">Thème *</label>
            <select id="theme_id" name="theme_id" required>
                <option value="">Sélectionnez un thème</option>
                <?php while ($theme = $themes->fetch(PDO::FETCH_ASSOC)): ?>
                    <option value="<?php echo $theme['id']; ?>"><?php echo htmlspecialchars($theme['name']); ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        
        <div class="form-group">
            <label for="description">Description détaillée *</label>
            <textarea id="description" name="description" rows="6" required></textarea>
            <small class="form-text">Décrivez votre idée de manière détaillée, en expliquant son intérêt et sa mise en œuvre possible</small>
        </div>
        
        <button type="submit" class="btn btn-primary">Soumettre l'idée</button>
        <a href="<?php echo BASE_URL; ?>index.php?action=employee_dashboard" class="btn btn-secondary">Annuler</a>
    </form>
</div>

<script>
function validateIdeaForm() {
    const title = document.getElementById('title');
    const theme = document.getElementById('theme_id');
    const description = document.getElementById('description');
    let isValid = true;
    
    if (!title.value.trim()) {
        alert('Le titre est requis');
        isValid = false;
        title.focus();
    }
    
    if (!theme.value) {
        alert('Veuillez sélectionner un thème');
        isValid = false;
        theme.focus();
    }
    
    if (!description.value.trim()) {
        alert('La description est requise');
        isValid = false;
        description.focus();
    } else if (description.value.trim().length < 20) {
        alert('La description doit contenir au moins 20 caractères');
        isValid = false;
        description.focus();
    }
    
    return isValid;
}
</script>

<?php include 'views/front/footer.php'; ?>