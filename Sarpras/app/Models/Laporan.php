<?php

require_once __DIR__ . '/../../config/database.php';

class Laporan
{
    /*
    |--------------------------------------------------------------------------
    | STATISTIK LAPORAN
    |--------------------------------------------------------------------------
    */

    public static function getSummary()
    {
        $db = Database::getConnection();

        if (!$db) {
            return [
                'total_valiasi' => 0,
                'total_unit' => 0,
                'unit_baik' => 0,
                'unit_servis' => 0,
                'unit_rusak' => 0,
                'persentase_kelayakan' => 0
            ];
        }

        try {

            $sql = "
                SELECT

                    COALESCE(
                        SUM(
                            COALESCE(a.kuantitas, 0)
                            *
                            COALESCE(a.harga_perolehan, 0)
                        ),
                        0
                    ) AS total_valiasi,

                    COALESCE(
                        SUM(a.kuantitas),
                        0
                    ) AS total_unit,

                    COALESCE(
                        SUM(
                            CASE
                                WHEN LOWER(a.kondisi) LIKE '%baik%'
                                  OR LOWER(a.kondisi) LIKE '%prima%'
                                THEN a.kuantitas
                                ELSE 0
                            END
                        ),
                        0
                    ) AS unit_baik,

                    COALESCE(
                        SUM(
                            CASE
                                WHEN LOWER(a.kondisi) LIKE '%servis%'
                                  OR LOWER(a.kondisi) LIKE '%service%'
                                THEN a.kuantitas
                                ELSE 0
                            END
                        ),
                        0
                    ) AS unit_servis,

                    COALESCE(
                        SUM(
                            CASE
                                WHEN LOWER(a.kondisi) LIKE '%rusak%'
                                  OR LOWER(a.kondisi) LIKE '%afkir%'
                                THEN a.kuantitas
                                ELSE 0
                            END
                        ),
                        0
                    ) AS unit_rusak

                FROM aset a
            ";

            $result = $db->query($sql);

            if (!$result) {
                return [
                    'total_valiasi' => 0,
                    'total_unit' => 0,
                    'unit_baik' => 0,
                    'unit_servis' => 0,
                    'unit_rusak' => 0,
                    'persentase_kelayakan' => 0
                ];
            }

            $row = $result->fetch_assoc();

            $totalUnit = (int) ($row['total_unit'] ?? 0);
            $unitBaik = (int) ($row['unit_baik'] ?? 0);

            $persentaseKelayakan = $totalUnit > 0
                ? round(($unitBaik / $totalUnit) * 100, 1)
                : 0;

            return [
                'total_valiasi' => (float) ($row['total_valiasi'] ?? 0),
                'total_unit' => $totalUnit,
                'unit_baik' => $unitBaik,
                'unit_servis' => (int) ($row['unit_servis'] ?? 0),
                'unit_rusak' => (int) ($row['unit_rusak'] ?? 0),
                'persentase_kelayakan' => $persentaseKelayakan
            ];

        } catch (Exception $e) {

            return [
                'total_valiasi' => 0,
                'total_unit' => 0,
                'unit_baik' => 0,
                'unit_servis' => 0,
                'unit_rusak' => 0,
                'persentase_kelayakan' => 0
            ];
        }
    }


    /*
    |--------------------------------------------------------------------------
    | REKAPITULASI ASET PER RUANGAN
    |--------------------------------------------------------------------------
    */

    public static function getRekapRuangan()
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
                                WHEN LOWER(a.kondisi) LIKE '%baik%'
                                  OR LOWER(a.kondisi) LIKE '%prima%'
                                THEN a.kuantitas
                                ELSE 0
                            END
                        ),
                        0
                    ) AS kondisi_baik,

                    COALESCE(
                        SUM(
                            CASE
                                WHEN LOWER(a.kondisi) LIKE '%servis%'
                                  OR LOWER(a.kondisi) LIKE '%service%'
                                THEN a.kuantitas
                                ELSE 0
                            END
                        ),
                        0
                    ) AS dalam_servis,

                    COALESCE(
                        SUM(
                            CASE
                                WHEN LOWER(a.kondisi) LIKE '%rusak%'
                                  OR LOWER(a.kondisi) LIKE '%afkir%'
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

                ORDER BY l.id ASC
            ";

            $result = $db->query($sql);

            if (!$result) {
                return [];
            }

            $data = [];

            while ($row = $result->fetch_assoc()) {

                $totalUnit = (int) ($row['total_unit'] ?? 0);
                $kondisiBaik = (int) ($row['kondisi_baik'] ?? 0);

                /*
                 * Tingkat kesiapan:
                 * jumlah aset baik dibandingkan
                 * total aset pada ruangan.
                 */

                $tingkatKesiapan = $totalUnit > 0
                    ? round(($kondisiBaik / $totalUnit) * 100, 1)
                    : 0;

                $data[] = [
                    'id' => (int) $row['id'],

                    'kode' =>
                        $row['kode'] ?? '-',

                    'nama_ruang' =>
                        $row['nama_ruang'] ?? '-',

                    'gedung' =>
                        $row['gedung'] ?? '-',

                    'lantai' =>
                        $row['lantai'] ?? '-',

                    'pic_nama' =>
                        $row['pic_nama'] ?? '-',

                    'total_unit' =>
                        $totalUnit,

                    'kondisi_baik' =>
                        $kondisiBaik,

                    'dalam_servis' =>
                        (int) ($row['dalam_servis'] ?? 0),

                    'rusak_afkir' =>
                        (int) ($row['rusak_afkir'] ?? 0),

                    'tingkat_kesiapan' =>
                        $tingkatKesiapan
                ];
            }

            return $data;

        } catch (Exception $e) {

            return [];
        }
    }


    /*
    |--------------------------------------------------------------------------
    | SEMUA DATA LAPORAN
    |--------------------------------------------------------------------------
    */

    public static function getData()
    {
        return [
            'summary' =>
                self::getSummary(),

            'rekap_ruangan' =>
                self::getRekapRuangan()
        ];
    }
}