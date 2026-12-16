<?php
/**
 * Root Router & Front Controller
 * SIM Sarpras AssetFlow
 */

session_start();


/*
|--------------------------------------------------------------------------
| CEK LOGIN
|--------------------------------------------------------------------------
*/

if (
    !isset($_SESSION['logged_in']) ||
    $_SESSION['logged_in'] !== true
) {
    header('Location: index.html');
    exit;
}


/*
|--------------------------------------------------------------------------
| AMBIL HALAMAN
|--------------------------------------------------------------------------
*/

$page = isset($_GET['page'])
    ? trim($_GET['page'])
    : 'dashboard';


/*
|--------------------------------------------------------------------------
| ROUTER
|--------------------------------------------------------------------------
*/

switch ($page) {


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD ADMIN
    |--------------------------------------------------------------------------
    */

    case 'dashboard':

        require_once __DIR__ .
            '/app/Controllers/DashboardController.php';

        (new DashboardController())->index();

        break;


    /*
    |--------------------------------------------------------------------------
    | DATA ASET
    |--------------------------------------------------------------------------
    */

    case 'data-aset':

        require_once __DIR__ .
            '/app/Controllers/AsetController.php';

        (new AsetController())->index();

        break;


    /*
    |--------------------------------------------------------------------------
    | TAMBAH ASET
    |--------------------------------------------------------------------------
    */

    case 'tambah-aset':

        require_once __DIR__ .
            '/app/Controllers/AsetController.php';

        (new AsetController())->tambah();

        break;


    /*
    |--------------------------------------------------------------------------
    | HAPUS ASET
    |--------------------------------------------------------------------------
    */

    case 'hapus-aset':

        require_once __DIR__ .
            '/app/Controllers/AsetController.php';

        (new AsetController())->hapus();

        break;


    /*
    |--------------------------------------------------------------------------
    | DETAIL ASET
    |--------------------------------------------------------------------------
    */

    case 'detail-aset':

        require_once __DIR__ .
            '/app/Controllers/AsetController.php';

        if (
            method_exists(
                'AsetController',
                'detail'
            )
        ) {

            (new AsetController())->detail();

        } else {

            header(
                'Location: ?page=data-aset'
            );

            exit;
        }

        break;


    /*
    |--------------------------------------------------------------------------
    | CETAK ASET
    |--------------------------------------------------------------------------
    */

    case 'cetak-aset':

        require_once __DIR__ .
            '/app/Controllers/AsetController.php';

        if (
            method_exists(
                'AsetController',
                'cetak'
            )
        ) {

            (new AsetController())->cetak();

        } else {

            header(
                'Location: ?page=data-aset'
            );

            exit;
        }

        break;


    /*
    |--------------------------------------------------------------------------
    | KATEGORI
    |--------------------------------------------------------------------------
    */

    case 'kategori':

        require_once __DIR__ .
            '/app/Controllers/KategoriController.php';

        (new KategoriController())->index();

        break;


    /*
    |--------------------------------------------------------------------------
    | LOKASI
    |--------------------------------------------------------------------------
    */

    case 'lokasi':

        require_once __DIR__ .
            '/app/Controllers/LokasiController.php';

        (new LokasiController())->index();

        break;


    /*
    |--------------------------------------------------------------------------
    | TAMBAH LOKASI
    |--------------------------------------------------------------------------
    */

    case 'lokasi-tambah':

        require_once __DIR__ .
            '/app/Controllers/LokasiController.php';

        (new LokasiController())->tambah();

        break;


    /*
    |--------------------------------------------------------------------------
    | LAPORAN ASET ADMIN
    |--------------------------------------------------------------------------
    */

    case 'laporan':

    case 'laporan-aset':

        require_once __DIR__ .
            '/app/Controllers/LaporanController.php';

        (new LaporanController())->index();

        break;

    case 'laporan-kerusakan':
    require_once __DIR__ . '/app/Controllers/LaporanKerusakanAdminController.php';
    (new LaporanKerusakanAdminController())->index();
    break;

    case 'update-laporan-kerusakan':
    require_once __DIR__ . '/app/Controllers/LaporanKerusakanAdminController.php';
    (new LaporanKerusakanAdminController())->updateStatus();
    break;

    case 'detail-laporan-kerusakan':
    require_once __DIR__ . '/app/Controllers/LaporanKerusakanAdminController.php';
    (new LaporanKerusakanAdminController())->detail();
    break;

    /*
    |--------------------------------------------------------------------------
    | PENGATURAN
    |--------------------------------------------------------------------------
    */

    case 'pengaturan':

        require_once __DIR__ .
            '/app/Controllers/PengaturanController.php';

        (new PengaturanController())->index();

        break;


    /*
    |--------------------------------------------------------------------------
    | DASHBOARD PENGGUNA
    | Guru & Siswa
    |--------------------------------------------------------------------------
    */

    case 'pengguna-dashboard':

        require_once __DIR__ .
            '/app/Controllers/PenggunaController.php';

        (new PenggunaController())->dashboard();

        break;


    /*
    |--------------------------------------------------------------------------
    | MANAJEMEN PENGGUNA
    | Admin
    |--------------------------------------------------------------------------
    */

    case 'pengguna':

        require_once __DIR__ .
            '/app/Controllers/PenggunaController.php';

        (new PenggunaController())->index();

        break;


    /*
    |--------------------------------------------------------------------------
    | TAMBAH PENGGUNA
    | Admin
    |--------------------------------------------------------------------------
    */

    case 'tambah-pengguna':

        require_once __DIR__ .
            '/app/Controllers/PenggunaController.php';

        (new PenggunaController())->tambah();

        break;


    /*
    |--------------------------------------------------------------------------
    | BUAT LAPORAN KERUSAKAN
    | Guru & Siswa
    |--------------------------------------------------------------------------
    */

    case 'buat-laporan':

        require_once __DIR__ .
            '/app/Controllers/LaporanKerusakanController.php';

        (new LaporanKerusakanController())->buat();

        break;


    case 'detail-laporan-pengguna':
        require_once __DIR__ . '/app/Controllers/PenggunaController.php';
        (new PenggunaController())->detailLaporan();
        break;

       
    
    case 'notifikasi-pengguna':
        require_once __DIR__ . '/app/Controllers/PenggunaController.php';
        (new PenggunaController())->notifikasi();
        break;



    case 'baca-notifikasi':
        require_once __DIR__ . '/app/Controllers/PenggunaController.php';
        (new PenggunaController())->bacaNotifikasi();
        break;
    /*
    |--------------------------------------------------------------------------
    | DEFAULT
    |--------------------------------------------------------------------------
    */

    default:

        require_once __DIR__ .
            '/app/Controllers/DashboardController.php';

        (new DashboardController())->index();

        break;
}