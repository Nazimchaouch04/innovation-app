<?php include 'views/admin/header.php'; ?>

<div class="admin-content">
    <h1><?php echo isset($_GET['action_type']) && $_GET['action_type'] == 'edit' ? 'Modifier' : 'Créer'; ?> un thème</h1>
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST" action="<?php echo BASE_URL; ?>index.php?action=admin_themes&action_type=<?php echo isset($_GET['action_type']) && $_GET['action_type'] == 'edit' ? 'edit&id=' . $this->themeModel->id : 'create'; ?>" onsubmit="return validateThemeForm()">
        <div class="form-group">
            <label for="name">Nom du thème *</label>
            <input type="text" id="name" name="name" 
                   value="<?php echo isset($this->themeModel->name) ? htmlspecialchars($this->themeModel->name) : ''; ?>" 
                   required maxlength="100">
        </div>
        
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4"><?php 
                echo isset($this->themeModel->description) ? htmlspecialchars($this->themeModel->description) : ''; 
            ?></textarea>
        </div>
        
        <button type="submit" class="btn btn-primary"><?php echo isset($_GET['action_type']) && $_GET['action_type'] == 'edit' ? 'Modifier' : 'Créer'; ?></button>
        <a href="<?php echo BASE_URL; ?>index.php?action=admin_themes" class="btn btn-secondary">Annuler</a>
    </form>
</div>

<script>
function validateThemeForm() {
    const name = document.getElementById('name');
    let isValid = true;
    
    if (!name.value.trim()) {
        alert('Le nom du thème est requis');
        isValid = false;
        name.focus();
    }
    
    return isValid;
}
</script>

<?php include 'views/admin/footer.php'; ?>