<?php

require_once __DIR__ . '/../../config/database.php';

class Aset
{
    // =========================================================
    // AMBIL SEMUA DATA ASET
    // =========================================================
    public static function all(
        $search = '',
        $kategori = '',
        $kondisi = '',
        $lokasi = ''
    ) {
        $db = Database::getConnection();

        if (!$db) {
            return [];
        }

        try {

            $sql = "
                SELECT
                    a.*,
                    k.nama AS kategori,
                    k.kode AS kategori_kode,
                    k.icon,
                    l.nama_ruang AS ruang,
                    CONCAT(l.gedung, ' ', l.lantai) AS gedung_lantai,
                    l.pic_nama
                FROM aset a
                LEFT JOIN kategori k
                    ON a.kategori_id = k.id
                LEFT JOIN lokasi l
                    ON a.lokasi_id = l.id
                WHERE 1=1
            ";

            $params = [];
            $types = "";

            // -------------------------------------------------
            // SEARCH
            // -------------------------------------------------
            if ($search !== '') {

                $sql .= "
                    AND (
                        a.kode_aset LIKE ?
                        OR a.nama_aset LIKE ?
                        OR a.nomor_seri LIKE ?
                        OR l.pic_nama LIKE ?
                    )
                ";

                $searchValue = "%{$search}%";

                $params[] = $searchValue;
                $params[] = $searchValue;
                $params[] = $searchValue;
                $params[] = $searchValue;

                $types .= "ssss";
            }


            // -------------------------------------------------
            // FILTER KATEGORI
            // -------------------------------------------------
            if ($kategori !== '') {

                $sql .= " AND k.kode = ?";

                $params[] = $kategori;

                $types .= "s";
            }


            // -------------------------------------------------
            // FILTER KONDISI
            // -------------------------------------------------
            if ($kondisi !== '') {

                $sql .= " AND a.kondisi = ?";

                $params[] = $kondisi;

                $types .= "s";
            }


            // -------------------------------------------------
            // FILTER LOKASI
            // -------------------------------------------------
            if ($lokasi !== '') {

                $sql .= " AND l.kode = ?";

                $params[] = $lokasi;

                $types .= "s";
            }


            $sql .= " ORDER BY a.id DESC";


            $stmt = $db->prepare($sql);

            if (!$stmt) {

                throw new Exception(
                    "Prepare query gagal: " .
                    $db->error
                );
            }


            if (!empty($params)) {

                $bindParams = [$types];

                foreach ($params as $key => $value) {

                    $bindParams[] = &$params[$key];
                }

                call_user_func_array(
                    [$stmt, 'bind_param'],
                    $bindParams
                );
            }


            $stmt->execute();

            $result = $stmt->get_result();

            return $result->fetch_all(
                MYSQLI_ASSOC
            );

        } catch (Exception $e) {

            die(
                "Error query aset: " .
                htmlspecialchars(
                    $e->getMessage()
                )
            );
        }
    }


    // =========================================================
    // AMBIL SATU DATA ASET
    // =========================================================
    public static function find($id)
    {
        $db = Database::getConnection();

        if (!$db) {
            return null;
        }

        $id = (int) $id;

        if ($id <= 0) {
            return null;
        }

        try {

            $sql = "
                SELECT
                    a.*,
                    k.nama AS kategori,
                    k.kode AS kategori_kode,
                    l.nama_ruang AS ruang,
                    l.kode AS lokasi_kode,
                    l.gedung,
                    l.lantai,
                    l.pic_nama
                FROM aset a
                LEFT JOIN kategori k
                    ON a.kategori_id = k.id
                LEFT JOIN lokasi l
                    ON a.lokasi_id = l.id
                WHERE a.id = ?
                LIMIT 1
            ";

            $stmt = $db->prepare($sql);

            if (!$stmt) {

                throw new Exception(
                    "Prepare find aset gagal: " .
                    $db->error
                );
            }

            $stmt->bind_param(
                "i",
                $id
            );

            $stmt->execute();

            $result = $stmt->get_result();

            return $result->fetch_assoc()
                ?: null;

        } catch (Exception $e) {

            throw new Exception(
                "Gagal mengambil data aset: " .
                $e->getMessage()
            );
        }
    }


