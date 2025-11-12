<?php $pageTitle = "Modifier adhérent"; ?>
<div class="card">
    <h2>✏️ Modifier l'adhérent</h2>
    <form method="POST" action="/adherents/update">
        <input type="hidden" name="id" value="<?= $adherent['numAdherent'] ?>">
        <div class="form-row">
            <div class="form-group">
                <label>Nom *</label>
                <input type="text" name="nom" value="<?= htmlspecialchars($adherent['nom']) ?>" required>
            </div>
            <div class="form-group">
                <label>Prénom *</label>
                <input type="text" name="prenom" value="<?= htmlspecialchars($adherent['prenom']) ?>" required>
            </div>
        </div>
        <div class="form-group">
            <label>Adresse *</label>
            <input type="text" name="adresse" value="<?= htmlspecialchars($adherent['adresse']) ?>" required>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Code Postal *</label>
                <input type="text" name="codePostal" value="<?= htmlspecialchars($adherent['codePostal']) ?>" required>
            </div>
            <div class="form-group">
                <label>Ville *</label>
                <input type="text" name="ville" value="<?= htmlspecialchars($adherent['ville']) ?>" required>
            </div>
        </div>
        <div class="form-group">
            <label>Date de naissance *</label>
            <input type="date" name="dateNaissance" value="<?= $adherent['dateNaissance'] ?>" required>
        </div>
        <div class="form-actions">
            <a href="/adherents" class="btn btn-secondary">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <button type="button" onclick="if(confirm('Supprimer?')) document.getElementById('deleteForm').submit()" class="btn" style="background:#dc3545;color:white">🗑️ Supprimer</button>
        </div>
    </form>
    <form id="deleteForm" method="POST" action="/adherents/delete" style="display:none">
        <input type="hidden" name="id" value="<?= $adherent['numAdherent'] ?>">
    </form>
</div>
