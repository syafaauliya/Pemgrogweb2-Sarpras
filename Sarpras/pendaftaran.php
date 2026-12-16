<?php
session_start();

// Inisialisasi session untuk menampung data tanpa database
if (!isset($_SESSION['data_pendaftaran'])) {
    $_SESSION['data_pendaftaran'] = [];
}

// Handle Reset / Kosongkan Data
if (isset($_POST['action']) && $_POST['action'] === 'reset_all') {
    $_SESSION['data_pendaftaran'] = [];
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

// Fungsi Parser Kode Pendaftaran
// Format contoh: A2-101-9
// 2 karakter awal untuk tempat tes dan gelombang (A = Gedung A, B = Gedung B, V = Viktor, karakter ke-2 adalah nomor gelombang)
// 1 karakter akhir bulan tes (9 = September, dst.)
function parseKodePendaftaran($kode) {
    $kode = trim($kode);
    $len = strlen($kode);

    // Ambil 2 karakter pertama
    $char1 = strtoupper(substr($kode, 0, 1));
    $char2 = substr($kode, 1, 1);

    // Tempat Tes
    $tempat = 'Tidak Diketahui';
    if ($char1 === 'A') {
        $tempat = 'Gedung A';
    } elseif ($char1 === 'B') {
        $tempat = 'Gedung B';
    } elseif ($char1 === 'V') {
        $tempat = 'Viktor';
    }

    // Gelombang
    $gelombang = is_numeric($char2) ? 'Gelombang ' . $char2 : 'Gelombang -';
    $ketTes = $tempat . ' - ' . $gelombang;

    // Ambil karakter akhir untuk bulan tes
    // Cek jika ada pemisah strip terakhir, atau langsung karakter terakhir
    $blnChar = substr($kode, -1);
    
    // Cek juga jika formatnya seperti A2-101-10, A2-101-11, A2-101-12
    $parts = explode('-', $kode);
    if (count($parts) > 1 && is_numeric(end($parts)) && intval(end($parts)) >= 1 && intval(end($parts)) <= 12) {
        $blnNum = intval(end($parts));
    } else {
        $blnNum = is_numeric($blnChar) ? intval($blnChar) : 0;
    }

    $daftarBulan = [
        1 => 'Januari',
        2 => 'Februari',
        3 => 'Maret',
        4 => 'April',
        5 => 'Mei',
        6 => 'Juni',
        7 => 'Juli',
        8 => 'Agustus',
        9 => 'September',
        10 => 'Oktober',
        11 => 'November',
        12 => 'Desember'
    ];

    // Karakter alternatif jika huruf (O=Oktober, N=November, D=Desember, dsb)
    if ($blnNum === 0) {
        $upperChar = strtoupper($blnChar);
        if ($upperChar === 'O' || $upperChar === '0') $blnNum = 10;
        elseif ($upperChar === 'N') $blnNum = 11;
        elseif ($upperChar === 'D') $blnNum = 12;
    }

    $namaBulan = isset($daftarBulan[$blnNum]) ? $daftarBulan[$blnNum] : '-';

    return [
        'tempat_tes' => $ketTes,
        'bulan_tes' => $namaBulan
    ];
}

// Fungsi Hitung Nilai Rata-rata & Keterangan
// RATA-RATA = MAT, B. INGGRIS, UMUM
// Jika RATA-RATA MIN 70, MAKA keterangan Lulus
// Jika 60 - 70, Keterangan Cadangan (60 <= rata-rata < 70)
// < 60, Keterangan Tidak Lulus
function hitungKelulusan($mat, $ingg, $umum) {
    $mat = floatval($mat);
    $ingg = floatval($ingg);
    $umum = floatval($umum);

    $rata = ($mat + $ingg + $umum) / 3;
    $rataFormat = round($rata, 2);

    if ($rataFormat >= 70) {
        $ket = 'Lulus';
    } elseif ($rataFormat >= 60) {
        $ket = 'Cadangan';
    } else {
        $ket = 'Tidak Lulus';
    }

    return [
        'rata_rata' => $rataFormat,
        'keterangan' => $ket
    ];
}

// Proses Input Data Form
$pesanSukses = '';
$pesanError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan_data'])) {
    $jumlahInput = isset($_POST['jumlah_input']) ? intval($_POST['jumlah_input']) : 1;
    if ($jumlahInput < 1) $jumlahInput = 1;

    $kodes = isset($_POST['kode_pendaftaran']) ? (array)$_POST['kode_pendaftaran'] : [];
    $namas = isset($_POST['nama_pendaftar']) ? (array)$_POST['nama_pendaftar'] : [];
    $jks = isset($_POST['jenis_kelamin']) ? (array)$_POST['jenis_kelamin'] : [];
    $tmpLahirs = isset($_POST['tmp_lahir']) ? (array)$_POST['tmp_lahir'] : [];
    $tglLahirs = isset($_POST['tgl_lahir']) ? (array)$_POST['tgl_lahir'] : [];
    $sekolahs = isset($_POST['asal_sekolah']) ? (array)$_POST['asal_sekolah'] : [];
    $pekerjaans = isset($_POST['pekerjaan_ortu']) ? (array)$_POST['pekerjaan_ortu'] : [];
    $mats = isset($_POST['nilai_mat']) ? (array)$_POST['nilai_mat'] : [];
    $inggs = isset($_POST['nilai_ingg']) ? (array)$_POST['nilai_ingg'] : [];
    $umums = isset($_POST['nilai_umum']) ? (array)$_POST['nilai_umum'] : [];

    $countSaved = 0;
    for ($i = 0; $i < count($kodes); $i++) {
        $kode = trim($kodes[$i] ?? '');
        $nama = trim($namas[$i] ?? '');
        
        // Lewati jika data kosong
        if (empty($kode) && empty($nama)) {
            continue;
        }

        $jk = $jks[$i] ?? 'Laki-Laki';
        $tmpLahir = trim($tmpLahirs[$i] ?? '');
        $tglLahir = trim($tglLahirs[$i] ?? '');
        $sekolah = trim($sekolahs[$i] ?? '');
        $pekerjaan = trim($pekerjaans[$i] ?? '');
        $mat = $mats[$i] ?? 0;
        $ingg = $inggs[$i] ?? 0;
        $umum = $umums[$i] ?? 0;

        // Parse Kode Pendaftaran
        $parsedKode = parseKodePendaftaran($kode);
        // Hitung Kelulusan
        $hasilNilai = hitungKelulusan($mat, $ingg, $umum);

        $_SESSION['data_pendaftaran'][] = [
            'kode' => $kode,
            'nama' => $nama,
            'jk' => $jk,
            'tmp_lahir' => $tmpLahir,
            'tgl_lahir' => $tglLahir,
            'asal_sekolah' => $sekolah,
            'pekerjaan_ortu' => $pekerjaan,
            'tempat_tes' => $parsedKode['tempat_tes'],
            'bln_tes' => $parsedKode['bulan_tes'],
            'mat' => $mat,
            'ingg' => $ingg,
            'umum' => $umum,
            'rata_rata' => $hasilNilai['rata_rata'],
            'keterangan' => $hasilNilai['keterangan']
        ];
        $countSaved++;
    }

    if ($countSaved > 0) {
        $pesanSukses = "$countSaved data pendaftaran berhasil disimpan ke tabel!";
    } else {
        $pesanError = "Harap isi data pendaftaran dengan benar.";
    }
}

