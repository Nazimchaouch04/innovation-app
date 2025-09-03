<?php
// Rediriger les utilisateurs déjà connectés
if (isset($_SESSION['user_id'])) {
    switch ($_SESSION['role']) {
        case 'admin':
            header('Location: ' . BASE_URL . 'index.php?action=admin_dashboard');
            break;
        case 'employee':
            header('Location: ' . BASE_URL . 'index.php?action=employee_dashboard');
            break;
        case 'evaluator':
            header('Location: ' . BASE_URL . 'index.php?action=evaluator_dashboard');
            break;
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Système de Gestion d'Idées</title>
    <link rel="stylesheet" href="<?php echo CSS_PATH; ?>front.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .login-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
            padding: 30px;
            text-align: center;
        }
        
        .login-logo {
            margin-bottom: 20px;
        }
        
        .login-logo h1 {
            color: #333;
            margin: 0;
            font-size: 28px;
        }
        
        .login-logo p {
            color: #666;
            margin: 5px 0 0;
        }
        
        .form-group {
            margin-bottom: 20px;
            text-align: left;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #555;
            font-weight: 500;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            box-sizing: border-box;
        }
        
        .form-group input:focus {
            border-color: #667eea;
            outline: none;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }
        
        .btn-login {
            background: #667eea;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .btn-login:hover {
            background: #5a67d8;
        }
        
        .error {
            background: #ffebee;
            color: #c62828;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #c62828;
        }
        
        .demo-accounts {
            margin-top: 25px;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
            text-align: left;
        }
        
        .demo-accounts h3 {
            margin-top: 0;
            color: #495057;
            font-size: 16px;
        }
        
        .demo-accounts ul {
            padding-left: 20px;
            margin-bottom: 0;
        }
        
        .demo-accounts li {
            margin-bottom: 8px;
            color: #6c757d;
            font-size: 14px;
        }
        
        .demo-accounts strong {
            color: #495057;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-logo">
            <h1>Plateforme d'Innovation</h1>
            <p>Connectez-vous à votre espace</p>
        </div>
        
        <?php if (isset($_GET['error']) && $_GET['error'] == 'auth'): ?>
            <div class="error">
                Nom d'utilisateur ou mot de passe incorrect.
            </div>
        <?php endif; ?>
        
        <?php if (isset($_GET['message']) && $_GET['message'] == 'logout'): ?>
            <div class="success" style="background: #e8f5e9; color: #2e7d32; padding: 10px; border-radius: 5px; margin-bottom: 20px; border-left: 4px solid #2e7d32;">
                Vous avez été déconnecté avec succès.
            </div>
        <?php endif; ?>
        
        <form method="POST" action="<?php echo BASE_URL; ?>index.php?action=login">
            <div class="form-group">
                <label for="username">Nom d'utilisateur</label>
                <input type="text" id="username" name="username" required autofocus>
            </div>
            
            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="btn-login">Se connecter</button>
        </form>
        
        <div class="demo-accounts">
            <h3>Comptes de démonstration :</h3>
            <ul>
                <li><strong>Admin:</strong> admin / password</li>
                <li><strong>Employé:</strong> employee / password</li>
                <li><strong>Évaluateur:</strong> evaluator / password</li>
            </ul>
        </div>
    </div>

    <script>
        document.querySelector('form').addEventListener('submit', function(e) {
            const username = document.getElementById('username');
            const password = document.getElementById('password');
            let isValid = true;
            
            if (!username.value.trim()) {
                alert('Le nom d\'utilisateur est requis');
                isValid = false;
                username.focus();
            } else if (!password.value.trim()) {
                alert('Le mot de passe est requis');
                isValid = false;
                password.focus();
            }
            
            if (!isValid) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>