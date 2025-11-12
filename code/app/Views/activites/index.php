<?php 
$pageTitle = "Activités"; 
$pageIcon = "dumbbell";
?>

<div class="page-header">
    <h2 style="margin: 0;">
        <i class="fas fa-dumbbell"></i>
        Catalogue des Activités
    </h2>
</div>

<section class="activites-grid" aria-label="Liste des activités">
    <?php foreach ($activites as $activite): ?>
    <?php $marge = $activite['prixUnitaire'] - $activite['coutUnitaire']; ?>
    <article class="activite-card">
        <div class="activite-header">
            <h3><?= htmlspecialchars($activite['nomActivite']) ?></h3>
            <span class="activite-badge">#<?= $activite['numActivite'] ?></span>
        </div>
        <div class="activite-pricing">
            <div class="price-item">
                <span class="price-label">Coût</span>
                <span class="price-value"><?= number_format($activite['coutUnitaire'], 2) ?> €</span>
            </div>
            <div class="price-item">
                <span class="price-label">Prix</span>
                <span class="price-value price-highlight"><?= number_format($activite['prixUnitaire'], 2) ?> €</span>
            </div>
            <div class="price-item marge">
                <span class="price-label">Marge</span>
                <span class="price-value marge-value"><?= number_format($marge, 2) ?> €</span>
            </div>
        </div>
    </article>
    <?php endforeach; ?>
</section>
