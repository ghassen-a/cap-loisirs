<main class="adherents-list">
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px;">
        <?php foreach ($seances as $s): ?>
        <article style="background: white; border-radius: 12px; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 2px solid #f5f5f5;">
                <h3 style="font-size: 18px; font-weight: 600; margin: 0;"><?= htmlspecialchars($s['nomActivite']) ?></h3>
                <span style="background: #004E89; color: white; padding: 4px 12px; border-radius: 12px; font-size: 12px; font-weight: 600;">#<?= $s['numSeance'] ?></span>
            </div>
            <div style="display: flex; flex-direction: column; gap: 8px;">
                <div style="display: flex; align-items: center; gap: 8px; color: #666;">
                    <i class="fas fa-calendar" style="color: #FF6B35;"></i>
                    <span><?= date('d/m/Y', strtotime($s['dateDebut'])) ?></span>
                </div>
                <div style="display: flex; align-items: center; gap: 8px; color: #666;">
                    <i class="fas fa-clock" style="color: #F7B801;"></i>
                    <span><?= date('H:i', strtotime($s['heureDebut'])) ?></span>
                </div>
            </div>
        </article>
        <?php endforeach; ?>
    </div>
</main>
