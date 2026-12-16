<?php

require_once __DIR__ . '/../Models/Aset.php';
require_once __DIR__ . '/../Models/Lokasi.php';
require_once __DIR__ . '/../../config/database.php';

class LaporanController
{
    public function index()
    {
        // =====================================================
        // THEME
        // =====================================================

        $theme = (
            isset($_GET['theme']) &&
            $_GET['theme'] === 'light'
        )
            ? 'light'
            : 'dark';


        // =====================================================
        // STATISTIK ASET
        // =====================================================

        $stats = Aset::getStats();


        // =====================================================
        // TOTAL NILAI ASET
        // =====================================================

        $totalNilai = (float) (
            $stats['estimasi_nilai'] ?? 0
        );


        // =====================================================
        // DATA LOKASI
        // =====================================================

        $lokasiList = Lokasi::all();


        // =====================================================
        // REKAP ASET BERDASARKAN RUANGAN
        // =====================================================

        $laporanRuangan = [];

        $db = Database::getConnection();

        if ($db) {

            try {

                $sql = "
                    SELECT

                        l.id,
                        l.kode,
                        l.nama_ruang,
                        l.gedung,
                        l.lantai,
                        l.pic_nama,


                        /* =========================
                           TOTAL UNIT
                           ========================= */

                        COALESCE(
                            SUM(a.kuantitas),
                            0
                        ) AS total_unit,


                        /* =========================
                           KONDISI BAIK
                           ========================= */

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


                        /* =========================
                           PEMELIHARAAN / SERVIS
                           ========================= */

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
                        ) AS kondisi_pemeliharaan,


                        /* =========================
                           RUSAK / AFKIR
                           ========================= */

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
                        ) AS kondisi_rusak,


                        /* =========================
                           TINGKAT KESIAPAN
                           ========================= */

                        CASE

                            WHEN COALESCE(
                                SUM(a.kuantitas),
                                0
                            ) > 0

                            THEN ROUND(

                                (
                                    SUM(
                                        CASE
                                            WHEN LOWER(a.kondisi) = 'baik'
                                            THEN a.kuantitas
                                            ELSE 0
                                        END
                                    )
                                    /
                                    SUM(a.kuantitas)
                                ) * 100,

                                1

                            )

                            ELSE 0

                        END AS tingkat_kesiapan


                    FROM lokasi l


                    /*
                     * LEFT JOIN digunakan agar SEMUA ruangan
                     * tetap ditampilkan, termasuk ruangan
                     * yang belum memiliki aset.
                     */
                    LEFT JOIN aset a
                        ON a.lokasi_id = l.id


                    GROUP BY

                        l.id,
                        l.kode,
                        l.nama_ruang,
                        l.gedung,
                        l.lantai,
                        l.pic_nama


                    ORDER BY

                        l.gedung ASC,
                        l.lantai ASC,
                        l.nama_ruang ASC
                ";


                // =================================================
                // EKSEKUSI QUERY
                // =================================================

                $result = $db->query($sql);


                if (!$result) {

                    throw new Exception(
                        'Query laporan ruangan gagal: ' .
                        $db->error
                    );
                }


                // =================================================
                // AMBIL DATA
                // =================================================

                $laporanRuangan =
                    $result->fetch_all(
                        MYSQLI_ASSOC
                    );


            } catch (Exception $e) {

                /*
                 * Jika terjadi error query,
                 * jangan tampilkan error database
                 * langsung kepada user.
                 */

                $laporanRuangan = [];
            }
        }


        // =====================================================
        // TAMPILKAN VIEW
        // =====================================================

        require_once
            __DIR__ . '/../Views/laporan/index.php';
    }
}