<?php

require_once __DIR__ . '/../../config/database.php';

class LaporanKerusakanController
{
    /*
    |--------------------------------------------------------------------------
    | BUAT LAPORAN
    |--------------------------------------------------------------------------
    | Digunakan oleh Guru dan Siswa
    |--------------------------------------------------------------------------
    */

    public function buat()
    {
        /*
        |--------------------------------------------------------------------------
        | CEK SESSION
        |--------------------------------------------------------------------------
        */

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }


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
        | CEK ROLE
        |--------------------------------------------------------------------------
        */

        if (
            !in_array(
                $_SESSION['role'] ?? '',
                ['guru', 'siswa'],
                true
            )
        ) {
            header(
                'Location: index.php?page=dashboard'
            );
            exit;
        }


        /*
        |--------------------------------------------------------------------------
        | THEME
        |--------------------------------------------------------------------------
        */

        $theme = (
            isset($_GET['theme']) &&
            $_GET['theme'] === 'light'
        )
            ? 'light'
            : 'dark';


        /*
        |--------------------------------------------------------------------------
        | DATA DEFAULT
        |--------------------------------------------------------------------------
        */

        $lokasi = [];
        $aset = [];

        $error = '';
        $success = '';


        /*
        |--------------------------------------------------------------------------
        | KONEKSI DATABASE
        |--------------------------------------------------------------------------
        */

        $db = Database::getConnection();


        /*
        |--------------------------------------------------------------------------
        | AMBIL DATA LOKASI
        |--------------------------------------------------------------------------
        */
        $sqlLokasi = "
            SELECT
                id,
                nama_ruang,
                kode
            FROM lokasi
            ORDER BY nama_ruang ASC
        ";

        $resultLokasi = $db->query($sqlLokasi);

        if ($resultLokasi) {
            $lokasi = $resultLokasi->fetch_all(
                MYSQLI_ASSOC
            );
        }


        /*
        |--------------------------------------------------------------------------
        | AMBIL DATA ASET
        |--------------------------------------------------------------------------
        */

        $sqlAset = "
            SELECT
                id,
                kode_aset,
                nama_aset,
                lokasi_id
            FROM aset
            ORDER BY nama_aset ASC
        ";

        $resultAset = $db->query($sqlAset);

        if ($resultAset) {
            $aset = $resultAset->fetch_all(
                MYSQLI_ASSOC
            );
        }