// Rekapitulasi Summary
$totalPendaftar = count($_SESSION['data_pendaftaran']);
$totalLulus = 0;
$totalCadangan = 0;
$totalTidakLulus = 0;

foreach ($_SESSION['data_pendaftaran'] as $row) {
    if ($row['keterangan'] === 'Lulus') {
        $totalLulus++;
    } elseif ($row['keterangan'] === 'Cadangan') {
        $totalCadangan++;
    } elseif ($row['keterangan'] === 'Tidak Lulus') {
        $totalTidakLulus++;
    }
}

// Jumlah form yang ditampilkan (default 1 jika belum ditentukan)
$jumlahForm = isset($_GET['jml']) ? intval($_GET['jml']) : (isset($_POST['jumlah_input']) ? intval($_POST['jumlah_input']) : 1);
if ($jumlahForm < 1) $jumlahForm = 1;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujian Tengah Semester - Pendaftaran Mahasiswa Baru</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }
        body {
            background-color: #f8fafc;
            color: #1e293b;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 1050px;
            margin: 0 auto;
            background: #ffffff;
            padding: 25px 30px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border-radius: 8px;
            border: 1px solid #cbd5e1;
        }
        .header-kop {
            text-align: center;
            border-bottom: 3px double #0f172a;
            padding-bottom: 12px;
            margin-bottom: 20px;
        }
        .header-kop h3 {
            margin: 2px 0;
            font-size: 15px;
            letter-spacing: 0.5px;
            font-weight: 700;
        }
        .header-kop h2 {
            margin: 4px 0;
            font-size: 18px;
            font-weight: 800;
        }
        .header-kop p {
            margin: 2px 0;
            font-size: 12px;
            color: #475569;
        }
        .info-uts {
            display: flex;
            justify-content: space-between;
            background: #f1f5f9;
            padding: 10px 15px;
            border-radius: 6px;
            font-size: 13px;
            margin-bottom: 20px;
            border: 1px solid #e2e8f0;
        }
        .info-uts table td {
            padding: 2px 6px;
        }

        .section-title {
            font-size: 14px;
            font-weight: bold;
            color: #0f172a;
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-left: 4px solid #2563eb;
            padding-left: 8px;
        }

        .alert {
            padding: 10px 14px;
            border-radius: 6px;
            margin-bottom: 15px;
            font-size: 13px;
        }
        .alert-success {
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }
        .alert-error {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        /* Form Styling */
        .form-container {
            border: 1px solid #94a3b8;
            border-radius: 6px;
            padding: 18px;
            background-color: #ffffff;
            margin-bottom: 25px;
        }
        .form-table {
            width: 100%;
            border-collapse: collapse;
        }
        .form-table td {
            padding: 6px 8px;
            vertical-align: middle;
            font-size: 13px;
        }
        .form-table td.label-col {
            width: 220px;
            font-weight: 600;
            color: #334155;
        }
        .form-table td.colon-col {
            width: 15px;
            text-align: center;
        }
        .input-text, .input-select, .input-date, .input-number {
            padding: 6px 10px;
            font-size: 13px;
            border: 1px solid #cbd5e1;
            border-radius: 4px;
            outline: none;
            transition: border-color 0.2s;
        }
        .input-text:focus, .input-select:focus, .input-date:focus, .input-number:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
        }
        .input-text {
            width: 280px;
        }
        .input-select {
            width: 280px;
        }
        .input-small {
            width: 90px;
        }
        .radio-label {
            margin-right: 15px;
            cursor: pointer;
            font-size: 13px;
        }

        .btn-group {
            margin-top: 15px;
            display: flex;
            gap: 10px;
        }
        .btn {
            padding: 7px 18px;
            font-size: 13px;
            font-weight: bold;
            border-radius: 4px;
            cursor: pointer;
            border: 1px solid transparent;
            text-transform: uppercase;
        }
        .btn-simpan {
            background-color: #1e40af;
            color: white;
            border-color: #1e3a8a;
        }
        .btn-simpan:hover {
            background-color: #1d4ed8;
        }
        .btn-reset {
            background-color: #f1f5f9;
            color: #475569;
            border-color: #cbd5e1;
        }
        .btn-reset:hover {
            background-color: #e2e8f0;
        }
        .btn-danger {
            background-color: #dc2626;
            color: white;
            border-color: #b91c1c;
        }
        .btn-danger:hover {
            background-color: #b91c1c;
        }
        .btn-proses {
            background-color: #0284c7;
            color: white;
            padding: 5px 12px;
            font-size: 12px;
        }

        /* Tabel Data */
        .table-data-container {
            margin-top: 25px;
            margin-bottom: 25px;
            overflow-x: auto;
        }
        .table-data {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
            border: 1px solid #475569;
        }
        .table-data th {
            background-color: #e2e8f0;
            color: #0f172a;
            font-weight: bold;
            padding: 8px 6px;
            border: 1px solid #64748b;
            text-align: center;
            white-space: nowrap;
        }
        .table-data td {
            padding: 7px 6px;
            border: 1px solid #94a3b8;
            text-align: center;
        }
        .table-data tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .table-data td.text-left {
            text-align: left;
            padding-left: 8px;
        }
        .badge-lulus {
            background-color: #dcfce7;
            color: #15803d;
            font-weight: bold;
            padding: 2px 6px;
            border-radius: 4px;
        }
        .badge-cadangan {
            background-color: #fef9c3;
            color: #a16207;
            font-weight: bold;
            padding: 2px 6px;
            border-radius: 4px;
        }
        .badge-tidak-lulus {
            background-color: #fee2e2;
            color: #b91c1c;
            font-weight: bold;
            padding: 2px 6px;
            border-radius: 4px;
        }

        /* Rekapitulasi Summary Box */
        .rekap-container {
            display: flex;
            justify-content: flex-end;
            margin-top: 10px;
            margin-bottom: 25px;
        }
        .rekap-box {
            width: 320px;
            border: 1px solid #94a3b8;
            border-radius: 4px;
            background: #ffffff;
            padding: 10px 14px;
            font-size: 13px;
        }
        .rekap-row {
            display: flex;
            justify-content: space-between;
            padding: 4px 0;
            border-bottom: 1px dashed #e2e8f0;
        }
        .rekap-row:last-child {
            border-bottom: none;
        }
        .rekap-label {
            font-weight: 600;
            color: #334155;
        }
        .rekap-value {
            font-weight: bold;
            color: #0f172a;
        }

        /* Rules Boxes (Ketentuan Soal) */
        .rules-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-top: 25px;
        }
        .rule-card {
            border: 1px solid #94a3b8;
            border-radius: 6px;
            padding: 14px 18px;
            background: #ffffff;
            font-size: 12.5px;
            line-height: 1.5;
        }
        .rule-card h4 {
            margin-top: 0;
            margin-bottom: 8px;
            font-size: 13px;
            color: #1e293b;
            font-weight: bold;
            border-bottom: 1px solid #cbd5e1;
            padding-bottom: 4px;
        }
        .rule-card ul {
            margin: 0;
            padding-left: 20px;
        }
        .rule-card li {
            margin-bottom: 5px;
        }
        .contoh-box {
            margin-top: 10px;
            padding: 8px 12px;
            background-color: #f1f5f9;
            border-left: 3px solid #0284c7;
            font-size: 12px;
        }

        .data-divider {
            border-top: 2px dashed #93c5fd;
            margin: 18px 0;
            padding-top: 10px;
            font-weight: bold;
            color: #1d4ed8;
            font-size: 13px;
        }
    </style>
