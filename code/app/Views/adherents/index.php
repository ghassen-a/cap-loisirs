<?php 
$pageTitle = "Adhérents"; 
$pageIcon = "users";
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2 style="margin: 0;">
        <i class="fas fa-users" style="color: #666;"></i>
        Liste des Adhérents (<?php echo count($adherents); ?>)
    </h2>
    <a href="/adherents/create" class="btn btn-primary">
        <i class="fas fa-plus"></i> Ajouter
    </a>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>N°</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Ville</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($adherents as $a): ?>
            <tr>
                <td><?= $a['numAdherent'] ?></td>
                <td><?= htmlspecialchars($a['nom']) ?></td>
                <td><?= htmlspecialchars($a['prenom']) ?></td>
                <td><?= htmlspecialchars($a['ville']) ?></td>
                <td>
                    <a href="/adherents/edit?id=<?= $a['numAdherent'] ?>" class="btn-icon" title="Modifier">
                        <i class="fas fa-edit"></i>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
