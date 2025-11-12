<?php 
$pageTitle = "Activités"; 
$pageIcon = "dumbbell";
?>

<div style="text-align: center; margin-bottom: 30px; padding: 20px; background: white;">
    <h2 style="font-size: 24px; color: #333; margin: 0;">
        <i class="fas fa-dumbbell"></i> Catalogue des Activités
    </h2>
</div>

<main class="adherents-list">
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">
        <?php foreach ($activites as $activite): ?>
        <?php $marge = $activite['prixUnitaire'] - $activite['coutUnitaire']; ?>
        <article style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 2px solid #f5f5f5;">
                <h3 style="font-size: 18px; font-weight: 600; margin: 0;"><?= htmlspecialchars($activite['nomActivite']) ?></h3>
                <span style="background: #F7B801; padding: 4px 12px; border-radius: 12px; font-size: 12px; color: #333; font-weight: 600;">#<?= $activite['numActivite'] ?></span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 10px;">
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #666;">Coût</span>
                    <span style="font-weight: 600;"><?= number_format($activite['coutUnitaire'], 2) ?> €</span>
                </div>
                <div style="display: flex; justify-content: space-between;">
                    <span style="color: #666;">Prix</span>
                    <span style="font-weight: 600; color: #FF6B35;"><?= number_format($activite['prixUnitaire'], 2) ?> €</span>
                </div>
                <div style="display: flex; justify-content: space-between; padding-top: 10px; border-top: 1px solid #f0f0f0;">
                    <span style="color: #666;">Marge</span>
                    <span style="font-weight: 600; font-size: 18px; color: #22c55e;"><?= number_format($marge, 2) ?> €</span>
                </div>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
</main>
