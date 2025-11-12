<?php

require_once __DIR__ . '/../Models/Activite.php';

class ActiviteController {
    public function index(): void {
        $activite = new Activite();
        $activites = $activite->getAll();
        
        $pageTitle = "Activités";
        $pageIcon = "dumbbell";
        
        require_once __DIR__ . '/../Views/layout/header.php';
        require_once __DIR__ . '/../Views/activites/index.php';
        require_once __DIR__ . '/../Views/layout/footer.php';
    }
}
