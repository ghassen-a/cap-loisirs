<?php

require_once __DIR__ . '/../Models/Adherent.php';

class AdherentController {
    public function index(): void {
        $adherent = new Adherent();
        $adherents = $adherent->getAll();
        
        $pageTitle = "Adhérents";
        $pageIcon = "users";
        
        require_once __DIR__ . '/../Views/layout/header.php';
        require_once __DIR__ . '/../Views/adherents/index.php';
        require_once __DIR__ . '/../Views/layout/footer.php';
    }

    public function create(): void {
        $pageTitle = "Ajouter un Adhérent";
        $pageIcon = "user-plus";
        
        require_once __DIR__ . '/../Views/layout/header.php';
        require_once __DIR__ . '/../Views/adherents/create.php';
        require_once __DIR__ . '/../Views/layout/footer.php';
    }

    public function store(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $adherent = new Adherent();
            $adherent->create($_POST);
            header('Location: /adherents');
            exit;
        }
    }

    public function edit(): void {
        $id = $_GET['id'] ?? null;
        if ($id) {
            $adherent = new Adherent();
            $data = $adherent->getById($id);
            
            $pageTitle = "Modifier un Adhérent";
            $pageIcon = "user-edit";
            
            require_once __DIR__ . '/../Views/layout/header.php';
            require_once __DIR__ . '/../Views/adherents/edit.php';
            require_once __DIR__ . '/../Views/layout/footer.php';
        }
    }

    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $adherent = new Adherent();
            $adherent->update($_POST['numAdherent'], $_POST);
            header('Location: /adherents');
            exit;
        }
    }

    public function delete(): void {
        $id = $_POST['numAdherent'] ?? null;
        if ($id) {
            $adherent = new Adherent();
            $adherent->delete($id);
        }
        header('Location: /adherents');
        exit;
    }
}
