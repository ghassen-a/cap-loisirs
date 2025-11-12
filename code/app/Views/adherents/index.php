<?php 
$pageTitle = "Adhérents"; 
$pageIcon = "users";
?>

<!-- Barre de recherche HORS du container -->
<div class="search-bar">
    <input type="text" class="search-input" placeholder="Rechercher un adhérent...">
    <a href="/adherents/create" class="btn-add">+ Ajouter</a>
</div>

<!-- Liste des adhérents -->
<main class="adherents-list">
    <div class="adherents-grid">
        <?php foreach ($adherents as $adherent): ?>
        <article class="adherent-card">
            <div class="adherent-header">
                <div class="adherent-info">
                    <h3><?= htmlspecialchars($adherent['prenom']) ?> <?= htmlspecialchars($adherent['nom']) ?></h3>
                    <p class="adherent-ville"><?= htmlspecialchars($adherent['ville']) ?></p>
                </div>
                <span class="adherent-id">#<?= str_pad($adherent['numAdherent'], 3, '0', STR_PAD_LEFT) ?></span>
            </div>
            <div class="adherent-actions">
                <a href="/adherents/edit?id=<?= $adherent['numAdherent'] ?>" class="btn-action btn-view">Voir</a>
                <a href="/adherents/edit?id=<?= $adherent['numAdherent'] ?>" class="btn-action btn-edit">Modifier</a>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
</main>
