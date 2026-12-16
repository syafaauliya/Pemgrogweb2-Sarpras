<?php

require_once __DIR__ . '/../Models/Aset.php';

class DashboardController
{
    public function index()
    {
        $theme = isset($_GET['theme']) &&
                 $_GET['theme'] === 'light'
            ? 'light'
            : 'dark';

        // Statistik utama
        $stats = Aset::getStats();

        // Distribusi kategori
        $categoryStats =
            Aset::getCategoryStats();

        // 5 aset terbaru
        $recentAssets =
            Aset::getRecentAssets(5);

        require_once
            __DIR__ .
            '/../Views/dashboard/index.php';
    }
}