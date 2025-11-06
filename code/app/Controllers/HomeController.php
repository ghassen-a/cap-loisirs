<?php

class HomeController {
    public function index(): void {
        require_once __DIR__ . '/../Views/layout/header.php';
        echo '<h1>🏠 Dashboard Centre de Loisirs</h1>';
        echo '<p>Bienvenue sur l\'application de gestion</p>';
        require_once __DIR__ . '/../Views/layout/footer.php';
    }
}
