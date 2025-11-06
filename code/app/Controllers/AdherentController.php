<?php

class AdherentController {
    public function index(): void {
        require_once __DIR__ . '/../Models/Adherent.php';
        
        $adherentModel = new Adherent();
        $adherents = $adherentModel->getAll();
        
        require_once __DIR__ . '/../Views/layout/header.php';
        require_once __DIR__ . '/../Views/adherents/index.php';
        require_once __DIR__ . '/../Views/layout/footer.php';
    }
}
