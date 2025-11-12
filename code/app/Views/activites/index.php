<?php 
$pageTitle = "Activités"; 
$pageIcon = "dumbbell";
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2 style="margin: 0;">
        <i class="fas fa-dumbbell" style="color: #666;"></i>
        Liste des Activités (<?php echo count($activites); ?>)
    </h2>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>N°</th>
                <th>Activité</th>
                <th>Coût unitaire</th>
                <th>Prix unitaire</th>
                <th>Marge</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($activites as $activite): ?>
            <?php $marge = $activite['prixUnitaire'] - $activite['coutUnitaire']; ?>
            <tr>
                <td><?php echo htmlspecialchars($activite['numActivite']); ?></td>
                <td><strong><?php echo htmlspecialchars($activite['nomActivite']); ?></strong></td>
                <td><?php echo number_format($activite['coutUnitaire'], 2); ?> €</td>
                <td><?php echo number_format($activite['prixUnitaire'], 2); ?> €</td>
                <td><strong><?php echo number_format($marge, 2); ?> €</strong></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
