    <?php

    require_once __DIR__ . '/../../config/database.php';

    class Lokasi
    {
        /*
        |--------------------------------------------------------------------------
        | AMBIL SEMUA DATA LOKASI
        |--------------------------------------------------------------------------
        */

        public static function all()
        {
            $db = Database::getConnection();

            if (!$db) {
                return [];
            }

            try {

                $sql = "
                    SELECT
                        l.id,
                        l.kode,
                        l.nama_ruang,
                        l.gedung,
                        l.lantai,
                        l.pic_nama,
                        l.pic_kontak,
                        l.kapasitas,
                        l.kondisi_ruang,
                        l.created_at,

                        COALESCE(
                            SUM(a.kuantitas),
                            0
                        ) AS total_unit

                    FROM lokasi l

                    LEFT JOIN aset a
                        ON a.lokasi_id = l.id

                    GROUP BY
                        l.id,
                        l.kode,
                        l.nama_ruang,
                        l.gedung,
                        l.lantai,
                        l.pic_nama,
                        l.pic_kontak,
                        l.kapasitas,
                        l.kondisi_ruang,
                        l.created_at

                    ORDER BY l.id ASC
                ";

                $result = $db->query($sql);

                if (!$result) {
                    return [];
                }

                $lokasiList = [];

                while ($row = $result->fetch_assoc()) {

                    /*
                    |--------------------------------------------------------------------------
                    | PASTIKAN FIELD YANG DIGUNAKAN VIEW TERSEDIA
                    |--------------------------------------------------------------------------
                    */

                    $row['kode'] = $row['kode'] ?? '-';

                    $row['nama_ruang'] = $row['nama_ruang'] ?? '-';

                    $row['gedung'] = $row['gedung'] ?? '-';

                    $row['lantai'] = $row['lantai'] ?? '-';

                    $row['pic_nama'] = $row['pic_nama'] ?? '-';

                    $row['pic_kontak'] = $row['pic_kontak'] ?? '-';

                    $row['kapasitas'] = isset($row['kapasitas'])
                        ? (int) $row['kapasitas']
                        : 0;

                    $row['kondisi_ruang'] = $row['kondisi_ruang']
                        ?? 'Baik';

                    $row['total_unit'] = isset($row['total_unit'])
                        ? (int) $row['total_unit']
                        : 0;

                    $lokasiList[] = $row;
                }

                return $lokasiList;

            } catch (Exception $e) {

                return [];
            }
        }


        /*
        |--------------------------------------------------------------------------
        | TAMBAH DATA LOKASI
        |--------------------------------------------------------------------------
        */

        public static function create($data)
        {
            $db = Database::getConnection();

            if (!$db) {
                return false;
            }

            try {

                $sql = "
                    INSERT INTO lokasi
                    (
                        kode,
                        nama_ruang,
                        gedung,
                        lantai,
                        pic_nama,
                        pic_kontak,
                        kapasitas,
                        kondisi_ruang
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ";

                $stmt = $db->prepare($sql);

                if (!$stmt) {
                    return false;
                }

                /*
                |--------------------------------------------------------------------------
                | AMBIL DATA DARI FORM
                |--------------------------------------------------------------------------
                */

                $kode = trim($data['kode'] ?? '');
                $nama_ruang = trim($data['nama_ruang'] ?? '');
                $gedung = trim($data['gedung'] ?? '');
                $lantai = trim($data['lantai'] ?? '');
                $pic_nama = trim($data['pic_nama'] ?? '');
                $pic_kontak = trim($data['pic_kontak'] ?? '');

                $kapasitas = isset($data['kapasitas'])
                    ? (int) $data['kapasitas']
                    : 0;

                $kondisi_ruang = trim(
                    $data['kondisi_ruang'] ?? 'Baik'
                );

                /*
                |--------------------------------------------------------------------------
                | BIND PARAMETER
                |--------------------------------------------------------------------------
                |
                | s = string
                | i = integer
                |
                */

                $stmt->bind_param(
                    "ssssssis",
                    $kode,
                    $nama_ruang,
                    $gedung,
                    $lantai,
                    $pic_nama,
                    $pic_kontak,
                    $kapasitas,
                    $kondisi_ruang
                );

                $success = $stmt->execute();

                $stmt->close();

                return $success;

            } catch (Exception $e) {

                return false;
            }
        }
    }