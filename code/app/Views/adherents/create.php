<?php $pageTitle = "Ajouter un adhérent"; ?>
<div class="card">
    <h2>➕ Nouvel Adhérent</h2>
    <form method="POST" action="/adherents/store">
        <div class="form-row">
            <div class="form-group">
                <label>Nom *</label>
                <input type="text" name="nom" required>
            </div>
            <div class="form-group">
                <label>Prénom *</label>
                <input type="text" name="prenom" required>
            </div>
        </div>
        <div class="form-group">
            <label>Adresse *</label>
            <input type="text" name="adresse" required>
        </div>
        <div class="form-row">
            <div class="form-group">
                <label>Code Postal *</label>
                <input type="text" name="codePostal" pattern="[0-9]{5}" required>
            </div>
            <div class="form-group">
                <label>Ville *</label>
                <input type="text" name="ville" required>
            </div>
        </div>
        <div class="form-group">
            <label>Date de naissance *</label>
            <input type="date" name="dateNaissance" required>
        </div>
        <div class="form-actions">
            <a href="/adherents" class="btn btn-secondary">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
        </div>
    </form>
</div>
