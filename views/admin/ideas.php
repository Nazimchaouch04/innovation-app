<?php include 'views/admin/header.php'; ?>

<div class="admin-content">
    <h1>Gestion des idées</h1>
    
    <?php if (isset($_GET['message'])): ?>
        <div class="alert <?php 
            switch ($_GET['message']) {
                case 'status_updated':
                    echo 'alert-success';
                    break;
                case 'error':
                case 'not_found':
                    echo 'alert-error';
                    break;
                default:
                    echo 'alert-info';
            }
        ?>">
            <?php
            switch ($_GET['message']) {
                case 'status_updated': echo "Statut de l'idée mis à jour avec succès!"; break;
                case 'error': echo "Une erreur s'est produite."; break;
                case 'not_found': echo "Idée non trouvée."; break;
            }
            ?>
        </div>
    <?php endif; ?>
    
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Titre</th>
                <th>Thème</th>
                <th>Soumis par</th>
                <th>Date de soumission</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($ideas->rowCount() > 0): ?>
                <?php while ($idea = $ideas->fetch(PDO::FETCH_ASSOC)): ?>
                    <tr>
                        <td><?php echo $idea['id']; ?></td>
                        <td><?php echo htmlspecialchars($idea['title']); ?></td>
                        <td><?php echo htmlspecialchars($idea['theme_name']); ?></td>
                        <td><?php echo htmlspecialchars($idea['submitted_by_name']); ?></td>
                        <td><?php echo date('d/m/Y à H:i', strtotime($idea['submitted_at'])); ?></td>
                        <td>
                            <form method="POST" action="<?php echo BASE_URL; ?>index.php?action=admin_ideas&action_type=update_status" style="display:inline;">
                                <input type="hidden" name="id" value="<?php echo $idea['id']; ?>">
                                <select name="status" onchange="this.form.submit()" class="form-select">
                                    <option value="pending" <?php echo $idea['status'] == 'pending' ? 'selected' : ''; ?>>En attente</option>
                                    <option value="under_review" <?php echo $idea['status'] == 'under_review' ? 'selected' : ''; ?>>En évaluation</option>
                                    <option value="accepted" <?php echo $idea['status'] == 'accepted' ? 'selected' : ''; ?>>Acceptée</option>
                                    <option value="rejected" <?php echo $idea['status'] == 'rejected' ? 'selected' : ''; ?>>Rejetée</option>
                                </select>
                            </form>
                        </td>
                        <td>
                            <a href="<?php echo BASE_URL; ?>index.php?action=admin_ideas&action_type=view&id=<?php echo $idea['id']; ?>" class="btn btn-sm btn-info">Voir détails</a>
                            <a href="<?php echo BASE_URL; ?>index.php?action=admin_ideas&action_type=delete&id=<?php echo $idea['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette idée?')">Supprimer</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="7" class="text-center">Aucune idée trouvée</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include 'views/admin/footer.php'; ?>