</head>
<body>

<div class="container">
    <!-- KOP HEADER SESUAI KERTAS UJIAN -->
    <div class="header-kop">
        <h3>YAYASAN SASMITA JAYA</h3>
        <h2>UNIVERSITAS PAMULANG</h2>
        <h3>FAKULTAS ILMU KOMPUTER - TEKNIK INFORMATIKA S-1</h3>
        <p>UJIAN TENGAH SEMESTER (UTS) SEMESTER GANJIL TAHUN AKADEMIK 2026/2027</p>
    </div>

    <!-- INFORMASI MATA KULIAH -->
    <div class="info-uts">
        <table>
            <tr>
                <td><strong>Mata Kuliah/Sks</strong></td>
                <td>: Pemrograman WEB II</td>
                <td style="padding-left: 30px;"><strong>Semester</strong></td>
                <td>: 7</td>
            </tr>
            <tr>
                <td><strong>Program Studi</strong></td>
                <td>: Teknik Informatika S1</td>
                <td style="padding-left: 30px;"><strong>Jenis Soal</strong></td>
                <td>: Utama (Tanpa Database)</td>
            </tr>
        </table>
    </div>

    <?php if (!empty($pesanSukses)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($pesanSukses) ?></div>
    <?php endif; ?>
    <?php if (!empty($pesanError)): ?>
        <div class="alert alert-error"><?= htmlspecialchars($pesanError) ?></div>
    <?php endif; ?>

    <!-- PENGATUR JUMLAH INPUT DATA -->
    <div style="background-color: #eff6ff; border: 1px solid #bfdbfe; padding: 10px 15px; border-radius: 6px; margin-bottom: 15px; display: flex; align-items: center; justify-content: space-between;">
        <form method="GET" action="" style="display: flex; align-items: center; gap: 10px; margin: 0;">
            <label for="jml" style="font-size: 13px; font-weight: bold; color: #1e40af;">JUMLAH INPUT DATA:</label>
            <input type="number" id="jml" name="jml" class="input-number input-small" min="1" max="20" value="<?= $jumlahForm ?>">
            <button type="submit" class="btn btn-proses">Set Form</button>
            <span style="font-size: 12px; color: #64748b;">(Tentukan jumlah calon mahasiswa yang ingin diinput)</span>
        </form>

        <?php if ($totalPendaftar > 0): ?>
            <form method="POST" action="" onsubmit="return confirm('Apakah Anda yakin ingin mengosongkan semua data di tabel?');" style="margin: 0;">
                <input type="hidden" name="action" value="reset_all">
                <button type="submit" class="btn btn-danger" style="padding: 5px 10px; font-size: 12px;">Kosongkan Tabel</button>
            </form>
        <?php endif; ?>
    </div>

    <!-- FORM INPUT PENDAFTARAN -->
    <div class="form-container">
        <div class="section-title">INPUT PENDAFTARAN</div>
        <form method="POST" action="">
            <input type="hidden" name="jumlah_input" value="<?= $jumlahForm ?>">

            <?php for ($idx = 0; $idx < $jumlahForm; $idx++): ?>
                <?php if ($jumlahForm > 1): ?>
                    <div class="data-divider">Data Calon Mahasiswa Ke-<?= ($idx + 1) ?></div>
                <?php endif; ?>

                <table class="form-table">
                    <tr>
                        <td class="label-col">JUMLAH INPUT DATA</td>
                        <td class="colon-col">:</td>
                        <td>
                            <input type="text" class="input-text input-small" value="<?= $jumlahForm ?>" readonly style="background-color: #f1f5f9;">
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col">KODE PENDAFTARAN</td>
                        <td class="colon-col">:</td>
                        <td>
                            <input type="text" name="kode_pendaftaran[]" class="input-text" placeholder="Contoh: A2-101-9" required value="<?= ($idx === 0 && empty($_POST)) ? 'A2-101-9' : '' ?>">
                            <small style="color: #64748b; font-size: 11px; margin-left: 5px;">(Format: [Tempat][Gelombang]-[No]-[Bulan])</small>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col">NAMA PENDAFTAR</td>
                        <td class="colon-col">:</td>
                        <td>
                            <input type="text" name="nama_pendaftar[]" class="input-text" placeholder="Masukkan Nama Lengkap" required value="<?= ($idx === 0 && empty($_POST)) ? 'Ahmad Fauzi' : '' ?>">
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col">JENIS KELAMIN</td>
                        <td class="colon-col">:</td>
                        <td>
                            <label class="radio-label">
                                <input type="radio" name="jenis_kelamin[<?= $idx ?>]" value="Laki-Laki" checked> Laki-Laki
                            </label>
                            <label class="radio-label">
                                <input type="radio" name="jenis_kelamin[<?= $idx ?>]" value="Perempuan"> Perempuan
                            </label>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col">TTL</td>
                        <td class="colon-col">:</td>
                        <td>
                            <input type="text" name="tmp_lahir[]" class="input-text" style="width: 150px;" placeholder="Tempat Lahir" required value="<?= ($idx === 0 && empty($_POST)) ? 'Jakarta' : '' ?>">
                            <input type="date" name="tgl_lahir[]" class="input-date" style="width: 150px;" required value="<?= ($idx === 0 && empty($_POST)) ? '2004-05-15' : '' ?>">
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col">ASAL SEKOLAH</td>
                        <td class="colon-col">:</td>
                        <td>
                            <input type="text" name="asal_sekolah[]" class="input-text" placeholder="Contoh: SMA Negeri 1 Pamulang" required value="<?= ($idx === 0 && empty($_POST)) ? 'SMAN 1 Pamulang' : '' ?>">
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col">PEKERJAAN ORTU</td>
                        <td class="colon-col">:</td>
                        <td>
                            <select name="pekerjaan_ortu[]" class="input-select" required>
                                <option value="">-- PILIH PEKERJAAN ORTU --</option>
                                <option value="PNS" <?= ($idx === 0 && empty($_POST)) ? 'selected' : '' ?>>PNS</option>
                                <option value="Karyawan Swasta">Karyawan Swasta</option>
                                <option value="Wiraswasta">Wiraswasta</option>
                                <option value="Buruh">Buruh</option>
                                <option value="TNI/Polri">TNI/Polri</option>
                                <option value="Lainnya">Lainnya</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td class="label-col" style="vertical-align: top; padding-top: 10px;">NILAI TES</td>
                        <td class="colon-col" style="vertical-align: top; padding-top: 10px;">:</td>
                        <td>
                            <table style="border-collapse: collapse; margin-top: 4px;">
                                <tr>
                                    <td style="padding: 3px 8px 3px 0; font-size: 13px;">MATEMATIKA</td>
                                    <td style="padding: 3px 5px;">:</td>
                                    <td style="padding: 3px 0;">
                                        <input type="number" name="nilai_mat[]" class="input-number input-small" min="0" max="100" step="0.1" placeholder="0-100" required value="<?= ($idx === 0 && empty($_POST)) ? '80' : '' ?>">
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 3px 8px 3px 0; font-size: 13px;">BHS. INGGRIS</td>
                                    <td style="padding: 3px 5px;">:</td>
                                    <td style="padding: 3px 0;">
                                        <input type="number" name="nilai_ingg[]" class="input-number input-small" min="0" max="100" step="0.1" placeholder="0-100" required value="<?= ($idx === 0 && empty($_POST)) ? '75' : '' ?>">
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 3px 8px 3px 0; font-size: 13px;">P. UMUM</td>
                                    <td style="padding: 3px 5px;">:</td>
                                    <td style="padding: 3px 0;">
                                        <input type="number" name="nilai_umum[]" class="input-number input-small" min="0" max="100" step="0.1" placeholder="0-100" required value="<?= ($idx === 0 && empty($_POST)) ? '85' : '' ?>">
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>
            <?php endfor; ?>

            <div class="btn-group">
                <button type="submit" name="simpan_data" class="btn btn-simpan">SIMPAN</button>
                <button type="reset" class="btn btn-reset">RESET</button>
            </div>
        </form>
    </div>

    <!-- TABEL DATA HASIL INPUT -->
    <div class="table-data-container">
        <div class="section-title">TABEL DATA</div>
        <table class="table-data">
            <thead>
                <tr>
                    <th>Kode Pendf.</th>
                    <th>Nama Pendf.</th>
                    <th>Tmp Lahir</th>
                    <th>JK</th>
                    <th>Tgl lahir</th>
                    <th>Pek. Ortu</th>
                    <th>Tempat Tes</th>
                    <th>Bln. tes</th>
                    <th>MAT</th>
                    <th>INGG</th>
                    <th>UMUM</th>
                    <th>N. RATA</th>
                    <th>KETERANGAN</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($_SESSION['data_pendaftaran'])): ?>
                    <tr>
                        <td colspan="13" style="text-align: center; color: #94a3b8; padding: 25px;">
                            <em>Belum ada data pendaftaran yang diinputkan. Silakan isi form di atas dan klik SIMPAN.</em>
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($_SESSION['data_pendaftaran'] as $row): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['kode']) ?></td>
                            <td class="text-left"><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['tmp_lahir']) ?></td>
                            <td><?= htmlspecialchars($row['jk'] === 'Laki-Laki' ? 'L' : 'P') ?></td>
                            <td><?= htmlspecialchars($row['tgl_lahir']) ?></td>
                            <td><?= htmlspecialchars($row['pekerjaan_ortu']) ?></td>
                            <td><?= htmlspecialchars($row['tempat_tes']) ?></td>
                            <td><?= htmlspecialchars($row['bln_tes']) ?></td>
                            <td><?= htmlspecialchars($row['mat']) ?></td>
                            <td><?= htmlspecialchars($row['ingg']) ?></td>
                            <td><?= htmlspecialchars($row['umum']) ?></td>
                            <td><strong><?= htmlspecialchars(number_format($row['rata_rata'], 2)) ?></strong></td>
                            <td>
                                <?php if ($row['keterangan'] === 'Lulus'): ?>
                                    <span class="badge-lulus">Lulus</span>
                                <?php elseif ($row['keterangan'] === 'Cadangan'): ?>
                                    <span class="badge-cadangan">Cadangan</span>
                                <?php else: ?>
                                    <span class="badge-tidak-lulus">Tidak Lulus</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <!-- REKAPITULASI SUMMARY DI BAWAH KANAN TABEL -->
    <div class="rekap-container">
        <div class="rekap-box">
            <div class="rekap-row">
                <span class="rekap-label">JUMLAH PENDAFTAR</span>
                <span class="rekap-value">: <?= $totalPendaftar ?> Orang</span>
            </div>
            <div class="rekap-row">
                <span class="rekap-label">JUMLAH PESERTA LULUS</span>
                <span class="rekap-value" style="color: #16a34a;">: <?= $totalLulus ?> Orang</span>
            </div>
            <div class="rekap-row">
                <span class="rekap-label">JUMLAH TIDAK PESERTA LULUS</span>
                <span class="rekap-value" style="color: #dc2626;">: <?= $totalTidakLulus ?> Orang</span>
            </div>
            <?php if ($totalCadangan > 0): ?>
            <div class="rekap-row">
                <span class="rekap-label">JUMLAH PESERTA CADANGAN</span>
                <span class="rekap-value" style="color: #d97706;">: <?= $totalCadangan ?> Orang</span>
            </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- KOTAK KETENTUAN SOAL (PETUNJUK) -->
    <div class="rules-container">
        <!-- Kotak Kiri: Ketentuan Kode Pendaftaran -->
        <div class="rule-card">
            <h4>Kode pendaftaran :</h4>
            <ul>
                <li><strong>2 karakter awal</strong> untuk tempat tes dan gelombang:
                    <ul style="margin-top: 4px; padding-left: 18px;">
                        <li><strong>A</strong> = Gedung A</li>
                        <li><strong>B</strong> = Gedung B</li>
                        <li><strong>V</strong> = Viktor</li>
                    </ul>
                </li>
                <li style="margin-top: 6px;"><strong>1 karakter akhir</strong> bulan tes</li>
            </ul>
            <div class="contoh-box">
                <strong>Contoh:</strong> A2<br>
                <strong>Kode:</strong> A2-101-9<br>
                <strong>Ket-tes :</strong> Gedung A - Gelombang 2<br>
                <strong>Bln Tes :</strong> September
            </div>
        </div>

        <!-- Kotak Kanan: Ketentuan Nilai & Kelulusan -->
        <div class="rule-card">
            <h4>Ketentuan Nilai & Kelulusan :</h4>
            <ul>
                <li><strong>RATA-RATA</strong> = (MAT + B. INGGRIS + UMUM) / 3</li>
                <li style="margin-top: 6px;">
                    <strong>Jika RATA-RATA MIN 70</strong>, MAKA keterangan <strong>Lulus</strong>
                </li>
                <li>
                    <strong>Jika 60 - 70</strong>, Keterangan <strong>Cadangan</strong>
                </li>
                <li>
                    <strong>&lt; 60</strong>, Keterangan <strong>Tidak Lulus</strong>
                </li>
            </ul>
        </div>
    </div>

    <div style="margin-top: 30px; text-align: right; font-size: 12px; color: #64748b; font-style: italic;">
        Tangerang Selatan, Oktober 2026
    </div>
</div>

</body>
</html>
