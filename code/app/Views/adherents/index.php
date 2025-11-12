<?php 
$pageTitle = "Adhérents"; 
$pageIcon = "users";
?>

<div class="page-header">
    <div class="search-bar">
        <input type="text" class="search-input" placeholder="Rechercher un adhérent..." aria-label="Rechercher un adhérent">
    </div>
    <a href="/adherents/create" class="btn-add" aria-label="Ajouter un adhérent">
        <i class="fas fa-plus"></i> Ajouter
    </a>
</div>

<section class="adherents-grid" aria-label="Liste des adhérents">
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
