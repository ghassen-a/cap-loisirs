<?php

class SeanceController {
    public function index(): void {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::getInstance()->getConnection();
        
        $seances = $db->query("
            SELECT s.*, a.nomActivite 
            FROM Seances s 
            JOIN Activites a ON s.numActivite = a.numActivite 
            ORDER BY s.dateDebut DESC, s.heureDebut DESC
        ")->fetchAll();
        
        require_once __DIR__ . '/../Views/layout/header.php';
        require_once __DIR__ . '/../Views/seances/index.php';
        require_once __DIR__ . '/../Views/layout/footer.php';
    }
}
