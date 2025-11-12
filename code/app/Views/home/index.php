<?php 
$pageTitle = "Dashboard"; 
$pageIcon = "home";
?>

<section class="stats-bar" aria-label="Statistiques du centre">
    <article class="stat-item">
        <span class="stat-value"><?= $nbAdherents ?></span>
        <span class="stat-text">adhérents</span>
    </article>
    <span class="stat-separator" aria-hidden="true">|</span>
    <article class="stat-item">
        <span class="stat-value"><?= $nbActivites ?></span>
        <span class="stat-text">activités</span>
    </article>
    <span class="stat-separator" aria-hidden="true">|</span>
    <article class="stat-item">
        <span class="stat-value"><?= $nbSeances ?></span>
        <span class="stat-text">séances</span>
    </article>
</section>

<section class="card" style="margin-top: 30px;" aria-labelledby="prochaines-seances">
    <h2 id="prochaines-seances" style="margin-bottom: 15px; color: #333; font-weight: 500;">Prochaines séances</h2>
    
    <?php if (empty($seances)): ?>
        <p style="color: #999;">Aucune séance programmée</p>
    <?php else: ?>
        <ul class="seances-list">
            <?php foreach ($seances as $s): ?>
            <li class="seance-item">
                <strong><?= htmlspecialchars($s['nomActivite']) ?></strong>
                <span style="color: #666;">
                    <time datetime="<?= $s['dateDebut'] ?>T<?= $s['heureDebut'] ?>">
                        <?= date('d/m/Y', strtotime($s['dateDebut'])) ?> 
                        à <?= date('H:i', strtotime($s['heureDebut'])) ?>
                    </time>
                </span>
            </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>
