<?php

class ActiviteController {
    public function index(): void {
        require_once __DIR__ . '/../Models/Activite.php';
        
        $activiteModel = new Activite();
        $activites = $activiteModel->getAll();
        
        require_once __DIR__ . '/../Views/layout/header.php';
        require_once __DIR__ . '/../Views/activites/index.php';
        require_once __DIR__ . '/../Views/layout/footer.php';
    }
}
