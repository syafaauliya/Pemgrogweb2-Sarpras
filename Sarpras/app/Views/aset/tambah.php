<?php

/**
 * =========================================================
 * FORM TAMBAH / EDIT ASET
 * SIM SARPRAS - AssetFlow
 * =========================================================
 */

require_once __DIR__ . '/../../Models/Lokasi.php';

$editData = $editData ?? null;
$isEdit   = $isEdit ?? false;
$theme    = $theme ?? 'dark';
$error    = $error ?? '';

$isLight = ($theme === 'light');


/*
|--------------------------------------------------------------------------
| AMBIL DATA LOKASI DARI DATABASE
|--------------------------------------------------------------------------
*/

$lokasiList = Lokasi::all();


/*
|--------------------------------------------------------------------------
| HELPER ESCAPE
|--------------------------------------------------------------------------
*/

if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars(
            (string) $value,
            ENT_QUOTES,
            'UTF-8'
        );
    }
}


/*
|--------------------------------------------------------------------------
| HELPER NILAI FORM
|--------------------------------------------------------------------------
*/

function oldValue($field, $default = '')
{
    global $editData;

    /*
     * Jika ada POST, gunakan nilai yang baru dikirim.
     * Ini supaya data tidak hilang ketika validasi gagal.
     */
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        if (array_key_exists($field, $_POST)) {
            return e($_POST[$field]);
        }
    }


    /*
     * Jika sedang edit, gunakan data dari database.
     */
    if (
        is_array($editData) &&
        array_key_exists($field, $editData)
    ) {
        return e($editData[$field]);
    }


    return e($default);
}


/*
|--------------------------------------------------------------------------
| ID DATA YANG SEDANG DIEDIT
|--------------------------------------------------------------------------
*/

$editId = 0;

if (
    $isEdit &&
    is_array($editData) &&
    isset($editData['id'])
) {
    $editId = (int) $editData['id'];
}


/*
|--------------------------------------------------------------------------
| KODE ASET DEFAULT
| HANYA DIGUNAKAN SAAT TAMBAH
|--------------------------------------------------------------------------
*/

$kodeDefault =
    'AST-' .
    date('Y') .
    '-' .
    rand(100, 999);


/*
|--------------------------------------------------------------------------
| NILAI DEFAULT FORM
|--------------------------------------------------------------------------
*/

$kategoriValue = $isEdit
    ? ($editData['kategori_id'] ?? '')
    : '';

$lokasiValue = $isEdit
    ? ($editData['lokasi_id'] ?? '')
    : '';

$kondisiValue = $isEdit
    ? ($editData['kondisi'] ?? 'baik')
    : 'baik';

$statusAlokasiValue = $isEdit
    ? ($editData['status_alokasi'] ?? 'terpasang')
    : 'terpasang';

$kuantitasValue = $isEdit
    ? ($editData['kuantitas'] ?? 1)
    : 1;

$hargaValue = $isEdit
    ? ($editData['harga_perolehan'] ?? 0)
    : '';

$tanggalValue = $isEdit
    ? ($editData['tanggal_pengadaan'] ?? '')
    : date('Y-m-d');


/*
|--------------------------------------------------------------------------
| JIKA DATA TANGGAL KOSONG
|--------------------------------------------------------------------------
*/

if (empty($tanggalValue)) {
    $tanggalValue = date('Y-m-d');
}

?>

<!DOCTYPE html>

<html
    class="<?= $isLight ? 'light' : 'dark' ?>"
    lang="id"
