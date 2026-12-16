<?php

require_once __DIR__ . '/../../config/database.php';

class Kategori
{
    private static $mockKategori = [
        [
            'id' => 1,
            'kode' => 'KMP',
            'nama' => 'Komputer & PC',
            'icon' => 'laptop_mac',
            'total_unit' => 642,
            'total_aset' => 18,
            'estimasi_nilai' => 'Rp 985.000.000',
            'color' => 'blue'
        ],
        [
            'id' => 2,
            'kode' => 'JRG',
            'nama' => 'Jaringan & Server',
            'icon' => 'router',
            'total_unit' => 128,
            'total_aset' => 12,
            'estimasi_nilai' => 'Rp 340.000.000',
            'color' => 'indigo'
        ],
        [
            'id' => 3,
            'kode' => 'AVP',
            'nama' => 'Audio Visual & Proyektor',
            'icon' => 'videocam',
            'total_unit' => 84,
            'total_aset' => 9,
            'estimasi_nilai' => 'Rp 215.000.000',
            'color' => 'emerald'
        ],
        [
            'id' => 4,
            'kode' => 'TUD',
            'nama' => 'Tata Udara (AC)',
            'icon' => 'mode_fan',
            'total_unit' => 160,
            'total_aset' => 8,
            'estimasi_nilai' => 'Rp 145.000.000',
            'color' => 'cyan'
        ],
        [
            'id' => 5,
            'kode' => 'PRN',
            'nama' => 'Cetak & Scan (Printer)',
            'icon' => 'print',
            'total_unit' => 45,
            'total_aset' => 6,
            'estimasi_nilai' => 'Rp 85.000.000',
            'color' => 'violet'
        ],
        [
            'id' => 6,
            'kode' => 'MBL',
            'nama' => 'Perabot & Mebel Lab',
            'icon' => 'chair',
            'total_unit' => 320,
            'total_aset' => 14,
            'estimasi_nilai' => 'Rp 65.000.000',
            'color' => 'amber'
        ],
        [
            'id' => 7,
            'kode' => 'SNS',
            'nama' => 'Alat Praktikum Sains',
            'icon' => 'science',
            'total_unit' => 49,
            'total_aset' => 5,
            'estimasi_nilai' => 'Rp 55.000.000',
            'color' => 'rose'
        ]
    ];


    /*
    |--------------------------------------------------------------------------
    | AMBIL SEMUA KATEGORI
    |--------------------------------------------------------------------------
    */

    public static function all()
    {
        $db = Database::getConnection();

        if ($db) {

            try {

                $sql = "
                    SELECT
                        k.id,
                        k.kode,
                        k.nama,
                        k.icon,

                        COUNT(a.id) AS total_aset,

                        COALESCE(
                            SUM(a.kuantitas),
                            0
                        ) AS total_unit,

                        COALESCE(
                            SUM(a.harga_perolehan * a.kuantitas),
                            0
                        ) AS estimasi_nilai

                    FROM kategori k

                    LEFT JOIN aset a
                        ON k.id = a.kategori_id

                    GROUP BY
                        k.id,
                        k.kode,
                        k.nama,
                        k.icon

                    ORDER BY k.id ASC
                ";


                $result = $db->query($sql);


                /*
                | Jika query gagal
                */

                if (!$result) {

                    throw new Exception(
                        "Query kategori gagal: " . $db->error
                    );

                }


                /*
                | Ambil semua hasil MySQLi
                */

                $data = $result->fetch_all(MYSQLI_ASSOC);


                /*
                | Jika database memiliki data kategori,
                | gunakan data database.
                */

                if (!empty($data)) {

                    return $data;

                }

            } catch (Exception $e) {

                /*
                | Jika terjadi error,
                | gunakan data mock sebagai fallback.
                */

                return self::$mockKategori;

            }

        }


        /*
        | Jika koneksi database gagal
        */

        return self::$mockKategori;
    }
}