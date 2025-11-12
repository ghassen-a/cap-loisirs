<?php

class AdherentController {
    private $model;

    public function __construct() {
        require_once __DIR__ . '/../Models/Adherent.php';
        $this->model = new Adherent();
    }

    public function index(): void {
        $adherents = $this->model->getAll();
        require_once __DIR__ . '/../Views/layout/header.php';
        require_once __DIR__ . '/../Views/adherents/index.php';
        require_once __DIR__ . '/../Views/layout/footer.php';
    }

    public function create(): void {
        require_once __DIR__ . '/../Views/layout/header.php';
        require_once __DIR__ . '/../Views/adherents/create.php';
        require_once __DIR__ . '/../Views/layout/footer.php';
    }

    public function store(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->create($_POST);
            header('Location: /adherents');
            exit;
        }
    }

    public function edit(): void {
        $id = $_GET['id'] ?? 0;
        $adherent = $this->model->getById($id);
        require_once __DIR__ . '/../Views/layout/header.php';
        require_once __DIR__ . '/../Views/adherents/edit.php';
        require_once __DIR__ . '/../Views/layout/footer.php';
    }

    public function update(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->update($_POST['id'], $_POST);
            header('Location: /adherents');
            exit;
        }
    }

    public function delete(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->model->delete($_POST['id']);
            header('Location: /adherents');
            exit;
        }
    }
}
