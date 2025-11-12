<?php 
$pageTitle = "Séances"; 
$pageIcon = "calendar-alt";
?>

<section class="seances-table">
    <h2><i class="fas fa-calendar-alt"></i> Liste des Séances (<?= count($seances) ?>)</h2>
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
                <td><strong><?= $s['numSeance'] ?></strong></td>
                <td><?= htmlspecialchars($s['nomActivite']) ?></td>
                <td><?= date('d/m/Y', strtotime($s['dateDebut'])) ?></td>
                <td><?= date('H:i', strtotime($s['heureDebut'])) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</section>
