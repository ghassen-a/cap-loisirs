<?php 
$pageTitle = "Modifier adhérent"; 
$pageIcon = "user-edit";
?>

<div class="card">
    <h2 style="margin-bottom: 20px; color: #333; font-weight: 500;">Modifier l'adhérent</h2>
    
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
                <input type="text" name="codePostal" value="<?= htmlspecialchars($adherent['codePostal']) ?>" pattern="[0-9]{5}" required>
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
            <button type="button" onclick="if(confirm('Supprimer cet adhérent ?')) document.getElementById('deleteForm').submit()" class="btn btn-danger">
                Supprimer
            </button>
        </div>
    </form>
    
    <form id="deleteForm" method="POST" action="/adherents/delete" style="display:none">
        <input type="hidden" name="id" value="<?= $adherent['numAdherent'] ?>">
    </form>
</div>
