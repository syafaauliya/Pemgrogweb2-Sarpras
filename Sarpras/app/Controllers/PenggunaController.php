<?php

require_once __DIR__ . '/../Models/Pengguna.php';
require_once __DIR__ . '/../../config/database.php';

class PenggunaController
{
    /*
    |--------------------------------------------------------------------------
    | DASHBOARD GURU / SISWA
    |--------------------------------------------------------------------------
    */
    public function dashboard()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
            header('Location: index.html');
            exit;
        }

        if (!in_array($_SESSION['role'] ?? '', ['guru', 'siswa'], true)) {
            header('Location: index.php?page=dashboard');
            exit;
        }

        $theme = (isset($_GET['theme']) && $_GET['theme'] === 'light') ? 'light' : 'dark';
        $userId = (int) ($_SESSION['user_id'] ?? 0);

        $stats = [
            'total' => 0,
            'menunggu' => 0,
            'diproses' => 0,
            'selesai' => 0
        ];
        $laporanSaya = [];
        $db = Database::getConnection();

        if ($db && $userId > 0) {
            $sqlStats = "
                SELECT
                    COUNT(*) AS total,
                    SUM(CASE WHEN status = 'menunggu' THEN 1 ELSE 0 END) AS menunggu,
                    SUM(CASE WHEN status IN ('diverifikasi', 'diproses') THEN 1 ELSE 0 END) AS diproses,
                    SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END) AS selesai
                FROM laporan_kerusakan
                WHERE user_id = ?
            ";

            $stmt = $db->prepare($sqlStats);
            if ($stmt) {
                $stmt->bind_param('i', $userId);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($row = $result->fetch_assoc()) {
                    $stats = [
                        'total' => (int) ($row['total'] ?? 0),
                        'menunggu' => (int) ($row['menunggu'] ?? 0),
                        'diproses' => (int) ($row['diproses'] ?? 0),
                        'selesai' => (int) ($row['selesai'] ?? 0)
                    ];
                }
                $stmt->close();
            }

            $sqlLaporan = "
                SELECT
                    lr.id,
                    lr.judul,
                    lr.jenis_kerusakan,
                    lr.status,
                    lr.tanggal_laporan,
                    l.nama_ruang,
                    a.nama_aset
                FROM laporan_kerusakan lr
                INNER JOIN lokasi l ON l.id = lr.lokasi_id
                LEFT JOIN aset a ON a.id = lr.aset_id
                WHERE lr.user_id = ?
                ORDER BY lr.id DESC
                LIMIT 5
            ";

            $stmt = $db->prepare($sqlLaporan);
            if ($stmt) {
                $stmt->bind_param('i', $userId);
                $stmt->execute();
                $result = $stmt->get_result();
                $laporanSaya = $result->fetch_all(MYSQLI_ASSOC);
                $stmt->close();
            }
        }

        require_once __DIR__ . '/../Views/pengguna/dashboard.php';
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL LAPORAN - GURU / SISWA
    |--------------------------------------------------------------------------
    */
    public function detailLaporan()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
            header('Location: index.html');
            exit;
        }

        if (!in_array($_SESSION['role'] ?? '', ['guru', 'siswa'], true)) {
            header('Location: index.php?page=dashboard');
            exit;
        }

        $theme = (($_GET['theme'] ?? 'dark') === 'light') ? 'light' : 'dark';
        $userId = (int) ($_SESSION['user_id'] ?? 0);
        $laporanId = (int) ($_GET['id'] ?? 0);

        if ($userId <= 0 || $laporanId <= 0) {
            header('Location: index.php?page=pengguna-dashboard&theme=' . urlencode($theme));
            exit;
        }

        $db = Database::getConnection();
        if (!$db) {
            die('Koneksi database gagal.');
        }

        $sql = "
            SELECT
                lr.id,
                lr.judul,
                lr.jenis_kerusakan,
                lr.deskripsi,
                lr.foto,
                lr.status,
                lr.catatan_admin,
                lr.tanggal_laporan,
                lr.tanggal_selesai,
                l.nama_ruang,
                l.kode AS kode_lokasi,
                l.gedung,
                l.lantai,
                a.nama_aset,
                a.kode_aset
            FROM laporan_kerusakan lr
            INNER JOIN lokasi l ON l.id = lr.lokasi_id
            LEFT JOIN aset a ON a.id = lr.aset_id
            WHERE lr.id = ? AND lr.user_id = ?
            LIMIT 1
        ";

        $stmt = $db->prepare($sql);
        if (!$stmt) {
            die('Gagal menyiapkan query detail laporan.');
        }

        $stmt->bind_param('ii', $laporanId, $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $laporan = $result->fetch_assoc();
        $stmt->close();

        if (!$laporan) {
    echo '<h3>Laporan tidak ditemukan</h3>';
    echo '<p>ID laporan dari URL: ' . $laporanId . '</p>';
    echo '<p>User ID sesi login: ' . $userId . '</p>';

    $cek = $db->query(
        "SELECT id, user_id, judul
         FROM laporan_kerusakan
         ORDER BY id DESC"
    );

    echo '<pre>';
    print_r($cek->fetch_all(MYSQLI_ASSOC));
    echo '</pre>';
    exit;
}

        $notifikasiLaporan = [];
        $sqlNotifikasi = "
            SELECT
                id,
                laporan_id,
                judul,
                pesan,
                status_laporan,
                sudah_dibaca,
                dibuat_pada
            FROM notifikasi
            WHERE user_id = ? AND laporan_id = ?
            ORDER BY dibuat_pada DESC, id DESC
        ";

        $stmtNotifikasi = $db->prepare($sqlNotifikasi);
        if (!$stmtNotifikasi) {
            die('Gagal menyiapkan query notifikasi.');
        }

        $stmtNotifikasi->bind_param('ii', $userId, $laporanId);
        $stmtNotifikasi->execute();
        $resultNotifikasi = $stmtNotifikasi->get_result();
        $notifikasiLaporan = $resultNotifikasi->fetch_all(MYSQLI_ASSOC);
        $stmtNotifikasi->close();

        require __DIR__ . '/../Views/pengguna/detail-laporan.php';
    }

    /*
    |--------------------------------------------------------------------------
    | DAFTAR PENGGUNA - ADMIN
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $this->cekAdmin();

        $theme = (isset($_GET['theme']) && $_GET['theme'] === 'light') ? 'light' : 'dark';
        $pengguna = Pengguna::all();

        require_once __DIR__ . '/../Views/pengguna/index.php';
    }

    /*
    |--------------------------------------------------------------------------
    | TAMBAH PENGGUNA - ADMIN
    |--------------------------------------------------------------------------
    */
    public function tambah()
    {
        $this->cekAdmin();

        $theme = (isset($_GET['theme']) && $_GET['theme'] === 'light') ? 'light' : 'dark';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $data = [
                    'nama'     => trim($_POST['nama'] ?? ''),
                    'username' => trim($_POST['username'] ?? ''),
                    'password' => $_POST['password'] ?? '',
                    'jabatan'  => trim($_POST['jabatan'] ?? ''),
                    'role'     => trim($_POST['role'] ?? '')
                ];

                if (
                    $data['nama'] === '' ||
                    $data['username'] === '' ||
                    $data['password'] === '' ||
                    $data['jabatan'] === '' ||
                    $data['role'] === ''
                ) {
                    throw new Exception('Semua data wajib diisi.');
                }

                if (!in_array($data['role'], ['guru', 'siswa'], true)) {
                    throw new Exception('Role pengguna tidak valid.');
                }

                if (strlen($data['password']) < 6) {
                    throw new Exception('Password minimal 6 karakter.');
                }

                Pengguna::create($data);

                header('Location: ?page=pengguna&theme=' . urlencode($theme) . '&success=tambah');
                exit;

            } catch (Exception $e) {
                $error = $e->getMessage();
                require_once __DIR__ . '/../Views/pengguna/tambah.php';
                return;
            }
        }

        require_once __DIR__ . '/../Views/pengguna/tambah.php';
    }

