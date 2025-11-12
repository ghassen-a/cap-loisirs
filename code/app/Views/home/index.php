<section class="stats-section">
    <article class="stat-card">
        <i class="fas fa-users stat-icon"></i>
        <div class="stat-number"><?= $nbAdherents ?></div>
        <div class="stat-label">Adhérents</div>
    </article>

    <article class="stat-card">
        <i class="fas fa-dumbbell stat-icon"></i>
        <div class="stat-number"><?= $nbActivites ?></div>
        <div class="stat-label">Activités</div>
    </article>

    <article class="stat-card">
        <i class="fas fa-calendar-alt stat-icon"></i>
        <div class="stat-number"><?= $nbSeances ?></div>
        <div class="stat-label">Séances</div>
    </article>
</section>

<section class="seances-section">
    <h2 class="section-title">
        <i class="fas fa-calendar-check"></i>
        Prochaines Séances
    </h2>
    
    <?php if (empty($seances)): ?>
        <p style="color: #999; text-align: center; padding: 20px;">Aucune séance programmée</p>
    <?php else: ?>
        <?php foreach ($seances as $s): ?>
        <article class="seance-item">
            <div class="seance-info">
                <h3 class="seance-name"><?= htmlspecialchars($s['nomActivite']) ?></h3>
                <p class="seance-date">
                    <time datetime="<?= $s['dateDebut'] ?>T<?= $s['heureDebut'] ?>">
                        <?= date('d/m/Y', strtotime($s['dateDebut'])) ?> à <?= date('H:i', strtotime($s['heureDebut'])) ?>
                    </time>
                </p>
            </div>
            <button class="btn-details">Détails</button>
        </article>
        <?php endforeach; ?>
    <?php endif; ?>
</section>

<section class="activites-section">
    <h2 class="section-title">
        <i class="fas fa-star"></i>
        Activités Populaires
    </h2>
    
    <?php if (empty($activitesPopulaires)): ?>
        <p style="color: #999; text-align: center; padding: 20px;">Aucune participation enregistrée</p>
    <?php else: ?>
        <?php foreach ($activitesPopulaires as $act): ?>
        <article class="activite-item">
            <div class="activite-info">
                <h3 class="activite-name"><?= htmlspecialchars($act['nomActivite']) ?></h3>
                <p class="activite-participants"><?= $act['nb_participants'] ?> participant<?= $act['nb_participants'] > 1 ? 's' : '' ?></p>
            </div>
            <i class="fas fa-star activite-badge"></i>
        </article>
        <?php endforeach; ?>
    <?php endif; ?>
</section>
