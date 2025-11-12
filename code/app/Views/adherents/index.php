<?php 
$pageTitle = "Adhérents"; 
$pageIcon = "users";
?>

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; gap: 15px; flex-wrap: wrap;">
    <input type="text" placeholder="Rechercher un adhérent..." style="flex: 1; min-width: 250px; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-size: 14px;">
    <a href="/adherents/create" style="padding: 12px 20px; background: #FF6B35; color: white; border: none; border-radius: 8px; text-decoration: none; display: flex; align-items: center; gap: 8px; white-space: nowrap;">
        <i class="fas fa-plus"></i> Ajouter
    </a>
</div>

<section style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px;">
    <?php foreach ($adherents as $adherent): ?>
    <article style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
        <div style="display: flex; justify-content: space-between; margin-bottom: 15px;">
            <div>
                <h3 style="font-size: 18px; font-weight: 600; margin: 0 0 5px 0;"><?= htmlspecialchars($adherent['prenom']) ?> <?= htmlspecialchars($adherent['nom']) ?></h3>
                <p style="font-size: 14px; color: #666; margin: 0;">
                    <i class="fas fa-map-marker-alt"></i>
                    <?= htmlspecialchars($adherent['ville']) ?>
                </p>
            </div>
            <span style="background: #f5f5f5; padding: 4px 12px; border-radius: 12px; font-size: 12px; color: #666; height: fit-content;">#<?= str_pad($adherent['numAdherent'], 3, '0', STR_PAD_LEFT) ?></span>
        </div>
        <div style="display: flex; gap: 10px;">
            <a href="/adherents/edit?id=<?= $adherent['numAdherent'] ?>" style="flex: 1; padding: 10px; border-radius: 8px; text-align: center; font-size: 14px; font-weight: 500; background: #F5F5F5; color: #666; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 5px;">
                <i class="fas fa-eye"></i> Voir
            </a>
            <a href="/adherents/edit?id=<?= $adherent['numAdherent'] ?>" style="flex: 1; padding: 10px; border-radius: 8px; text-align: center; font-size: 14px; font-weight: 500; background: #F7B801; color: #333; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 5px;">
                <i class="fas fa-edit"></i> Modifier
            </a>
        </div>
    </article>
    <?php endforeach; ?>
</section>
