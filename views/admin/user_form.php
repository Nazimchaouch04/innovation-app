<?php include 'views/admin/header.php'; ?>

<div class="admin-content">
    <h1><?php echo isset($_GET['action_type']) && $_GET['action_type'] == 'edit' ? 'Modifier' : 'Créer'; ?> un utilisateur</h1>
    
    <?php if (!empty($error)): ?>
        <div class="alert alert-error"><?php echo $error; ?></div>
    <?php endif; ?>
    
    <form method="POST" action="<?php echo BASE_URL; ?>index.php?action=admin_users&action_type=<?php echo isset($_GET['action_type']) && $_GET['action_type'] == 'edit' ? 'edit&id=' . $this->userModel->id : 'create'; ?>" onsubmit="return validateUserForm()">
        <div class="form-group">
            <label for="username">Nom d'utilisateur *</label>
            <input type="text" id="username" name="username" 
                   value="<?php echo isset($this->userModel->username) ? htmlspecialchars($this->userModel->username) : ''; ?>" 
                   required>
        </div>
        
        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" 
                   value="<?php echo isset($this->userModel->email) ? htmlspecialchars($this->userModel->email) : ''; ?>" 
                   required>
        </div>
        
        <div class="form-group">
            <label for="role">Rôle *</label>
            <select id="role" name="role" required>
                <option value="">Sélectionnez un rôle</option>
                <option value="admin" <?php echo (isset($this->userModel->role) && $this->userModel->role == 'admin') ? 'selected' : ''; ?>>Administrateur</option>
                <option value="employee" <?php echo (isset($this->userModel->role) && $this->userModel->role == 'employee') ? 'selected' : ''; ?>>Salarié</option>
                <option value="evaluator" <?php echo (isset($this->userModel->role) && $this->userModel->role == 'evaluator') ? 'selected' : ''; ?>>Évaluateur</option>
            </select>
        </div>
        
        <?php if (!isset($_GET['action_type']) || $_GET['action_type'] == 'create'): ?>
        <div class="form-group">
            <label for="password">Mot de passe *</label>
            <input type="password" id="password" name="password" required>
        </div>
        
        <div class="form-group">
            <label for="confirm_password">Confirmer le mot de passe *</label>
            <input type="password" id="confirm_password" name="confirm_password" required>
        </div>
        <?php endif; ?>
        
        <div class="form-group">
            <label>
                <input type="checkbox" name="is_active" value="1" 
                       <?php echo (!isset($this->userModel->is_active) || $this->userModel->is_active) ? 'checked' : ''; ?>>
                Utilisateur actif
            </label>
        </div>
        
        <button type="submit" class="btn btn-primary"><?php echo isset($_GET['action_type']) && $_GET['action_type'] == 'edit' ? 'Modifier' : 'Créer'; ?></button>
        <a href="<?php echo BASE_URL; ?>index.php?action=admin_users" class="btn btn-secondary">Annuler</a>
    </form>
</div>

<script>
function validateUserForm() {
    const username = document.getElementById('username');
    const email = document.getElementById('email');
    const role = document.getElementById('role');
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');
    let isValid = true;
    
    if (!username.value.trim()) {
        alert('Le nom d\'utilisateur est requis');
        isValid = false;
        username.focus();
    }
    
    if (!email.value.trim()) {
        alert('L\'email est requis');
        isValid = false;
        email.focus();
    } else if (!isValidEmail(email.value)) {
        alert('Format d\'email invalide');
        isValid = false;
        email.focus();
    }
    
    if (!role.value) {
        alert('Veuillez sélectionner un rôle');
        isValid = false;
        role.focus();
    }
    
    if (password && (!password.value.trim() || password.value.length < 6)) {
        alert('Le mot de passe doit contenir au moins 6 caractères');
        isValid = false;
        password.focus();
    }
    
    if (password && confirmPassword && password.value !== confirmPassword.value) {
        alert('Les mots de passe ne correspondent pas');
        isValid = false;
        confirmPassword.focus();
    }
    
    return isValid;
}

function isValidEmail(email) {
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}
</script>

<?php include 'views/admin/footer.php'; ?>