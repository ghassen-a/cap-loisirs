<?php $pageTitle = "Activités"; ?>

<div class="card">
    <h2>🏋️ Liste des Activités</h2>
    <p>Total : <?php echo count($activites); ?> activité(s)</p>
    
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
                <td><?php echo htmlspecialchars($activite['nomActivite']); ?></td>
                <td><?php echo number_format($activite['coutUnitaire'], 2); ?> €</td>
                <td><?php echo number_format($activite['prixUnitaire'], 2); ?> €</td>
                <td><?php echo number_format($marge, 2); ?> €</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
