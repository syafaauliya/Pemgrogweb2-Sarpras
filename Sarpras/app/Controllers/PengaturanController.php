<?php
class PengaturanController {
    public function index() {
        $theme = isset($_GET['theme']) && $_GET['theme'] === 'light' ? 'light' : 'dark';
        require_once __DIR__ . '/../Views/pengaturan/index.php';
    }
}
