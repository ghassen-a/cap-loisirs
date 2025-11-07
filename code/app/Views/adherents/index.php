<?php $pageTitle = "Adhérents"; ?>

<div class="card">
    <h2>📋 Liste des Adhérents</h2>
    <p>Total : <?php echo count($adherents); ?> adhérent(s)</p>
    
    <table>
        <thead>
            <tr>
                <th>N°</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Ville</th>
                <th>Date naissance</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($adherents as $adherent): ?>
            <tr>
                <td><?php echo htmlspecialchars($adherent['numAdherent']); ?></td>
                <td><?php echo htmlspecialchars($adherent['nom']); ?></td>
                <td><?php echo htmlspecialchars($adherent['prenom']); ?></td>
                <td><?php echo htmlspecialchars($adherent['ville']); ?></td>
                <td><?php echo date('d/m/Y', strtotime($adherent['dateNaissance'])); ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