    // =========================================================
    // TAMBAH ASET
    // =========================================================
    public static function create($data)
    {
        $db = Database::getConnection();

        if (!$db) {

            throw new Exception(
                "Koneksi database gagal."
            );
        }


        $sql = "
            INSERT INTO aset (
                kode_aset,
                nomor_seri,
                nama_aset,
                spesifikasi,
                kategori_id,
                lokasi_id,
                kondisi,
                status_alokasi,
                kuantitas,
                harga_perolehan,
                tanggal_pengadaan,
                tanggal_inspeksi
            )
            VALUES (
                ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?
            )
        ";


        $stmt = $db->prepare($sql);

        if (!$stmt) {

            throw new Exception(
                "Prepare insert aset gagal: " .
                $db->error
            );
        }


        /*
         * s = string
         * i = integer
         * d = decimal
         *
         * 12 parameter:
         *
         * 1  kode_aset
         * 2  nomor_seri
         * 3  nama_aset
         * 4  spesifikasi
         * 5  kategori_id
         * 6  lokasi_id
         * 7  kondisi
         * 8  status_alokasi
         * 9  kuantitas
         * 10 harga_perolehan
         * 11 tanggal_pengadaan
         * 12 tanggal_inspeksi
         */

        $stmt->bind_param(
            "ssssiissidss",
            $data['kode_aset'],
            $data['nomor_seri'],
            $data['nama_aset'],
            $data['spesifikasi'],
            $data['kategori_id'],
            $data['lokasi_id'],
            $data['kondisi'],
            $data['status_alokasi'],
            $data['kuantitas'],
            $data['harga_perolehan'],
            $data['tanggal_pengadaan'],
            $data['tanggal_inspeksi']
        );


        if (!$stmt->execute()) {

            throw new Exception(
                "Gagal menyimpan aset: " .
                $stmt->error
            );
        }


        return $db->insert_id;
    }


    // =========================================================
    // UPDATE ASET
    // =========================================================
    public static function update($id, $data)
    {
        $db = Database::getConnection();

        if (!$db) {

            throw new Exception(
                "Koneksi database gagal."
            );
        }


        $id = (int) $id;

        if ($id <= 0) {

            throw new Exception(
                "ID aset tidak valid."
            );
        }


        $sql = "
            UPDATE aset
            SET
                kode_aset = ?,
                nomor_seri = ?,
                nama_aset = ?,
                spesifikasi = ?,
                kategori_id = ?,
                lokasi_id = ?,
                kondisi = ?,
                status_alokasi = ?,
                kuantitas = ?,
                harga_perolehan = ?,
                tanggal_pengadaan = ?,
                tanggal_inspeksi = ?
            WHERE id = ?
        ";


        $stmt = $db->prepare($sql);

        if (!$stmt) {

            throw new Exception(
                "Prepare update aset gagal: " .
                $db->error
            );
        }


        $stmt->bind_param(
            "ssssiissidssi",
            $data['kode_aset'],
            $data['nomor_seri'],
            $data['nama_aset'],
            $data['spesifikasi'],
            $data['kategori_id'],
            $data['lokasi_id'],
            $data['kondisi'],
            $data['status_alokasi'],
            $data['kuantitas'],
            $data['harga_perolehan'],
            $data['tanggal_pengadaan'],
            $data['tanggal_inspeksi'],
            $id
        );


        if (!$stmt->execute()) {

            throw new Exception(
                "Gagal memperbarui aset: " .
                $stmt->error
            );
        }


        return true;
    }


