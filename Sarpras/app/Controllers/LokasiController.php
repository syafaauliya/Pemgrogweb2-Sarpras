<?php

require_once __DIR__ . '/../Models/Lokasi.php';

class LokasiController
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN DAFTAR LOKASI
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $theme = (
            isset($_GET['theme']) &&
            $_GET['theme'] === 'light'
        )
            ? 'light'
            : 'dark';

        $lokasiList = Lokasi::all();

        require_once __DIR__ . '/../Views/lokasi/index.php';
    }


    /*
    |--------------------------------------------------------------------------
    | HALAMAN TAMBAH LOKASI
    |--------------------------------------------------------------------------
    */

    public function tambah()
    {
        $theme = (
            isset($_GET['theme']) &&
            $_GET['theme'] === 'light'
        )
            ? 'light'
            : 'dark';

        $error = '';


        /*
        |--------------------------------------------------------------------------
        | JIKA FORM DI-SUBMIT
        |--------------------------------------------------------------------------
        */

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $data = [

                'kode' =>
                    trim($_POST['kode'] ?? ''),

                'nama_ruang' =>
                    trim($_POST['nama_ruang'] ?? ''),

                'gedung' =>
                    trim($_POST['gedung'] ?? ''),

                'lantai' =>
                    trim($_POST['lantai'] ?? ''),

                'pic_nama' =>
                    trim($_POST['pic_nama'] ?? ''),

                'pic_kontak' =>
                    trim($_POST['pic_kontak'] ?? ''),

                /*
                 * Kapasitas harus berupa angka
                 */
                'kapasitas' =>
                    isset($_POST['kapasitas'])
                        ? (int) $_POST['kapasitas']
                        : 0,

                /*
                 * Kondisi ruangan
                 */
                'kondisi_ruang' =>
                    trim($_POST['kondisi_ruang'] ?? 'Baik')
            ];


            /*
            |--------------------------------------------------------------------------
            | VALIDASI
            |--------------------------------------------------------------------------
            */

            if (
                $data['kode'] === '' ||
                $data['nama_ruang'] === '' ||
                $data['gedung'] === '' ||
                $data['lantai'] === '' ||
                $data['pic_nama'] === '' ||
                $data['pic_kontak'] === ''
            ) {

                $error =
                    'Data ruangan wajib diisi dengan lengkap.';

            } elseif ($data['kapasitas'] < 0) {

                $error =
                    'Kapasitas ruangan tidak boleh kurang dari 0.';

            } elseif ($data['kondisi_ruang'] === '') {

                $error =
                    'Kondisi ruangan wajib dipilih.';

            } else {


                /*
                |--------------------------------------------------------------------------
                | SIMPAN KE DATABASE
                |--------------------------------------------------------------------------
                */

                $berhasil = Lokasi::create($data);


                if ($berhasil) {

                    /*
                     * Jika berhasil kembali
                     * ke halaman lokasi
                     */

                    header(
                        'Location: index.php?page=lokasi&theme='
                        . urlencode($theme)
                    );

                    exit;

                } else {

                    $error =
                        'Data ruangan gagal disimpan. Silakan coba lagi.';
                }
            }
        }


        /*
        |--------------------------------------------------------------------------
        | TAMPILKAN FORM
        |--------------------------------------------------------------------------
        */

        require_once __DIR__ . '/../Views/lokasi/tambah.php';
    }
}