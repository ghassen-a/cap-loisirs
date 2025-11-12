<?php 
$pageTitle = "Adhérents"; 
$pageIcon = "users";
?>

<div class="page-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
    <div class="search-bar" style="flex: 1; max-width: 400px;">
        <input type="text" class="search-input" placeholder="Rechercher un adhérent..." style="width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px;">
    </div>
    <a href="/adherents/create" class="btn-add" style="padding: 12px 20px; background: #FF6B35; color: white; border-radius: 8px; text-decoration: none; display: flex; align-items: center; gap: 8px;">
        <i class="fas fa-plus"></i> Ajouter
    </a>
</div>

<section class="adherents-grid">
    <?php foreach ($adherents as $adherent): ?>
    <article class="adherent-card">
        <div class="adherent-header">
            <div class="adherent-info">
                <h3><?= htmlspecialchars($adherent['prenom']) ?> <?= htmlspecialchars($adherent['nom']) ?></h3>
                <p class="adherent-ville">
                    <i class="fas fa-map-marker-alt"></i>
                    <?= htmlspecialchars($adherent['ville']) ?>
                </p>
            </div>
            <span class="adherent-id">#<?= str_pad($adherent['numAdherent'], 3, '0', STR_PAD_LEFT) ?></span>
        </div>
        <div class="adherent-actions">
            <a href="/adherents/edit?id=<?= $adherent['numAdherent'] ?>" class="btn-action btn-view">
                <i class="fas fa-eye"></i> Voir
            </a>
            <a href="/adherents/edit?id=<?= $adherent['numAdherent'] ?>" class="btn-action btn-edit">
                <i class="fas fa-edit"></i> Modifier
            </a>
        </div>
    </article>
    <?php endforeach; ?>
</section>
