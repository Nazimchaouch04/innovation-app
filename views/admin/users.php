<?php include 'views/admin/header.php'; ?>

<div class="admin-content">
    <h1>Gestion des utilisateurs</h1>
    
    <?php if (isset($_GET['message'])): ?>
        <div class="alert <?php 
            switch ($_GET['message']) {
                case 'created':
                case 'updated':
                case 'deleted':
                    echo 'alert-success';
                    break;
                case 'error':
                case 'not_found':
                case 'cannot_delete_self':
                    echo 'alert-error';
                    break;
                default:
                    echo 'alert-info';
            }
        ?>">
            <?php
            switch ($_GET['message']) {
                case 'created': echo "Utilisateur créé avec succès!"; break;
                case 'updated': echo "Utilisateur mis à jour avec succès!"; break;
                case 'deleted': echo "Utilisateur supprimé avec succès!"; break;
                case 'error': echo "Une erreur s'est produite."; break;
                case 'not_found': echo "Utilisateur non trouvé."; break;
                case 'cannot_delete_self': echo "Vous ne pouvez pas supprimer votre propre compte."; break;
            }
            ?>
        </div>
    <?php endif; ?>
    
    <div class="action-buttons">
        <a href="<?php echo BASE_URL; ?>index.php?action=admin_users&action_type=create" class="btn btn-primary">Créer un nouvel utilisateur</a>
    </div>
    
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom d'utilisateur</th>
                <th>Email</th>
                <th>Rôle</th>
                <th>Statut</th>
                <th>Date de création</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($users->rowCount() > 0): ?>
                <?php while ($user = $users->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?php echo $user['id']; ?></td>
                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo htmlspecialchars($user['role']); ?></td>
                        <td><?php echo $user['is_active'] ? 'Actif' : 'Inactif'; ?></td>
                        <td><?php echo date('d/m/Y à H:i', strtotime($user['created_at'])); ?></td>
                        <td>
                            <a href="<?php echo BASE_URL; ?>index.php?action=admin_users&action_type=edit&id=<?php echo $user['id']; ?>" class="btn btn-sm btn-warning">Modifier</a>
                            <a href="<?php echo BASE_URL; ?>index.php?action=admin_users&action_type=delete&id=<?php echo $user['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur?')">Supprimer</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center">Aucun utilisateur trouvé</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'views/admin/footer.php'; ?>