/*
    |--------------------------------------------------------------------------
    | NOTIFIKASI PENGGUNA
    |--------------------------------------------------------------------------
    */
    public function notifikasi()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['logged_in']) || !in_array($_SESSION['role'] ?? '', ['guru', 'siswa'], true)) {
            header('Location: index.html');
            exit;
        }

        $theme = ($_GET['theme'] ?? 'dark') === 'light' ? 'light' : 'dark';
        $userId = (int) ($_SESSION['user_id'] ?? 0);

        // INISIALISASI VARIABEL UNTUK VIEW
        $notifikasi = [];
        
        // AMBIL DATA NOTIFIKASI DARI DATABASE
        $db = Database::getConnection();
        if ($db && $userId > 0) {
            $sql = "
                SELECT 
                    id, 
                    laporan_id, 
                    judul, 
                    pesan, 
                    status_laporan, 
                    sudah_dibaca, 
                    dibuat_pada 
                FROM notifikasi 
                WHERE user_id = ? 
                ORDER BY dibuat_pada DESC
            ";
            
            $stmt = $db->prepare($sql);
            if ($stmt) {
                $stmt->bind_param('i', $userId);
                $stmt->execute();
                $result = $stmt->get_result();
                $notifikasi = $result->fetch_all(MYSQLI_ASSOC);
                $stmt->close();
            }
        }

        require __DIR__ . '/../Views/pengguna/notifikasi.php';
    }

    /*
    |--------------------------------------------------------------------------
    | BACA NOTIFIKASI
    |--------------------------------------------------------------------------
    */
    public function bacaNotifikasi()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['logged_in']) || !in_array($_SESSION['role'] ?? '', ['guru', 'siswa'], true)) {
            header('Location: index.html');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=notifikasi-pengguna');
            exit;
        }

        require_once __DIR__ . '/../Models/Notifikasi.php';

        $id = (int) ($_POST['id'] ?? 0);
        $userId = (int) ($_SESSION['user_id'] ?? 0);

        Notifikasi::tandaiDibaca($id, $userId);

        $theme = ($_POST['theme'] ?? 'dark') === 'light' ? 'light' : 'dark';

        header('Location: index.php?page=notifikasi-pengguna&theme=' . urlencode($theme));
        exit;
    }

    /*
    |--------------------------------------------------------------------------
    | CEK ADMIN
    |--------------------------------------------------------------------------
    */
    private function cekAdmin()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
            header('Location: index.html');
            exit;
        }

        if (($_SESSION['role'] ?? '') !== 'admin') {
            header('Location: index.php?page=pengguna-dashboard');
            exit;
        }
    }
}