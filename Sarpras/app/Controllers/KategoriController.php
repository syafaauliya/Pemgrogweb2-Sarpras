<?php
require_once __DIR__ . '/../Models/Kategori.php';

class KategoriController {
    public function index() {
        $theme = isset($_GET['theme']) && $_GET['theme'] === 'light' ? 'light' : 'dark';
        $kategoriList = Kategori::all();

        require_once __DIR__ . '/../Views/kategori/index.php';
    }
}
