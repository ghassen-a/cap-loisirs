<?php 
$pageTitle = "Dashboard"; 
$pageIcon = "home";
?>

<div class="stats-bar">
    <div class="stat-item">
        <span class="stat-value"><?= $nbAdherents ?></span>
        <span class="stat-text">adhérents</span>
    </div>
    <span class="stat-separator">|</span>
    <div class="stat-item">
        <span class="stat-value"><?= $nbActivites ?></span>
        <span class="stat-text">activités</span>
    </div>
    <span class="stat-separator">|</span>
    <div class="stat-item">
        <span class="stat-value"><?= $nbSeances ?></span>
        <span class="stat-text">séances</span>
    </div>
</div>

<div class="card" style="margin-top: 30px;">
    <h3 style="margin-bottom: 15px; color: #333; font-weight: 500;">Prochaines séances</h3>
    
    <?php if (empty($seances)): ?>
        <p style="color: #999;">Aucune séance programmée</p>
    <?php else: ?>
        <div class="seances-list">
            <?php foreach ($seances as $s): ?>
            <div class="seance-item">
                <strong><?= htmlspecialchars($s['nomActivite']) ?></strong>
                <span style="color: #666;">
                    <?= date('d/m/Y', strtotime($s['dateDebut'])) ?> 
                    à <?= date('H:i', strtotime($s['heureDebut'])) ?>
                </span>
            </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
