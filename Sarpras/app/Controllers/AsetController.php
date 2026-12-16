<?php

require_once __DIR__ . '/../Models/Aset.php';
require_once __DIR__ . '/../Models/Lokasi.php';

class AsetController
{
    // =========================================================
    // DATA ASET
    // =========================================================
    public function index()
    {
        $search = isset($_GET['search'])
            ? trim($_GET['search'])
            : '';

        $kategori = isset($_GET['kategori'])
            ? trim($_GET['kategori'])
            : '';

        $kondisi = isset($_GET['kondisi'])
            ? trim($_GET['kondisi'])
            : '';

        $lokasi = isset($_GET['lokasi'])
            ? trim($_GET['lokasi'])
            : '';

        $theme = (
            isset($_GET['theme']) &&
            $_GET['theme'] === 'light'
        )
            ? 'light'
            : 'dark';


        $assets = Aset::all(
            $search,
            $kategori,
            $kondisi,
            $lokasi
        );


        $stats = Aset::getStats();


        require_once
            __DIR__ .
            '/../Views/aset/index.php';
    }


    // =========================================================
    // TAMBAH / EDIT ASET
    // =========================================================
    public function tambah()
    {
        $theme = (
            isset($_GET['theme']) &&
            $_GET['theme'] === 'light'
        )
            ? 'light'
            : 'dark';


        $editId = isset($_GET['edit_id'])
            ? (int) $_GET['edit_id']
            : 0;


        $isEdit = $editId > 0;

        $editData = null;


        // -----------------------------------------------------
        // LOKASI
        // -----------------------------------------------------
        $lokasiList =
            Lokasi::all();


        // -----------------------------------------------------
        // DATA EDIT
        // -----------------------------------------------------
        if ($isEdit) {

            $editData =
                Aset::find($editId);


            if (!$editData) {

                header(
                    'Location: ?page=data-aset'
                    . '&theme='
                    . urlencode($theme)
                    . '&error=aset-tidak-ditemukan'
                );

                exit;
            }
        }


        // =====================================================
        // PROSES FORM
        // =====================================================
        if (
            $_SERVER['REQUEST_METHOD']
            === 'POST'
        ) {

            $id =
                isset($_POST['id'])
                ? (int) $_POST['id']
                : 0;


            try {

                $data = [

                    'kode_aset' =>
                        trim(
                            $_POST['kode_aset']
                            ?? ''
                        ),

                    'nomor_seri' =>
                        trim(
                            $_POST['nomor_seri']
                            ?? ''
                        ),

                    'nama_aset' =>
                        trim(
                            $_POST['nama_aset']
                            ?? ''
                        ),

                    'spesifikasi' =>
                        trim(
                            $_POST['spesifikasi']
                            ?? ''
                        ),

                    'kategori_id' =>
                        (int)(
                            $_POST['kategori_id']
                            ?? 0
                        ),

                    'lokasi_id' =>
                        (int)(
                            $_POST['lokasi_id']
                            ?? 0
                        ),

                    'kondisi' =>
                        trim(
                            $_POST['kondisi']
                            ?? 'baik'
                        ),

                    'status_alokasi' =>
                        trim(
                            $_POST['status_alokasi']
                            ?? 'terpasang'
                        ),

                    'kuantitas' =>
                        max(
                            1,
                            (int)(
                                $_POST['kuantitas']
                                ?? 1
                            )
                        ),

                    'harga_perolehan' =>
                        (float)(
                            $_POST['harga_perolehan']
                            ?? 0
                        ),

                    'tanggal_pengadaan' =>
                        !empty(
                            $_POST['tanggal_pengadaan']
                        )
                            ? $_POST['tanggal_pengadaan']
                            : null,

                    // =========================================
                    // TANGGAL INSPEKSI
                    // =========================================
                    'tanggal_inspeksi' =>
                        !empty(
                            $_POST['tanggal_inspeksi']
                        )
                            ? $_POST['tanggal_inspeksi']
                            : null
                ];


                // -------------------------------------------------
                // VALIDASI
                // -------------------------------------------------
                if (
                    $data['kode_aset'] === '' ||
                    $data['nama_aset'] === '' ||
                    $data['kategori_id'] <= 0 ||
                    $data['lokasi_id'] <= 0
                ) {

                    throw new Exception(
                        'Data wajib belum lengkap.'
                    );
                }


                // -------------------------------------------------
                // EDIT
                // -------------------------------------------------
                if ($id > 0) {

                    $existingAsset =
                        Aset::find($id);


                    if (!$existingAsset) {

                        throw new Exception(
                            'Data aset tidak ditemukan.'
                        );
                    }


                    Aset::update(
                        $id,
                        $data
                    );


                    header(
                        'Location: ?page=data-aset'
                        . '&theme='
                        . urlencode($theme)
                        . '&success=edit'
                    );

                    exit;
                }


                // -------------------------------------------------
                // TAMBAH
                // -------------------------------------------------
                Aset::create($data);


                header(
                    'Location: ?page=data-aset'
                    . '&theme='
                    . urlencode($theme)
                    . '&success=tambah'
                );

                exit;


            } catch (Exception $e) {

                $error =
                    $e->getMessage();


                if ($id > 0) {

                    $editData =
                        Aset::find($id);

                    $isEdit = true;
                }


                require_once
                    __DIR__ .
                    '/../Views/aset/tambah.php';

                return;
            }
        }


        require_once
            __DIR__ .
            '/../Views/aset/tambah.php';
    }


    // =========================================================
    // HAPUS ASET
    // =========================================================
    public function hapus()
    {
        $theme = (
            isset($_GET['theme']) &&
            $_GET['theme'] === 'light'
        )
            ? 'light'
            : 'dark';


        $id =
            isset($_GET['id'])
            ? (int) $_GET['id']
            : 0;


        if ($id <= 0) {

            header(
                'Location: ?page=data-aset'
                . '&theme='
                . urlencode($theme)
                . '&error=id-tidak-valid'
            );

            exit;
        }


        try {

            $aset =
                Aset::find($id);


            if (!$aset) {

                throw new Exception(
                    'Data aset tidak ditemukan.'
                );
            }


            Aset::delete($id);


            header(
                'Location: ?page=data-aset'
                . '&theme='
                . urlencode($theme)
                . '&success=hapus'
            );

            exit;


        } catch (Exception $e) {

            header(
                'Location: ?page=data-aset'
                . '&theme='
                . urlencode($theme)
                . '&error=' .
                urlencode(
                    $e->getMessage()
                )
            );

            exit;
        }
    }
}