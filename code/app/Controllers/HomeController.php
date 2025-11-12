<?php

class HomeController {
    public function index(): void {
        require_once __DIR__ . '/../Core/Database.php';
        $db = Database::getInstance()->getConnection();
        
        // Stats
        $nbAdherents = $db->query("SELECT COUNT(*) as nb FROM Adherents")->fetch()['nb'];
        $nbActivites = $db->query("SELECT COUNT(*) as nb FROM Activites")->fetch()['nb'];
        $nbSeances = $db->query("SELECT COUNT(*) as nb FROM Seances")->fetch()['nb'];
        
        // Prochaines séances
        $seances = $db->query("
            SELECT s.dateDebut, s.heureDebut, a.nomActivite 
            FROM Seances s 
            JOIN Activites a ON s.numActivite = a.numActivite 
            WHERE s.dateDebut >= CURDATE() 
            ORDER BY s.dateDebut, s.heureDebut 
            LIMIT 5
        ")->fetchAll();
        
        require_once __DIR__ . '/../Views/layout/header.php';
        require_once __DIR__ . '/../Views/home/index.php';
        require_once __DIR__ . '/../Views/layout/footer.php';
    }
}