>

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        <?= $isEdit
            ? 'AssetFlow - Edit Data Aset'
            : 'AssetFlow - Tambah Aset'
        ?>
    </title>


    <!-- GOOGLE FONTS -->

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap"
        rel="stylesheet"
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet"
    >


    <!-- TAILWIND -->

    <script src="https://cdn.tailwindcss.com"></script>

    <script>

        tailwind.config = {

            darkMode: "class",

            theme: {

                extend: {

                    colors: {

                        primary:
                            "<?= $isLight ? '#2563eb' : '#adc6ff' ?>",

                        "primary-container":
                            "<?= $isLight ? '#3b82f6' : '#4d8eff' ?>",

                        surface:
                            "<?= $isLight ? '#ffffff' : '#0e1321' ?>",

                        "surface-container":
                            "<?= $isLight ? '#f1f5f9' : '#1a1f2e' ?>",

                        "surface-container-high":
                            "<?= $isLight ? '#e2e8f0' : '#252a39' ?>",

                        "surface-container-low":
                            "<?= $isLight ? '#f8fafc' : '#161b2a' ?>",

                        "surface-container-lowest":
                            "<?= $isLight ? '#ffffff' : '#090e1c' ?>",

                        tertiary:
                            "<?= $isLight ? '#059669' : '#4edea3' ?>",

                        secondary:
                            "<?= $isLight ? '#7c3aed' : '#d0bcff' ?>",

                        error:
                            "<?= $isLight ? '#e11d48' : '#ffb4ab' ?>",

                        outline:
                            "<?= $isLight ? '#64748b' : '#8c909f' ?>"
                    },

                    fontFamily: {

                        sans: [
                            'Inter',
                            'sans-serif'
                        ],

                        display: [
                            'Plus Jakarta Sans',
                            'sans-serif'
                        ],

                        mono: [
                            'JetBrains Mono',
                            'monospace'
                        ]
                    }
                }
            }
        };

    </script>

</head>


<body
    class="
        <?= $isLight
            ? 'bg-gradient-to-br from-slate-50 via-slate-100 to-blue-50 text-slate-800'
            : 'bg-[#0a0f1d] text-[#dee2f6]'
        ?>
        font-sans
        min-h-screen
        relative
        overflow-x-hidden
    "
>


<!-- =========================================================
     AMBIENT GLOW
========================================================= -->

<div
    class="
        fixed
        inset-0
        pointer-events-none
        z-0
        overflow-hidden
    "
>

    <div
        class="
            absolute
            top-[-10%]
            left-[-10%]
            w-[50rem]
            h-[50rem]
            rounded-full
            <?= $isLight
                ? 'bg-blue-400/10'
                : 'bg-primary/10'
            ?>
            blur-[140px]
        "
    ></div>


    <div
        class="
            absolute
            top-[30%]
            right-[-15%]
            w-[45rem]
            h-[45rem]
            rounded-full
            <?= $isLight
                ? 'bg-indigo-300/15'
                : 'bg-secondary/10'
            ?>
            blur-[150px]
        "
    ></div>

</div>


<!-- =========================================================
     SIDEBAR
========================================================= -->

<?php
require __DIR__ . '/../layouts/sidebar.php';
?>


<!-- =========================================================
     CONTENT WRAPPER
========================================================= -->

<div
    class="
        pl-64
        flex
        flex-col
        min-h-screen
        relative
        z-10
    "