        /*
        |--------------------------------------------------------------------------
        | PROSES FORM
        |--------------------------------------------------------------------------
        */

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            try {

                /*
                |--------------------------------------------------------------------------
                | AMBIL DATA FORM
                |--------------------------------------------------------------------------
                */

                $judul = trim(
                    $_POST['judul'] ?? ''
                );

                $lokasiId = (int) (
                    $_POST['lokasi_id'] ?? 0
                );

                $asetId = (
                    isset($_POST['aset_id']) &&
                    $_POST['aset_id'] !== ''
                )
                    ? (int) $_POST['aset_id']
                    : null;

                $jenisKerusakan = trim(
                    $_POST['jenis_kerusakan'] ?? ''
                );

                $deskripsi = trim(
                    $_POST['deskripsi'] ?? ''
                );


                /*
                |--------------------------------------------------------------------------
                | VALIDASI
                |--------------------------------------------------------------------------
                */

                if (
                    $judul === '' ||
                    $lokasiId <= 0 ||
                    $jenisKerusakan === '' ||
                    $deskripsi === ''
                ) {
                    throw new Exception(
                        'Semua data wajib diisi kecuali aset dan foto.'
                    );
                }


                /*
                |--------------------------------------------------------------------------
                | VALIDASI LOKASI
                |--------------------------------------------------------------------------
                */

                $stmtLokasi = $db->prepare("
                    SELECT id
                    FROM lokasi
                    WHERE id = ?
                    LIMIT 1
                ");

                if (!$stmtLokasi) {
                    throw new Exception(
                        'Gagal memeriksa lokasi.'
                    );
                }

                $stmtLokasi->bind_param(
                    'i',
                    $lokasiId
                );

                $stmtLokasi->execute();

                $resultCekLokasi =
                    $stmtLokasi->get_result();

                if (
                    !$resultCekLokasi ||
                    !$resultCekLokasi->fetch_assoc()
                ) {
                    $stmtLokasi->close();

                    throw new Exception(
                        'Lokasi yang dipilih tidak valid.'
                    );
                }

                $stmtLokasi->close();


                /*
                |--------------------------------------------------------------------------
                | VALIDASI ASET JIKA DIPILIH
                |--------------------------------------------------------------------------
                */

                if ($asetId !== null) {

                    $stmtAset = $db->prepare("
                        SELECT id
                        FROM aset
                        WHERE id = ?
                        LIMIT 1
                    ");

                    if (!$stmtAset) {
                        throw new Exception(
                            'Gagal memeriksa aset.'
                        );
                    }

                    $stmtAset->bind_param(
                        'i',
                        $asetId
                    );

                    $stmtAset->execute();

                    $resultCekAset =
                        $stmtAset->get_result();

                    if (
                        !$resultCekAset ||
                        !$resultCekAset->fetch_assoc()
                    ) {
                        $stmtAset->close();

                        throw new Exception(
                            'Aset yang dipilih tidak valid.'
                        );
                    }

                    $stmtAset->close();
                }


                /*
                |--------------------------------------------------------------------------
                | FOTO
                |--------------------------------------------------------------------------
                */

                $namaFoto = null;

                if (
                    isset($_FILES['foto']) &&
                    $_FILES['foto']['error'] !== UPLOAD_ERR_NO_FILE
                ) {

                    if (
                        $_FILES['foto']['error'] !==
                        UPLOAD_ERR_OK
                    ) {
                        throw new Exception(
                            'Foto gagal diunggah.'
                        );
                    }


                    /*
                    | Maksimal 2 MB
                    */

                    if (
                        $_FILES['foto']['size'] >
                        2 * 1024 * 1024
                    ) {
                        throw new Exception(
                            'Ukuran foto maksimal 2 MB.'
                        );
                    }


                    /*
                    | Validasi MIME
                    */

                    $finfo = new finfo(
                        FILEINFO_MIME_TYPE
                    );

                    $mimeType = $finfo->file(
                        $_FILES['foto']['tmp_name']
                    );

                    $allowedMime = [
                        'image/jpeg' => 'jpg',
                        'image/png'  => 'png',
                        'image/webp' => 'webp'
                    ];

                    if (
                        !isset(
                            $allowedMime[$mimeType]
                        )
                    ) {
                        throw new Exception(
                            'Format foto harus JPG, PNG, atau WEBP.'
                        );
                    }


                    /*
                    | Buat folder upload
                    */

                    $uploadDir =
                        __DIR__ .
                        '/../../public/uploads/laporan/';

                    if (
                        !is_dir($uploadDir)
                    ) {
                        mkdir(
                            $uploadDir,
                            0755,
                            true
                        );
                    }


                    /*
                    | Nama file unik
                    */

                    $namaFoto =
                        'laporan_' .
                        $_SESSION['user_id'] .
                        '_' .
                        time() .
                        '_' .
                        bin2hex(
                            random_bytes(4)
                        ) .
                        '.' .
                        $allowedMime[$mimeType];


                    $targetFile =
                        $uploadDir .
                        $namaFoto;


                    /*
                    | Pindahkan file
                    */

                    if (
                        !move_uploaded_file(
                            $_FILES['foto']['tmp_name'],
                            $targetFile
                        )
                    ) {
                        throw new Exception(
                            'Foto gagal disimpan.'
                        );
                    }
                }


                /*
                |--------------------------------------------------------------------------
                | USER ID
                |--------------------------------------------------------------------------
                */

                $userId = (int) (
                    $_SESSION['user_id'] ?? 0
                );

                if ($userId <= 0) {
                    throw new Exception(
                        'Data pengguna tidak ditemukan.'
                    );
                }


                /*
                |--------------------------------------------------------------------------
                | SIMPAN LAPORAN
                |--------------------------------------------------------------------------
                */

                $sqlInsert = "
                    INSERT INTO laporan_kerusakan (
                        user_id,
                        lokasi_id,
                        aset_id,
                        judul,
                        jenis_kerusakan,
                        deskripsi,
                        foto,
                        status
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, 'menunggu')
                ";

                $stmt = $db->prepare(
                    $sqlInsert
                );

                if (!$stmt) {
                    throw new Exception(
                        'Gagal menyiapkan penyimpanan laporan.'
                    );
                }


                /*
                | Karena aset_id bisa NULL,
                | gunakan tipe string untuk aset_id
                | agar NULL dapat dikirim dengan benar.
                */

                $stmt->bind_param(
                    'iiissss',
                    $userId,
                    $lokasiId,
                    $asetId,
                    $judul,
                    $jenisKerusakan,
                    $deskripsi,
                    $namaFoto
                );


                if (!$stmt->execute()) {

                    $stmt->close();

                    throw new Exception(
                        'Laporan gagal disimpan ke database.'
                    );
                }

                $stmt->close();


                /*
                |--------------------------------------------------------------------------
                | BERHASIL
                |--------------------------------------------------------------------------
                */

                header(
                    'Location: index.php?page=pengguna-dashboard&theme=' .
                    urlencode($theme) .
                    '&success=laporan'
                );

                exit;

            } catch (Exception $e) {

                /*
                |--------------------------------------------------------------------------
                | ERROR
                |--------------------------------------------------------------------------
                */

                $error = $e->getMessage();
            }
        }


        /*
        |--------------------------------------------------------------------------
        | TAMPILKAN VIEW
        |--------------------------------------------------------------------------
        */

        require_once __DIR__ .
            '/../Views/pengguna/buat-laporan.php';
    }
}