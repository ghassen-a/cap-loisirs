<main style="max-width: 800px; margin: 0 auto; padding: 30px;">
    <form method="POST" action="/adherents/update" style="background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
        <input type="hidden" name="numAdherent" value="<?= $data['numAdherent'] ?>">
        
        <h2 style="margin-bottom: 20px; color: #333;">Informations personnelles</h2>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Nom *</label>
                <input type="text" name="nom" value="<?= htmlspecialchars($data['nom']) ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            </div>
            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Prénom *</label>
                <input type="text" name="prenom" value="<?= htmlspecialchars($data['prenom']) ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            </div>
        </div>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; font-weight: 500;">Date de naissance *</label>
            <input type="date" name="dateNaissance" value="<?= $data['dateNaissance'] ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
        </div>
        
        <h2 style="margin: 30px 0 20px; color: #333;">Adresse</h2>
        
        <div style="margin-bottom: 20px;">
            <label style="display: block; margin-bottom: 5px; font-weight: 500;">Rue *</label>
            <input type="text" name="adresse" value="<?= htmlspecialchars($data['adresse']) ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Code Postal *</label>
                <input type="text" name="codePostal" value="<?= htmlspecialchars($data['codePostal']) ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            </div>
            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Ville *</label>
                <input type="text" name="ville" value="<?= htmlspecialchars($data['ville']) ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            </div>
        </div>
        
        <p style="font-size: 12px; color: #666; margin-bottom: 25px;">* Champs obligatoires</p>
        
        <div style="display: flex; gap: 15px; justify-content: flex-end;">
            <a href="/adherents" style="padding: 12px 24px; background: white; color: #666; border: 1px solid #ddd; border-radius: 8px; text-decoration: none; font-weight: 500;">Annuler</a>
            <button type="submit" style="padding: 12px 24px; background: #FF6B35; color: white; border: none; border-radius: 8px; font-weight: 500; cursor: pointer;">Enregistrer</button>
            <button type="button" onclick="if(confirm('Supprimer cet adhérent ?')) document.getElementById('deleteForm').submit();" style="padding: 12px 24px; background: #dc3545; color: white; border: none; border-radius: 8px; font-weight: 500; cursor: pointer;">Supprimer</button>
        </div>
    </form>
    
    <form id="deleteForm" method="POST" action="/adherents/delete" style="display: none;">
        <input type="hidden" name="numAdherent" value="<?= $data['numAdherent'] ?>">
    </form>
</main>
