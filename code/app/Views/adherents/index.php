<?php $pageTitle = "Adhérents"; ?>
<div style="display: flex; justify-content: space-between; margin-bottom: 20px;">
    <h2>👥 Adhérents (<?php echo count($adherents); ?>)</h2>
    <a href="/adherents/create" class="btn btn-primary">+ Ajouter</a>
</div>
<div class="card">
    <table>
        <thead>
            <tr><th>N°</th><th>Nom</th><th>Prénom</th><th>Ville</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php foreach ($adherents as $a): ?>
            <tr>
                <td><?= $a['numAdherent'] ?></td>
                <td><?= htmlspecialchars($a['nom']) ?></td>
                <td><?= htmlspecialchars($a['prenom']) ?></td>
                <td><?= htmlspecialchars($a['ville']) ?></td>
                <td>
                    <a href="/adherents/edit?id=<?= $a['numAdherent'] ?>" class="btn btn-primary">✏️</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