    // =========================================================
    // HAPUS ASET
    // =========================================================
    public static function delete($id)
    {
        $db = Database::getConnection();

        if (!$db) {

            throw new Exception(
                'Koneksi database gagal.'
            );
        }

        $id = (int) $id;

        if ($id <= 0) {

            throw new Exception(
                'ID aset tidak valid.'
            );
        }


        $stmt = $db->prepare(
            "DELETE FROM aset WHERE id = ?"
        );


        if (!$stmt) {

            throw new Exception(
                'Prepare delete gagal: ' .
                $db->error
            );
        }


        $stmt->bind_param(
            "i",
            $id
        );


        if (!$stmt->execute()) {

            throw new Exception(
                'Gagal menghapus aset: ' .
                $stmt->error
            );
        }


        if ($stmt->affected_rows === 0) {

            throw new Exception(
                'Data aset tidak ditemukan atau sudah dihapus.'
            );
        }


        $stmt->close();

        return true;
    }


    // =========================================================
    // STATISTIK ASET
    // =========================================================
    public static function getStats()
    {
        $db = Database::getConnection();

        $default = [
            'total_unit' => 0,
            'kondisi_baik' => 0,
            'kondisi_pemeliharaan' => 0,
            'kondisi_rusak' => 0,
            'persen_baik' => 0,
            'persen_pemeliharaan' => 0,
            'persen_rusak' => 0,
            'estimasi_nilai' => 0,
            'tiket_servis' => 0
        ];


        if (!$db) {
            return $default;
        }


        try {

            $result = $db->query("
                SELECT
                    COALESCE(
                        SUM(kuantitas),
                        0
                    ) AS total
                FROM aset
            ");

            $total = (int)
                $result->fetch_assoc()['total'];


            $result = $db->query("
                SELECT
                    COALESCE(
                        SUM(kuantitas),
                        0
                    ) AS total
                FROM aset
                WHERE LOWER(kondisi) = 'baik'
            ");

            $baik = (int)
                $result->fetch_assoc()['total'];


            $result = $db->query("
                SELECT
                    COALESCE(
                        SUM(kuantitas),
                        0
                    ) AS total
                FROM aset
                WHERE LOWER(kondisi) IN (
                    'servis',
                    'inspeksi',
                    'pemeliharaan'
                )
            ");

            $pemeliharaan = (int)
                $result->fetch_assoc()['total'];


            $result = $db->query("
                SELECT
                    COALESCE(
                        SUM(kuantitas),
                        0
                    ) AS total
                FROM aset
                WHERE LOWER(kondisi) IN (
                    'rusak',
                    'afkir',
                    'rusak_ringan',
                    'rusak_berat'
                )
            ");

            $rusak = (int)
                $result->fetch_assoc()['total'];


            $result = $db->query("
                SELECT
                    COALESCE(
                        SUM(
                            harga_perolehan *
                            kuantitas
                        ),
                        0
                    ) AS total
                FROM aset
            ");

            $nilai = (float)
                $result->fetch_assoc()['total'];


            $persenBaik = $total > 0
                ? round(
                    ($baik / $total) * 100,
                    1
                )
                : 0;


            $persenPemeliharaan = $total > 0
                ? round(
                    ($pemeliharaan / $total) * 100,
                    1
                )
                : 0;


            $persenRusak = $total > 0
                ? round(
                    ($rusak / $total) * 100,
                    1
                )
                : 0;


            return [
                'total_unit' =>
                    $total,

                'kondisi_baik' =>
                    $baik,

                'kondisi_pemeliharaan' =>
                    $pemeliharaan,

                'kondisi_rusak' =>
                    $rusak,

                'persen_baik' =>
                    $persenBaik,

                'persen_pemeliharaan' =>
                    $persenPemeliharaan,

                'persen_rusak' =>
                    $persenRusak,

                'estimasi_nilai' =>
                    $nilai,

                'tiket_servis' =>
                    $pemeliharaan
            ];

        } catch (Exception $e) {

            return $default;
        }
    }


    // =========================================================
    // DISTRIBUSI KATEGORI
    // =========================================================
    public static function getCategoryStats()
    {
        $db = Database::getConnection();

        if (!$db) {
            return [];
        }


        try {

            $sql = "
                SELECT
                    k.id,
                    k.nama,
                    k.kode,
                    k.icon,

                    COALESCE(
                        SUM(a.kuantitas),
                        0
                    ) AS total_unit,

                    COALESCE(
                        SUM(
                            a.harga_perolehan *
                            a.kuantitas
                        ),
                        0
                    ) AS total_nilai

                FROM kategori k

                LEFT JOIN aset a
                    ON a.kategori_id = k.id

                GROUP BY
                    k.id,
                    k.nama,
                    k.kode,
                    k.icon

                ORDER BY
                    total_unit DESC
            ";


            $result = $db->query($sql);

            if (!$result) {
                throw new Exception(
                    $db->error
                );
            }


            $data =
                $result->fetch_all(
                    MYSQLI_ASSOC
                );


            $totalUnit = 0;


            foreach ($data as $row) {

                $totalUnit +=
                    (int) $row['total_unit'];
            }


            foreach ($data as &$row) {

                $unit =
                    (int) $row['total_unit'];

                $row['persentase'] =
                    $totalUnit > 0
                    ? round(
                        ($unit / $totalUnit) * 100,
                        1
                    )
                    : 0;
            }


            unset($row);

            return $data;

        } catch (Exception $e) {

            return [];
        }
    }


    // =========================================================
    // ASET TERBARU
    // =========================================================
    public static function getRecentAssets(
        $limit = 5
    ) {
        $db = Database::getConnection();

        if (!$db) {
            return [];
        }


        $limit = (int) $limit;


        if ($limit < 1) {
            $limit = 5;
        }


        if ($limit > 20) {
            $limit = 20;
        }


        try {

            $sql = "
                SELECT
                    a.id,
                    a.kode_aset,
                    a.nama_aset,
                    a.kondisi,
                    a.status_alokasi,
                    a.kuantitas,
                    a.harga_perolehan,
                    a.tanggal_pengadaan,
                    a.tanggal_inspeksi,

                    k.nama AS kategori,
                    k.icon,

                    l.nama_ruang AS ruang,
                    l.gedung,
                    l.lantai,
                    l.pic_nama

                FROM aset a

                LEFT JOIN kategori k
                    ON a.kategori_id = k.id

                LEFT JOIN lokasi l
                    ON a.lokasi_id = l.id

                ORDER BY a.id DESC

                LIMIT {$limit}
            ";


            $result =
                $db->query($sql);


            if (!$result) {

                throw new Exception(
                    $db->error
                );
            }


            return $result->fetch_all(
                MYSQLI_ASSOC
            );

        } catch (Exception $e) {

            return [];
        }
    }


    // =========================================================
    // NOTIFIKASI
    // =========================================================
    public static function getNotifications(
        $limit = 5
    ) {
        $db = Database::getConnection();

        if (!$db) {
            return [];
        }


        $limit = (int) $limit;


        if ($limit < 1) {
            $limit = 5;
        }


        if ($limit > 20) {
            $limit = 20;
        }


        try {

            $sql = "
                SELECT
                    a.id,
                    a.kode_aset,
                    a.nama_aset,
                    a.kondisi,
                    a.status_alokasi,
                    a.kuantitas,
                    a.harga_perolehan,
                    a.tanggal_pengadaan,
                    a.tanggal_inspeksi,

                    k.nama AS kategori,
                    l.nama_ruang AS ruang

                FROM aset a

                LEFT JOIN kategori k
                    ON a.kategori_id = k.id

                LEFT JOIN lokasi l
                    ON a.lokasi_id = l.id

                ORDER BY a.id DESC

                LIMIT {$limit}
            ";


            $result =
                $db->query($sql);


            if (!$result) {

                throw new Exception(
                    $db->error
                );
            }


            $rows =
                $result->fetch_all(
                    MYSQLI_ASSOC
                );


            $notifications = [];


            foreach ($rows as $row) {

                $namaAset =
                    $row['nama_aset']
                    ?? 'Aset';

                $kodeAset =
                    $row['kode_aset']
                    ?? '-';

                $kondisi =
                    strtolower(
                        $row['kondisi']
                        ?? ''
                    );


                $kuantitas =
                    (int)(
                        $row['kuantitas']
                        ?? 0
                    );


                if (
                    in_array(
                        $kondisi,
                        [
                            'rusak',
                            'rusak ringan',
                            'rusak berat',
                            'rusak_ringan',
                            'rusak_berat',
                            'afkir',
                            'servis',
                            'pemeliharaan',
                            'inspeksi'
                        ]
                    )
                ) {

                    $aktivitas =
                        'Aset Memerlukan Pemeriksaan';


                    $keterangan =
                        $namaAset .
                        ' (' .
                        $kodeAset .
                        ') memiliki kondisi ' .
                        ($row['kondisi'] ?? '-') .
                        ' dan perlu diperiksa.';


                    $icon =
                        'build';

                    $warna =
                        'amber';

                } else {

                    $aktivitas =
                        'Aset Baru Ditambahkan';


                    $keterangan =
                        'Data aset ' .
                        $namaAset .
                        ' berhasil ditambahkan ke sistem.';


                    $icon =
                        'inventory_2';

                    $warna =
                        'blue';
                }


                $notifications[] = [

                    'id' =>
                        $row['id'],

                    'aktivitas' =>
                        $aktivitas,

                    'keterangan' =>
                        $keterangan,

                    'nama_aset' =>
                        $namaAset,

                    'kode_aset' =>
                        $kodeAset,

                    'kondisi' =>
                        $row['kondisi']
                        ?? '-',

                    'kuantitas' =>
                        $kuantitas,

                    'kategori' =>
                        $row['kategori']
                        ?? '-',

                    'ruang' =>
                        $row['ruang']
                        ?? '-',

                    'status_alokasi' =>
                        $row['status_alokasi']
                        ?? '-',

                    'harga_perolehan' =>
                        (float)(
                            $row['harga_perolehan']
                            ?? 0
                        ),

                    'tanggal_pengadaan' =>
                        $row['tanggal_pengadaan']
                        ?? null,

                    'tanggal_inspeksi' =>
                        $row['tanggal_inspeksi']
                        ?? null,

                    'icon' =>
                        $icon,

                    'warna' =>
                        $warna
                ];
            }


            return $notifications;

        } catch (Exception $e) {

            return [];
        }
    }

        // =========================================================
// REKAPITULASI ASET BERDASARKAN RUANGAN
// =========================================================
public static function getRoomStats()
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

                COALESCE(
                    SUM(a.kuantitas),
                    0
                ) AS total_unit,

                COALESCE(
                    SUM(
                        CASE
                            WHEN LOWER(a.kondisi) = 'baik'
                            THEN a.kuantitas
                            ELSE 0
                        END
                    ),
                    0
                ) AS kondisi_baik,

                COALESCE(
                    SUM(
                        CASE
                            WHEN LOWER(a.kondisi) IN (
                                'servis',
                                'inspeksi',
                                'pemeliharaan'
                            )
                            THEN a.kuantitas
                            ELSE 0
                        END
                    ),
                    0
                ) AS dalam_servis,

                COALESCE(
                    SUM(
                        CASE
                            WHEN LOWER(a.kondisi) IN (
                                'rusak',
                                'rusak ringan',
                                'rusak_ringan',
                                'rusak berat',
                                'rusak_berat',
                                'afkir'
                            )
                            THEN a.kuantitas
                            ELSE 0
                        END
                    ),
                    0
                ) AS rusak_afkir

            FROM lokasi l

            LEFT JOIN aset a
                ON a.lokasi_id = l.id

            GROUP BY
                l.id,
                l.kode,
                l.nama_ruang,
                l.gedung,
                l.lantai,
                l.pic_nama

            ORDER BY l.nama_ruang ASC
        ";

        $result = $db->query($sql);

        if (!$result) {
            throw new Exception($db->error);
        }

        $data = $result->fetch_all(MYSQLI_ASSOC);

        foreach ($data as &$row) {

            $total = (int) $row['total_unit'];

            if ($total > 0) {

                $siap =
                    (int) $row['kondisi_baik'];

                $row['tingkat_kesiapan'] =
                    round(
                        ($siap / $total) * 100,
                        1
                    );

            } else {

                $row['tingkat_kesiapan'] = 0;

            }
        }

        unset($row);

        return $data;

    } catch (Exception $e) {

        return [];
    }
}
}