>


    <!-- TOPBAR -->

    <?php
    require __DIR__ . '/../layouts/topbar.php';
    ?>


    <!-- MAIN -->

    <main
        class="
            w-full
            pt-20
            px-8
            pb-12
            flex-1
        "
    >

        <div
            class="
                max-w-4xl
                mx-auto
                flex
                flex-col
                gap-6
            "
        >


            <!-- =================================================
                 HEADER
            ================================================== -->

            <div
                class="
                    flex
                    items-center
                    justify-between
                    p-6
                    rounded-2xl
                    <?= $isLight
                        ? 'bg-white/80 border border-slate-200/80 shadow-sm'
                        : 'bg-[#161b2a]/80 border border-white/10 shadow-[0_8px_32px_0_rgba(0,0,0,0.37)]'
                    ?>
                    backdrop-blur-2xl
                "
            >

                <div>

                    <nav
                        class="
                            flex
                            items-center
                            gap-2
                            text-xs
                            text-slate-400
                            mb-1
                        "
                    >

                        <a
                            href="?page=dashboard&theme=<?= urlencode($theme) ?>"
                            class="hover:text-blue-500"
                        >
                            Dashboard
                        </a>

                        <span
                            class="material-symbols-outlined text-[14px]"
                        >
                            chevron_right
                        </span>


                        <a
                            href="?page=data-aset&theme=<?= urlencode($theme) ?>"
                            class="hover:text-blue-500"
                        >
                            Data Aset
                        </a>

                        <span
                            class="material-symbols-outlined text-[14px]"
                        >
                            chevron_right
                        </span>


                        <span
                            class="text-blue-500 font-semibold"
                        >
                            <?= $isEdit
                                ? 'Edit Aset'
                                : 'Tambah Aset'
                            ?>
                        </span>

                    </nav>


                    <h1
                        class="
                            font-display
                            text-2xl
                            font-bold
                            <?= $isLight
                                ? 'text-slate-900'
                                : 'text-white'
                            ?>
                            tracking-tight
                        "
                    >

                        <?= $isEdit
                            ? 'Edit Data Aset'
                            : 'Registrasi Aset Baru'
                        ?>

                    </h1>


                    <p class="text-xs text-slate-400">

                        <?= $isEdit
                            ? 'Perbarui informasi aset yang sudah tersimpan di database Sarpras.'
                            : 'Tambahkan barang inventaris baru ke sistem database Sarpras sekolah.'
                        ?>

                    </p>

                </div>


                <!-- KEMBALI -->

                <a
                    href="?page=data-aset&theme=<?= urlencode($theme) ?>"
                    class="
                        inline-flex
                        items-center
                        gap-2
                        px-4
                        py-2
                        rounded-xl
                        <?= $isLight
                            ? 'bg-slate-100 text-slate-600 hover:bg-slate-200'
                            : 'bg-white/5 text-slate-300 hover:bg-white/10'
                        ?>
                        text-xs
                        font-semibold
                        transition-all
                    "
                >

                    <span
                        class="material-symbols-outlined text-[18px]"
                    >
                        arrow_back
                    </span>

                    <span>
                        Kembali ke Tabel
                    </span>

                </a>

            </div>


            <!-- =================================================
                 ERROR
            ================================================== -->

            <?php if (!empty($error)): ?>

                <div
                    class="
                        p-4
                        rounded-xl
                        bg-red-50
                        border
                        border-red-200
                        text-red-600
                        text-sm
                    "
                >

                    <div class="flex items-center gap-2">

                        <span
                            class="material-symbols-outlined"
                        >
                            error
                        </span>

                        <?= e($error) ?>

                    </div>

                </div>

            <?php endif; ?>


            <!-- =================================================
                 FORM CARD
            ================================================== -->

            <div
                class="
                    p-8
                    rounded-2xl
                    <?= $isLight
                        ? 'bg-white/80 border border-slate-200/80 shadow-sm'
                        : 'bg-[#161b2a]/80 border border-white/10 shadow-[0_8px_32px_0_rgba(0,0,0,0.37)]'
                    ?>
                    backdrop-blur-2xl
                "
            >


                <!-- FORM -->

                <form
                    action="?page=tambah-aset&theme=<?= urlencode($theme) ?><?= $isEdit ? '&edit_id=' . $editId : '' ?>"
                    method="POST"
                >


                    <!-- HIDDEN ID -->

                    <?php if ($isEdit): ?>

                        <input
                            type="hidden"
                            name="id"
                            value="<?= $editId ?>"
                        >

                    <?php endif; ?>


                    <div class="space-y-6">


                        <!-- =================================================
                             SECTION 1
                        ================================================== -->

                        <div>

                            <h3
                                class="
                                    text-sm
                                    font-bold
                                    uppercase
                                    tracking-wider
                                    text-blue-500
                                    mb-4
                                    flex
                                    items-center
                                    gap-2
                                "
                            >

                                <span
                                    class="material-symbols-outlined text-[18px]"
                                >
                                    info
                                </span>

                                Identitas & Kodefikasi Barang

                            </h3>


                            <div
                                class="
                                    grid
                                    grid-cols-1
                                    md:grid-cols-2
                                    gap-4
                                "
                            >


                                <!-- KODE ASET -->

                                <div>

                                    <label
                                        class="
                                            block
                                            text-xs
                                            font-semibold
                                            mb-1
                                            text-slate-400
                                        "
                                    >
                                        Kode Aset / Barcode BMN *
                                    </label>


                                    <input
                                        type="text"
                                        name="kode_aset"
                                        value="<?= oldValue(
                                            'kode_aset',
                                            $kodeDefault
                                        ) ?>"
                                        required
                                        class="
                                            w-full
                                            px-3.5
                                            py-2.5
                                            rounded-xl
                                            font-mono
                                            text-xs
                                            <?= $isLight
                                                ? 'bg-slate-100 border border-slate-200 text-slate-800'
                                                : 'bg-white/5 border border-white/10 text-white'
                                            ?>
                                            focus:outline-none
                                            focus:ring-2
                                            focus:ring-blue-500
                                        "
                                    >

                                </div>


                                <!-- NOMOR SERI -->

                                <div>

                                    <label
                                        class="
                                            block
                                            text-xs
                                            font-semibold
                                            mb-1
                                            text-slate-400
                                        "
                                    >
                                        Nomor Seri Pabrik (Serial Number)
                                    </label>


                                    <input
                                        type="text"
                                        name="nomor_seri"
                                        value="<?= oldValue('nomor_seri') ?>"
                                        placeholder="Contoh: SN: C02FP231Q05D"
                                        class="
                                            w-full
                                            px-3.5
                                            py-2.5
                                            rounded-xl
                                            font-mono
                                            text-xs
                                            <?= $isLight
                                                ? 'bg-slate-100 border border-slate-200 text-slate-800'
                                                : 'bg-white/5 border border-white/10 text-white'
                                            ?>
                                            focus:outline-none
                                            focus:ring-2
                                            focus:ring-blue-500
                                        "
                                    >

                                </div>


                                <!-- NAMA ASET -->

                                <div class="md:col-span-2">

                                    <label
                                        class="
                                            block
                                            text-xs
                                            font-semibold
                                            mb-1
                                            text-slate-400
                                        "
                                    >
                                        Nama Perangkat / Aset *
                                    </label>


                                    <input
                                        type="text"
                                        name="nama_aset"
                                        value="<?= oldValue('nama_aset') ?>"
                                        placeholder="Contoh: Apple MacBook Air M3 15 Inch"
                                        required
                                        class="
                                            w-full
                                            px-3.5
                                            py-2.5
                                            rounded-xl
                                            text-xs
                                            <?= $isLight
                                                ? 'bg-slate-100 border border-slate-200 text-slate-800'
                                                : 'bg-white/5 border border-white/10 text-white'
                                            ?>
                                            focus:outline-none
                                            focus:ring-2
                                            focus:ring-blue-500
                                        "
                                    >

                                </div>


                                <!-- SPESIFIKASI -->

                                <div class="md:col-span-2">

                                    <label
                                        class="
                                            block
                                            text-xs
                                            font-semibold
                                            mb-1
                                            text-slate-400
                                        "
                                    >
                                        Deskripsi Spesifikasi Teknis
                                    </label>


                                    <textarea
                                        name="spesifikasi"
                                        rows="3"
                                        placeholder="Contoh: Chipset Apple M3 8-core CPU / 10-core GPU, 16GB Unified Memory, 512GB SSD Storage..."
                                        class="
                                            w-full
                                            px-3.5
                                            py-2.5
                                            rounded-xl
                                            text-xs
                                            <?= $isLight
                                                ? 'bg-slate-100 border border-slate-200 text-slate-800'
                                                : 'bg-white/5 border border-white/10 text-white'
                                            ?>
                                            focus:outline-none
                                            focus:ring-2
                                            focus:ring-blue-500
                                        "
                                    ><?= oldValue('spesifikasi') ?></textarea>

                                </div>

                            </div>

                        </div>


                        <hr
                            class="<?= $isLight
                                ? 'border-slate-100'
                                : 'border-white/5'
                            ?>"
                        >


                        <!-- =================================================
                             SECTION 2
                        ================================================== -->

                        <div>

                            <h3
                                class="
                                    text-sm
                                    font-bold
                                    uppercase
                                    tracking-wider
                                    text-blue-500
                                    mb-4
                                    flex
                                    items-center
                                    gap-2
                                "
                            >

                                <span
                                    class="material-symbols-outlined text-[18px]"
                                >
                                    location_on
                                </span>

                                Klasifikasi & Penempatan

                            </h3>


                            <div
                                class="
                                    grid
                                    grid-cols-1
                                    md:grid-cols-2
                                    gap-4
                                "
                            >


                                <!-- KATEGORI -->

                                <div>

                                    <label
                                        class="
                                            block
                                            text-xs
                                            font-semibold
                                            mb-1
                                            text-slate-400
                                        "
                                    >
                                        Kategori Sarpras *
                                    </label>


                                    <select
                                        name="kategori_id"
                                        required
                                        class="
                                            w-full
                                            px-3.5
                                            py-2.5
                                            rounded-xl
                                            text-xs
                                            <?= $isLight
                                                ? 'bg-slate-100 border border-slate-200 text-slate-800'
                                                : 'bg-slate-900 border border-white/10 text-white'
                                            ?>
                                            focus:outline-none
                                        "
                                    >

                                        <option value="">
                                            -- Pilih Kategori --
                                        </option>


                                        <option
                                            value="1"
                                            <?= (string)$kategoriValue === '1'
                                                ? 'selected'
                                                : ''
                                            ?>
                                        >
                                            Komputer & PC Lab
                                        </option>


                                        <option
                                            value="2"
                                            <?= (string)$kategoriValue === '2'
                                                ? 'selected'
                                                : ''
                                            ?>
                                        >
                                            Jaringan & Server
                                        </option>


                                        <option
                                            value="3"
                                            <?= (string)$kategoriValue === '3'
                                                ? 'selected'
                                                : ''
                                            ?>
                                        >
                                            Audio Visual & Proyektor
                                        </option>


                                        <option
                                            value="4"
                                            <?= (string)$kategoriValue === '4'
                                                ? 'selected'
                                                : ''
                                            ?>
                                        >
                                            Tata Udara (AC)
                                        </option>


                                        <option
                                            value="5"
                                            <?= (string)$kategoriValue === '5'
                                                ? 'selected'
                                                : ''
                                            ?>
                                        >
                                            Cetak & Scan (Printer)
                                        </option>


                                        <option
                                            value="6"
                                            <?= (string)$kategoriValue === '6'
                                                ? 'selected'
                                                : ''
                                            ?>
                                        >
                                            Perabot & Mebel Lab
                                        </option>


                                        <option
                                            value="7"
                                            <?= (string)$kategoriValue === '7'
                                                ? 'selected'
                                                : ''
                                            ?>
                                        >
                                            Alat Praktikum Sains
                                        </option>

                                    </select>

                                </div>


                                <!-- =================================================
                                     LOKASI
                                     SEKARANG DINAMIS DARI DATABASE
                                ================================================== -->

                                <div>

                                    <label
                                        class="
                                            block
                                            text-xs
                                            font-semibold
                                            mb-1
                                            text-slate-400
                                        "
                                    >
                                        Ruangan & Lokasi Penempatan *
                                    </label>


                                    <select
                                        name="lokasi_id"
                                        required
                                        class="
                                            w-full
                                            px-3.5
                                            py-2.5
                                            rounded-xl
                                            text-xs
                                            <?= $isLight
                                                ? 'bg-slate-100 border border-slate-200 text-slate-800'
                                                : 'bg-slate-900 border border-white/10 text-white'
                                            ?>
                                            focus:outline-none
                                        "
                                    >

                                        <option value="">
                                            -- Pilih Lokasi --
                                        </option>


                                        <?php if (!empty($lokasiList)): ?>

                                            <?php foreach ($lokasiList as $lokasi): ?>

                                                <option
                                                    value="<?= (int)$lokasi['id'] ?>"
                                                    <?= (string)$lokasiValue === (string)$lokasi['id']
                                                        ? 'selected'
                                                        : ''
                                                    ?>
                                                >

                                                    <?= e($lokasi['nama_ruang'] ?? '-') ?>

                                                    (<?= e($lokasi['gedung'] ?? '-') ?>

                                                    <?= e($lokasi['lantai'] ?? '-') ?>)

                                                </option>

                                            <?php endforeach; ?>

                                        <?php else: ?>

                                            <option
                                                value=""
                                                disabled
                                            >
                                                Belum ada data lokasi
                                            </option>

                                        <?php endif; ?>

                                    </select>

                                </div>


                                <!-- KONDISI -->

                                <div>

                                    <label
                                        class="
                                            block
                                            text-xs
                                            font-semibold
                                            mb-1
                                            text-slate-400
                                        "
                                    >
                                        Status Kondisi Fisik
                                    </label>


                                    <select
                                        name="kondisi"
                                        class="
                                            w-full
                                            px-3.5
                                            py-2.5
                                            rounded-xl
                                            text-xs
                                            <?= $isLight
                                                ? 'bg-slate-100 border border-slate-200 text-slate-800'
                                                : 'bg-slate-900 border border-white/10 text-white'
                                            ?>
                                            focus:outline-none
                                        "
                                    >

                                        <option
                                            value="baik"
                                            <?= (string)$kondisiValue === 'baik'
                                                ? 'selected'
                                                : ''
                                            ?>
                                        >
                                            Kondisi Prima / Baik (Siap Pakai)
                                        </option>


                                        <option
                                            value="servis"
                                            <?= (string)$kondisiValue === 'servis'
                                                ? 'selected'
                                                : ''
                                            ?>
                                        >
                                            Sedang Servis / Pemeliharaan
                                        </option>


                                        <option
                                            value="inspeksi"
                                            <?= (string)$kondisiValue === 'inspeksi'
                                                ? 'selected'
                                                : ''
                                            ?>
                                        >
                                            Perlu Pengecekan
                                        </option>


                                        <option
                                            value="rusak_ringan"
                                            <?= (string)$kondisiValue === 'rusak_ringan'
                                                ? 'selected'
                                                : ''
                                            ?>
                                        >
                                            Rusak Ringan
                                        </option>


                                        <option
                                            value="rusak_berat"
                                            <?= (string)$kondisiValue === 'rusak_berat'
                                                ? 'selected'
                                                : ''
                                            ?>
                                        >
                                            Rusak Berat / Afkir
                                        </option>

                                    </select>

                                </div>


                                <!-- STATUS ALOKASI -->

                                <div>

                                    <label
                                        class="
                                            block
                                            text-xs
                                            font-semibold
                                            mb-1
                                            text-slate-400
                                        "
                                    >
                                        Status Alokasi Penggunaan
                                    </label>


                                    <select
                                        name="status_alokasi"
                                        class="
                                            w-full
                                            px-3.5
                                            py-2.5
                                            rounded-xl
                                            text-xs
                                            <?= $isLight
                                                ? 'bg-slate-100 border border-slate-200 text-slate-800'
                                                : 'bg-slate-900 border border-white/10 text-white'
                                            ?>
                                            focus:outline-none
                                        "
                                    >

                                        <option
                                            value="terpasang"
                                            <?= (string)$statusAlokasiValue === 'terpasang'
                                                ? 'selected'
                                                : ''
                                            ?>
                                        >
                                            Tetap / Terpasang di Ruang
                                        </option>


                                        <option
                                            value="dipinjam"
                                            <?= (string)$statusAlokasiValue === 'dipinjam'
                                                ? 'selected'
                                                : ''
                                            ?>
                                        >
                                            Sedang Dipinjam Siswa/Guru
                                        </option>


                                        <option
                                            value="tersedia"
                                            <?= (string)$statusAlokasiValue === 'tersedia'
                                                ? 'selected'
                                                : ''
                                            ?>
                                        >
                                            Cadangan Tersimpan di Gudang
                                        </option>

                                    </select>

                                </div>

                            </div>

                        </div>


                        <hr
                            class="<?= $isLight
                                ? 'border-slate-100'
                                : 'border-white/5'
                            ?>"
                        >


                        <!-- =================================================
                             SECTION 3
                        ================================================== -->

                        <div>

                            <h3
                                class="
                                    text-sm
                                    font-bold
                                    uppercase
                                    tracking-wider
                                    text-blue-500
                                    mb-4
                                    flex
                                    items-center
                                    gap-2
                                "
                            >

                                <span
                                    class="material-symbols-outlined text-[18px]"
                                >
                                    payments
                                </span>

                                Finansial & Pengadaan

                            </h3>


                            <div
                                class="
                                    grid
                                    grid-cols-1
                                    md:grid-cols-3
                                    gap-4
                                "
                            >


                                <!-- KUANTITAS -->

                                <div>

                                    <label
                                        class="
                                            block
                                            text-xs
                                            font-semibold
                                            mb-1
                                            text-slate-400
                                        "
                                    >
                                        Kuantitas Unit *
                                    </label>


                                    <input
                                        type="number"
                                        name="kuantitas"
                                        value="<?= oldValue(
                                            'kuantitas',
                                            1
                                        ) ?>"
                                        min="1"
                                        required
                                        class="
                                            w-full
                                            px-3.5
                                            py-2.5
                                            rounded-xl
                                            text-xs
                                            <?= $isLight
                                                ? 'bg-slate-100 border border-slate-200 text-slate-800'
                                                : 'bg-white/5 border border-white/10 text-white'
                                            ?>
                                            focus:outline-none
                                            focus:ring-2
                                            focus:ring-blue-500
                                        "
                                    >

                                </div>


                                <!-- HARGA -->

                                <div>

                                    <label
                                        class="
                                            block
                                            text-xs
                                            font-semibold
                                            mb-1
                                            text-slate-400
                                        "
                                    >
                                        Harga Perolehan Satuan (Rp)
                                    </label>


                                    <input
                                        type="number"
                                        name="harga_perolehan"
                                        value="<?= oldValue(
                                            'harga_perolehan'
                                        ) ?>"
                                        placeholder="Contoh: 18500000"
                                        min="0"
                                        step="0.01"
                                        class="
                                            w-full
                                            px-3.5
                                            py-2.5
                                            rounded-xl
                                            text-xs
                                            <?= $isLight
                                                ? 'bg-slate-100 border border-slate-200 text-slate-800'
                                                : 'bg-white/5 border border-white/10 text-white'
                                            ?>
                                            focus:outline-none
                                            focus:ring-2
                                            focus:ring-blue-500
                                        "
                                    >

                                </div>


                                <!-- TANGGAL -->

                                <div>

                                    <label
                                        class="
                                            block
                                            text-xs
                                            font-semibold
                                            mb-1
                                            text-slate-400
                                        "
                                    >
                                        Tanggal Pengadaan
                                    </label>


                                    <input
                                        type="date"
                                        name="tanggal_pengadaan"
                                        value="<?= e($tanggalValue) ?>"
                                        class="
                                            w-full
                                            px-3.5
                                            py-2.5
                                            rounded-xl
                                            text-xs
                                            <?= $isLight
                                                ? 'bg-slate-100 border border-slate-200 text-slate-800'
                                                : 'bg-slate-900 border border-white/10 text-white'
                                            ?>
                                            focus:outline-none
                                            focus:ring-2
                                            focus:ring-blue-500
                                        "
                                    >

                                </div>

                            </div>

                        </div>


                        <!-- =================================================
                             BUTTON
                        ================================================== -->

                        <div
                            class="
                                flex
                                items-center
                                justify-end
                                gap-3
                                pt-4
                                border-t
                                <?= $isLight
                                    ? 'border-slate-100'
                                    : 'border-white/5'
                                ?>
                            "
                        >

                            <!-- BATAL -->

                            <a
                                href="?page=data-aset&theme=<?= urlencode($theme) ?>"
                                class="
                                    px-5
                                    py-2.5
                                    rounded-xl
                                    <?= $isLight
                                        ? 'bg-slate-100 text-slate-700 hover:bg-slate-200'
                                        : 'bg-white/5 text-slate-300 hover:bg-white/10'
                                    ?>
                                    text-xs
                                    font-semibold
                                    transition-all
                                "
                            >
                                Batal
                            </a>


                            <!-- SIMPAN -->

                            <button
                                type="submit"
                                class="
                                    px-6
                                    py-2.5
                                    rounded-xl
                                    bg-gradient-to-r
                                    from-blue-600
                                    to-indigo-600
                                    hover:from-blue-700
                                    hover:to-indigo-700
                                    text-white
                                    text-xs
                                    font-semibold
                                    shadow-lg
                                    shadow-blue-500/30
                                    transition-all
                                    hover:scale-[1.01]
                                "
                            >

                                <span
                                    class="
                                        inline-flex
                                        items-center
                                        gap-2
                                    "
                                >

                                    <span
                                        class="material-symbols-outlined text-[18px]"
                                    >
                                        <?= $isEdit
                                            ? 'save'
                                            : 'add_circle'
                                        ?>
                                    </span>


                                    <?= $isEdit
                                        ? 'Simpan Perubahan'
                                        : 'Simpan Data Aset'
                                    ?>

                                </span>

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </main>

</div>

</body>

</html>