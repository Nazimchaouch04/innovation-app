<?php include 'views/admin/header.php'; ?>

<div class="admin-content">
    <h1>Gestion des thèmes</h1>
    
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
                case 'in_use':
                    echo 'alert-error';
                    break;
                default:
                    echo 'alert-info';
            }
        ?>">
            <?php
            switch ($_GET['message']) {
                case 'created': echo "Thème créé avec succès!"; break;
                case 'updated': echo "Thème mis à jour avec succès!"; break;
                case 'deleted': echo "Thème supprimé avec succès!"; break;
                case 'error': echo "Une erreur s'est produite."; break;
                case 'not_found': echo "Thème non trouvé."; break;
                case 'in_use': echo "Impossible de supprimer : ce thème est utilisé par des idées."; break;
            }
            ?>
        </div>
    <?php endif; ?>
    
    <div class="action-buttons">
        <a href="<?php echo BASE_URL; ?>index.php?action=admin_themes&action_type=create" class="btn btn-primary">Créer un nouveau thème</a>
    </div>
    
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Description</th>
                <th>Créé par</th>
                <th>Date de création</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($themes->rowCount() > 0): ?>
                <?php while ($theme = $themes->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?php echo $theme['id']; ?></td>
                        <td><?php echo htmlspecialchars($theme['name']); ?></td>
                        <td><?php echo htmlspecialchars($theme['description']); ?></td>
                        <td><?php echo htmlspecialchars($theme['created_by_name']); ?></td>
                        <td><?php echo date('d/m/Y à H:i', strtotime($theme['created_at'])); ?></td>
                        <td>
                            <a href="<?php echo BASE_URL; ?>index.php?action=admin_themes&action_type=edit&id=<?php echo $theme['id']; ?>" class="btn btn-sm btn-warning">Modifier</a>
                            <a href="<?php echo BASE_URL; ?>index.php?action=admin_themes&action_type=delete&id=<?php echo $theme['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce thème?')">Supprimer</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="text-center">Aucun thème trouvé</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'views/admin/footer.php'; ?>