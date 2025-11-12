<?php 
$pageTitle = "Séances"; 
$pageIcon = "calendar-alt";
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2 style="margin: 0;">
        <i class="fas fa-calendar-alt" style="color: #666;"></i>
        Liste des Séances (<?php echo count($seances); ?>)
    </h2>
</div>

<div class="card">
    <table>
        <thead>
            <tr>
                <th>N°</th>
                <th>Activité</th>
                <th>Date</th>
                <th>Heure</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($seances as $s): ?>
            <tr>
                <td><?= $s['numSeance'] ?></td>
                <td><strong><?= htmlspecialchars($s['nomActivite']) ?></strong></td>
                <td><?= date('d/m/Y', strtotime($s['dateDebut'])) ?></td>
                <td><?= date('H:i', strtotime($s['heureDebut'])) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
