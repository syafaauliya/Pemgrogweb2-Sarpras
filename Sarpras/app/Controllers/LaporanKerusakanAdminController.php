
<?php

require_once __DIR__ . '/../../config/database.php';

class LaporanKerusakanAdminController
{
    /**
     * Halaman daftar laporan kerusakan
     */
    public function index()
    {
        $this->cekAdmin();

        $theme = (
            isset($_GET['theme']) &&
            $_GET['theme'] === 'light'
        ) ? 'light' : 'dark';

        $db = Database::getConnection();

        $sql = "
            SELECT
                lk.id,
                lk.judul,
                lk.jenis_kerusakan,
                lk.deskripsi,
                lk.foto,
                lk.status,
                lk.catatan_admin,
                lk.tanggal_laporan,
                lk.tanggal_selesai,
                u.nama AS nama_pelapor,
                u.username,
                u.jabatan,
                u.role,
                l.nama_ruang,
                l.kode AS kode_lokasi,
                a.nama_aset,
                a.kode_aset
            FROM laporan_kerusakan lk
            INNER JOIN users u ON lk.user_id = u.id
            INNER JOIN lokasi l ON lk.lokasi_id = l.id
            LEFT JOIN aset a ON lk.aset_id = a.id
            ORDER BY lk.tanggal_laporan DESC
        ";

        $result = $db->query($sql);
        $laporan = [];

        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $laporan[] = $row;
            }
        }

        require __DIR__ . '/../Views/laporan/kerusakan.php';
    }

    /**
     * Detail laporan kerusakan
     */
    public function detail()
    {
        $this->cekAdmin();

        $theme = (
            isset($_GET['theme']) &&
            $_GET['theme'] === 'light'
        ) ? 'light' : 'dark';

        $id = (int) ($_GET['id'] ?? 0);

        if ($id <= 0) {
            header(
                'Location: index.php?page=laporan-kerusakan&theme=' .
                urlencode($theme)
            );
            exit;
        }

        $db = Database::getConnection();

        $sql = "
            SELECT
                lk.id,
                lk.judul,
                lk.jenis_kerusakan,
                lk.deskripsi,
                lk.foto,
                lk.status,
                lk.catatan_admin,
                lk.tanggal_laporan,
                lk.tanggal_selesai,
                u.nama AS nama_pelapor,
                u.username,
                u.jabatan,
                u.role,
                l.nama_ruang,
                l.kode AS kode_lokasi,
                l.gedung,
                l.lantai,
                a.nama_aset,
                a.kode_aset,
                a.nomor_seri
            FROM laporan_kerusakan lk
            INNER JOIN users u ON lk.user_id = u.id
            INNER JOIN lokasi l ON lk.lokasi_id = l.id
            LEFT JOIN aset a ON lk.aset_id = a.id
            WHERE lk.id = ?
            LIMIT 1
        ";

        $stmt = $db->prepare($sql);

        if (!$stmt) {
            die(
                'Gagal menyiapkan query: ' .
                htmlspecialchars($db->error)
            );
        }

        $stmt->bind_param('i', $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $laporan = $result->fetch_assoc();

        $stmt->close();

        if (!$laporan) {
            header(
                'Location: index.php?page=laporan-kerusakan&theme=' .
                urlencode($theme) .
                '&error=notfound'
            );
            exit;
        }

        require __DIR__ . '/../Views/laporan/detail-kerusakan.php';
    }

    /**
     * Update status laporan dan buat notifikasi
     */
    public function updateStatus()
    {
        $this->cekAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?page=laporan-kerusakan');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);
        $status = trim($_POST['status'] ?? '');
        $catatan = trim($_POST['catatan_admin'] ?? '');

        $theme = (
            isset($_POST['theme']) &&
            $_POST['theme'] === 'light'
        ) ? 'light' : 'dark';

        $statusValid = [
            'menunggu',
            'diverifikasi',
            'diproses',
            'selesai',
            'ditolak'
        ];

        if (
            $id <= 0 ||
            !in_array($status, $statusValid, true)
        ) {
            header(
                'Location: index.php?page=laporan-kerusakan&theme=' .
                urlencode($theme) .
                '&error=status'
            );
            exit;
        }

        $db = Database::getConnection();

        /*
         * 1. Ambil status lama dan pemilik laporan.
         */
        $stmtCek = $db->prepare("
            SELECT user_id, status
            FROM laporan_kerusakan
            WHERE id = ?
            LIMIT 1
        ");

        if (!$stmtCek) {
            die(
                'Gagal memeriksa laporan: ' .
                htmlspecialchars($db->error)
            );
        }

        $stmtCek->bind_param('i', $id);
        $stmtCek->execute();

        $dataLama = $stmtCek->get_result()->fetch_assoc();
        $stmtCek->close();

        if (!$dataLama) {
            header(
                'Location: index.php?page=laporan-kerusakan&theme=' .
                urlencode($theme) .
                '&error=notfound'
            );
            exit;
        }

        $userPelapor = (int) $dataLama['user_id'];
        $statusLama = $dataLama['status'];

        /*
         * 2. Update status dan catatan admin.
         */
        if ($status === 'selesai') {
            $sql = "
                UPDATE laporan_kerusakan
                SET
                    status = ?,
                    catatan_admin = ?,
                    tanggal_selesai = NOW()
                WHERE id = ?
            ";
        } else {
            $sql = "
                UPDATE laporan_kerusakan
                SET
                    status = ?,
                    catatan_admin = ?,
                    tanggal_selesai = NULL
                WHERE id = ?
            ";
        }

        $stmt = $db->prepare($sql);

        if (!$stmt) {
            die(
                'Gagal menyiapkan update: ' .
                htmlspecialchars($db->error)
            );
        }

        $stmt->bind_param('ssi', $status, $catatan, $id);

        if (!$stmt->execute()) {
            $stmt->close();

            die('Gagal memperbarui status laporan.');
        }

        $stmt->close();

        /*
         * 3. Buat notifikasi jika status benar-benar berubah.
         */
        if ($statusLama !== $status) {
            $namaStatus = [
                'menunggu'     => 'Menunggu',
                'diverifikasi' => 'Diverifikasi',
                'diproses'     => 'Sedang Diproses',
                'selesai'      => 'Selesai',
                'ditolak'      => 'Ditolak'
            ];

            $labelStatus = $namaStatus[$status] ?? $status;

            $judulNotifikasi = 'Pembaruan Status Laporan';

            $pesanNotifikasi =
                'Status laporan Anda telah diperbarui menjadi ' .
                $labelStatus . '.';

            $stmtNotif = $db->prepare("
                INSERT INTO notifikasi
                    (
                        user_id,
                        laporan_id,
                        judul,
                        pesan,
                        status_laporan
                    )
                VALUES (?, ?, ?, ?, ?)
            ");

            if (!$stmtNotif) {
                error_log(
                    'Gagal menyiapkan notifikasi: ' . $db->error
                );
            } else {
                $stmtNotif->bind_param(
                    'iisss',
                    $userPelapor,
                    $id,
                    $judulNotifikasi,
                    $pesanNotifikasi,
                    $status
                );

                if (!$stmtNotif->execute()) {
                    error_log(
                        'Gagal menyimpan notifikasi: ' .
                        $stmtNotif->error
                    );
                }

                $stmtNotif->close();
            }
        }

        /*
         * 4. Kembali ke halaman laporan admin.
         */
        header(
            'Location: index.php?page=laporan-kerusakan&theme=' .
            urlencode($theme) .
            '&success=update'
        );
        exit;
    }

    /**
     * Cek hak akses admin
     */
    private function cekAdmin()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (
            !isset($_SESSION['logged_in']) ||
            $_SESSION['logged_in'] !== true
        ) {
            header('Location: index.html');
            exit;
        }

        if (($_SESSION['role'] ?? '') !== 'admin') {
            header('Location: index.php?page=pengguna-dashboard');
            exit;
        }
    }
}
