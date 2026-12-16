<?php

$currentPage = 'data-aset';

$theme = $theme ?? 'dark';
$isLight = ($theme === 'light');

$assets = $assets ?? [];

$stats = $stats ?? [
    'total_unit' => 0,
    'kondisi_baik' => 0,
    'kondisi_pemeliharaan' => 0,
    'kondisi_rusak' => 0,
    'persen_baik' => 0,
    'persen_pemeliharaan' => 0,
    'persen_rusak' => 0,
    'estimasi_nilai' => 0
];

$search = $search ?? '';
$kategori = $kategori ?? '';
$kondisi = $kondisi ?? '';
$lokasi = $lokasi ?? '';

/*
|--------------------------------------------------------------------------
| Helper
|--------------------------------------------------------------------------
*/

if (!function_exists('e')) {
    function e($value)
    {
        return htmlspecialchars(
            (string)($value ?? ''),
            ENT_QUOTES,
            'UTF-8'
        );
    }
}

if (!function_exists('formatRupiah')) {
    function formatRupiah($nilai)
    {
        return 'Rp ' . number_format(
            (float)$nilai,
            0,
            ',',
            '.'
        );
    }
}

if (!function_exists('formatTanggal')) {
    function formatTanggal($tanggal)
    {
        if (empty($tanggal)) {
            return 'Belum diinspeksi';
        }

        $timestamp = strtotime($tanggal);

        if (!$timestamp) {
            return 'Belum diinspeksi';
        }

        return date('d-m-Y H:i', $timestamp);
    }
}

/*
|--------------------------------------------------------------------------
| Pagination
|--------------------------------------------------------------------------
*/

$perPage = 10;

$currentPageNumber = isset($_GET['p'])
    ? max(1, (int)$_GET['p'])
    : 1;

$totalData = count($assets);

$totalPages = max(
    1,
    (int)ceil($totalData / $perPage)
);

if ($currentPageNumber > $totalPages) {
    $currentPageNumber = $totalPages;
}

$offset = ($currentPageNumber - 1) * $perPage;

$displayAssets = array_slice(
    $assets,
    $offset,
    $perPage
);

/*
|--------------------------------------------------------------------------
| URL Pagination
|--------------------------------------------------------------------------
*/

$queryParams = $_GET;

$queryParams['page'] = 'data-aset';
$queryParams['theme'] = $theme;

function paginationUrl($pageNumber, $queryParams)
{
    $queryParams['p'] = $pageNumber;

    return '?' . http_build_query($queryParams);
}

?>

<!DOCTYPE html>
<html
    lang="id"
    class="<?= $isLight ? 'light' : 'dark' ?>"
>

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        AssetFlow - Data Aset Sarpras
    </title>

    <!-- Font -->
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

    <!-- Material Symbols -->
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet"
    >

    <!-- Tailwind -->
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
                            "<?= $isLight ? '#e11d48' : '#ffb4ab' ?>"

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
        overflow-x-hidden
    "
>


<!-- =========================================================
     BACKGROUND GLOW
========================================================= -->

<div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">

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
     MAIN
========================================================= -->

<div class="pl-64 flex flex-col min-h-screen relative z-10">


    <!-- =====================================================
         TOPBAR
    ====================================================== -->

    <?php
    require __DIR__ . '/../layouts/topbar.php';
    ?>


    <!-- =====================================================
         CONTENT
    ====================================================== -->

    <main class="w-full pt-20 px-8 pb-12 flex-1">

        <div class="flex flex-col gap-6">


            <!-- =================================================
                 HEADER
            ================================================== -->

            <div
                class="
                    flex
                    flex-col
                    xl:flex-row
                    xl:items-center
                    justify-between
                    gap-4
                    p-6
                    rounded-2xl

                    <?= $isLight
                        ? 'bg-white/80 border border-slate-200/80 shadow-sm'
                        : 'bg-[#161b2a]/80 border border-white/10 shadow-[0_8px_32px_rgba(0,0,0,0.37)]'
                    ?>

                    backdrop-blur-2xl
                "
            >

                <div class="space-y-2">

                    <nav
                        class="
                            flex
                            items-center
                            gap-2
                            text-xs
                            text-slate-400
                        "
                    >

                        <a
                            href="?page=dashboard&theme=<?= urlencode($theme) ?>"
                            class="hover:text-blue-500"
                        >
                            Portal Sarpras
                        </a>

                        <span class="material-symbols-outlined text-[14px]">
                            chevron_right
                        </span>

                        <span>
                            Inventarisasi
                        </span>

                        <span class="material-symbols-outlined text-[14px]">
                            chevron_right
                        </span>

                        <span class="text-blue-500 font-semibold">
                            Data Aset
                        </span>

                    </nav>


                    <div class="flex flex-wrap items-center gap-3">

                        <h1
                            class="
                                font-display
                                text-2xl
                                md:text-3xl
                                font-bold
                                <?= $isLight
                                    ? 'text-slate-900'
                                    : 'text-white'
                                ?>
                            "
                        >
                            Manajemen Data Aset Sekolah
                        </h1>


                        <span
                            class="
                                px-3
                                py-1
                                rounded-full
                                <?= $isLight
                                    ? 'bg-blue-50 text-blue-700 border border-blue-200'
                                    : 'bg-blue-500/10 text-blue-400 border border-blue-500/30'
                                ?>
                                text-xs
                                font-semibold
                            "
                        >

                            <span
                                class="
                                    inline-block
                                    w-1.5
                                    h-1.5
                                    rounded-full
                                    bg-blue-500
                                    animate-pulse
                                    mr-1
                                "
                            ></span>

                            <?= number_format(
                                (int)$stats['total_unit']
                            ) ?>

                            Total Inventaris

                        </span>

                    </div>


                    <p
                        class="
                            text-sm
                            <?= $isLight
                                ? 'text-slate-500'
                                : 'text-slate-400'
                            ?>
                        "
                    >
                        Kelola dan pantau data sarana prasarana sekolah
                        secara terpadu.
                    </p>

                </div>


                <!-- ACTION HEADER -->

                <div class="flex items-center gap-2">

                    <button
                        type="button"
                        onclick="window.print()"
                        class="
                            inline-flex
                            items-center
                            gap-2
                            px-4
                            py-2.5
                            rounded-xl

                            <?= $isLight
                                ? 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-50'
                                : 'bg-white/5 border border-white/10 text-slate-200 hover:bg-white/10'
                            ?>

                            text-xs
                            font-semibold
                        "
                    >

                        <span class="material-symbols-outlined text-[18px]">
                            print
                        </span>

                        Cetak

                    </button>


                    <a
                        href="?page=tambah-aset&theme=<?= urlencode($theme) ?>"
                        class="
                            inline-flex
                            items-center
                            gap-2
                            px-5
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
                        "
                    >

                        <span class="material-symbols-outlined text-[20px]">
                            add_circle
                        </span>

                        Tambah Aset Baru

                    </a>

                </div>

            </div>


            <!-- =================================================
                 STATISTICS
            ================================================== -->

            <div
                class="
                    grid
                    grid-cols-1
                    sm:grid-cols-2
                    lg:grid-cols-4
                    gap-4
                "
            >

                <!-- TOTAL -->

                <div
                    class="
                        p-5
                        rounded-2xl
                        <?= $isLight
                            ? 'bg-white/80 border border-slate-200/80 shadow-sm'
                            : 'bg-[#161b2a]/80 border border-white/10'
                        ?>
                    "
                >

                    <div class="flex items-center justify-between">

                        <span class="text-xs font-semibold text-slate-400">
                            Total Inventaris
                        </span>

                        <span
                            class="
                                material-symbols-outlined
                                text-blue-500
                            "
                        >
                            inventory_2
                        </span>

                    </div>

                    <div class="mt-4">

                        <span
                            class="
                                text-3xl
                                font-extrabold
                                <?= $isLight
                                    ? 'text-slate-900'
                                    : 'text-white'
                                ?>
                            "
                        >
                            <?= number_format(
                                (int)$stats['total_unit']
                            ) ?>
                        </span>

                        <span class="text-xs text-slate-400">
                            Unit
                        </span>

                    </div>

                    <div
                        class="
                            mt-3
                            pt-3
                            border-t
                            <?= $isLight
                                ? 'border-slate-100'
                                : 'border-white/5'
                            ?>
                        "
                    >

                        <span class="text-xs text-slate-400">
                            Estimasi Nilai
                        </span>

                        <div class="text-sm font-bold text-blue-500 mt-1">

                            <?= formatRupiah(
                                $stats['estimasi_nilai']
                            ) ?>

                        </div>

                    </div>

                </div>


                <!-- BAIK -->

                <div
                    class="
                        p-5
                        rounded-2xl
                        <?= $isLight
                            ? 'bg-white/80 border border-slate-200/80 shadow-sm'
                            : 'bg-[#161b2a]/80 border border-white/10'
                        ?>
                    "
                >

                    <div class="flex items-center justify-between">

                        <span class="text-xs font-semibold text-slate-400">
                            Kondisi Baik
                        </span>

                        <span
                            class="
                                material-symbols-outlined
                                text-emerald-500
                            "
                        >
                            verified
                        </span>

                    </div>

                    <div class="mt-4">

                        <span class="text-3xl font-extrabold text-emerald-500">

                            <?= number_format(
                                (int)$stats['kondisi_baik']
                            ) ?>

                        </span>

                        <span class="text-xs text-emerald-500">

                            <?= $stats['persen_baik'] ?>%

                        </span>

                    </div>

                    <p class="text-xs text-slate-400 mt-2">
                        Siap digunakan
                    </p>

                </div>


                <!-- PEMELIHARAAN -->

                <div
                    class="
                        p-5
                        rounded-2xl
                        <?= $isLight
                            ? 'bg-white/80 border border-slate-200/80 shadow-sm'
                            : 'bg-[#161b2a]/80 border border-white/10'
                        ?>
                    "
                >

                    <div class="flex items-center justify-between">

                        <span class="text-xs font-semibold text-slate-400">
                            Perlu Pemeliharaan
                        </span>

                        <span
                            class="
                                material-symbols-outlined
                                text-indigo-500
                            "
                        >
                            build
                        </span>

                    </div>

                    <div class="mt-4">

                        <span class="text-3xl font-extrabold text-indigo-500">

                            <?= number_format(
                                (int)$stats['kondisi_pemeliharaan']
                            ) ?>

                        </span>

                        <span class="text-xs text-indigo-500">

                            <?= $stats['persen_pemeliharaan'] ?>%

                        </span>

                    </div>

                    <p class="text-xs text-slate-400 mt-2">
                        Membutuhkan tindakan
                    </p>

                </div>


                <!-- RUSAK -->

                <div
                    class="
                        p-5
                        rounded-2xl
                        <?= $isLight
                            ? 'bg-white/80 border border-slate-200/80 shadow-sm'
                            : 'bg-[#161b2a]/80 border border-white/10'
                        ?>
                    "
                >

                    <div class="flex items-center justify-between">

                        <span class="text-xs font-semibold text-slate-400">
                            Rusak / Afkir
                        </span>

                        <span
                            class="
                                material-symbols-outlined
                                text-rose-500
                            "
                        >
                            warning
                        </span>

                    </div>

                    <div class="mt-4">

                        <span class="text-3xl font-extrabold text-rose-500">

                            <?= number_format(
                                (int)$stats['kondisi_rusak']
                            ) ?>

                        </span>

                        <span class="text-xs text-rose-500">

                            <?= $stats['persen_rusak'] ?>%

                        </span>

                    </div>

                    <p class="text-xs text-slate-400 mt-2">
                        Perlu pemeriksaan
                    </p>

                </div>

            </div>


            <!-- =================================================
                 FILTER
            ================================================== -->

            <form
                method="GET"
                action=""
                class="
                    p-5
                    rounded-2xl
                    <?= $isLight
                        ? 'bg-white/80 border border-slate-200/80 shadow-sm'
                        : 'bg-[#161b2a]/80 border border-white/10'
                    ?>
                    backdrop-blur-xl
                "
            >

                <input
                    type="hidden"
                    name="page"
                    value="data-aset"
                >

                <input
                    type="hidden"
                    name="theme"
                    value="<?= e($theme) ?>"
                >


                <div class="flex flex-col lg:flex-row gap-3">

                    <!-- SEARCH -->

                    <div class="relative flex-1">

                        <span
                            class="
                                material-symbols-outlined
                                absolute
                                left-3
                                top-1/2
                                -translate-y-1/2
                                text-slate-400
                            "
                        >
                            search
                        </span>

                        <input
                            type="text"
                            name="search"
                            value="<?= e($search) ?>"
                            placeholder="Cari kode, nomor seri, nama aset, atau PIC..."
                            class="
                                w-full
                                pl-10
                                pr-4
                                py-2.5
                                rounded-xl

                                <?= $isLight
                                    ? 'bg-slate-100 border border-slate-200 text-slate-800'
                                    : 'bg-white/5 border border-white/10 text-white placeholder:text-slate-500'
                                ?>

                                text-sm
                                focus:outline-none
                                focus:ring-2
                                focus:ring-blue-500/30
                            "
                        >

                    </div>


                    <!-- KATEGORI -->

                    <select
                        name="kategori"
                        class="
                            px-3
                            py-2.5
                            rounded-xl
                            text-xs

                            <?= $isLight
                                ? 'bg-white border border-slate-200 text-slate-700'
                                : 'bg-[#090e1c] border border-white/10 text-slate-200'
                            ?>
                        "
                    >

                        <option value="">
                            Semua Kategori
                        </option>

                        <option
                            value="komputer"
                            <?= $kategori === 'komputer'
                                ? 'selected'
                                : ''
                            ?>
                        >
                            Komputer & PC
                        </option>

                        <option
                            value="networking"
                            <?= $kategori === 'networking'
                                ? 'selected'
                                : ''
                            ?>
                        >
                            Jaringan
                        </option>

                        <option
                            value="audiovisual"
                            <?= $kategori === 'audiovisual'
                                ? 'selected'
                                : ''
                            ?>
                        >
                            Audio Visual
                        </option>

                        <option
                            value="tataudara"
                            <?= $kategori === 'tataudara'
                                ? 'selected'
                                : ''
                            ?>
                        >
                            Tata Udara
                        </option>

                        <option
                            value="cetak"
                            <?= $kategori === 'cetak'
                                ? 'selected'
                                : ''
                            ?>
                        >
                            Cetak & Scan
                        </option>

                    </select>


                    <!-- KONDISI -->

                    <select
                        name="kondisi"
                        class="
                            px-3
                            py-2.5
                            rounded-xl
                            text-xs

                            <?= $isLight
                                ? 'bg-white border border-slate-200 text-slate-700'
                                : 'bg-[#090e1c] border border-white/10 text-slate-200'
                            ?>
                        "
                    >

                        <option value="">
                            Semua Kondisi
                        </option>

                        <option
                            value="baik"
                            <?= $kondisi === 'baik'
                                ? 'selected'
                                : ''
                            ?>
                        >
                            Baik
                        </option>

                        <option
                            value="servis"
                            <?= $kondisi === 'servis'
                                ? 'selected'
                                : ''
                            ?>
                        >
                            Sedang Diservis
                        </option>

                        <option
                            value="inspeksi"
                            <?= $kondisi === 'inspeksi'
                                ? 'selected'
                                : ''
                            ?>
                        >
                            Perlu Pengecekan
                        </option>

                        <option
                            value="rusak_ringan"
                            <?= $kondisi === 'rusak_ringan'
                                ? 'selected'
                                : ''
                            ?>
                        >
                            Rusak Ringan
                        </option>

                        <option
                            value="rusak_berat"
                            <?= $kondisi === 'rusak_berat'
                                ? 'selected'
                                : ''
                            ?>
                        >
                            Rusak Berat
                        </option>

                    </select>


                    <!-- LOKASI -->

                    <select
                        name="lokasi"
                        class="
                            px-3
                            py-2.5
                            rounded-xl
                            text-xs

                            <?= $isLight
                                ? 'bg-white border border-slate-200 text-slate-700'
                                : 'bg-[#090e1c] border border-white/10 text-slate-200'
                            ?>
                        "
                    >

                        <option value="">
                            Semua Lokasi
                        </option>

                        <option
                            value="LAB-KOM-1"
                            <?= $lokasi === 'LAB-KOM-1'
                                ? 'selected'
                                : ''
                            ?>
                        >
                            Lab Komputer 1
                        </option>

                        <option
                            value="LAB-RPL"
                            <?= $lokasi === 'LAB-RPL'
                                ? 'selected'
                                : ''
                            ?>
                        >
                            Lab RPL
                        </option>

                        <option
                            value="SRV-NOC"
                            <?= $lokasi === 'SRV-NOC'
                                ? 'selected'
                                : ''
                            ?>
                        >
                            Ruang Server NOC
                        </option>

                        <option
                            value="R-MULTIMEDIA"
                            <?= $lokasi === 'R-MULTIMEDIA'
                                ? 'selected'
                                : ''
                            ?>
                        >
                            Ruang Multimedia
                        </option>

                        <option
                            value="R-TU"
                            <?= $lokasi === 'R-TU'
                                ? 'selected'
                                : ''
                            ?>
                        >
                            Ruang Tata Usaha
                        </option>

                    </select>


                    <!-- FILTER -->

                    <button
                        type="submit"
                        class="
                            px-4
                            py-2.5
                            rounded-xl
                            bg-blue-600
                            hover:bg-blue-700
                            text-white
                            text-xs
                            font-semibold
                            inline-flex
                            items-center
                            justify-center
                            gap-1.5
                        "
                    >

                        <span class="material-symbols-outlined text-[17px]">
                            filter_alt
                        </span>

                        Filter

                    </button>


                    <!-- RESET -->

                    <a
                        href="?page=data-aset&theme=<?= urlencode($theme) ?>"
                        class="
                            w-10
                            h-10
                            rounded-xl
                            flex
                            items-center
                            justify-center

                            <?= $isLight
                                ? 'bg-slate-100 text-slate-500 hover:bg-slate-200'
                                : 'bg-white/5 text-slate-400 hover:bg-white/10'
                            ?>
                        "
                        title="Reset Filter"
                    >

                        <span class="material-symbols-outlined">
                            restart_alt
                        </span>

                    </a>

                </div>

            </form>


            <!-- =================================================
                 TABLE
            ================================================== -->

            <div
                class="
                    rounded-2xl
                    <?= $isLight
                        ? 'bg-white/80 border border-slate-200/80 shadow-sm'
                        : 'bg-[#161b2a]/80 border border-white/10'
                    ?>
                    backdrop-blur-xl
                    overflow-hidden
                "
            >

                <div class="overflow-x-auto">

                    <table class="w-full text-left border-collapse">

                        <thead>

                            <tr
                                class="
                                    <?= $isLight
                                        ? 'bg-slate-50 border-b border-slate-200 text-slate-500'
                                        : 'bg-white/[0.03] border-b border-white/10 text-slate-400'
                                    ?>

                                    text-xs
                                    font-mono
                                    uppercase
                                "
                            >

                                <th class="py-3.5 px-4 w-12 text-center">

                                    <input
                                        type="checkbox"
                                        id="selectAllCheckbox"
                                        class="w-4 h-4 accent-blue-600 cursor-pointer"
                                    >

                                </th>

                                <th class="py-3.5 px-4">
                                    Kode Aset
                                </th>

                                <th class="py-3.5 px-4 min-w-[250px]">
                                    Nama Aset
                                </th>

                                <th class="py-3.5 px-4">
                                    Kategori
                                </th>

                                <th class="py-3.5 px-4 min-w-[200px]">
                                    Lokasi
                                </th>

                                <th class="py-3.5 px-4">
                                    Kondisi
                                </th>

                                <th class="py-3.5 px-4 text-center">
                                    Kuantitas
                                </th>

                                <th class="py-3.5 px-4">
                                    Terakhir Diinspeksi
                                </th>

                                <th class="py-3.5 px-4 text-right">
                                    Aksi
                                </th>

                            </tr>

                        </thead>


                        <tbody
                            class="
                                divide-y
                                <?= $isLight
                                    ? 'divide-slate-200/60'
                                    : 'divide-white/5'
                                ?>
                                text-xs
                            "
                        >


                        <?php if (empty($displayAssets)): ?>

                            <tr>

                                <td
                                    colspan="9"
                                    class="py-16 text-center"
                                >

                                    <span
                                        class="
                                            material-symbols-outlined
                                            text-5xl
                                            text-slate-300
                                        "
                                    >
                                        inventory_2
                                    </span>

                                    <p
                                        class="
                                            mt-3
                                            font-semibold
                                            text-slate-500
                                        "
                                    >
                                        Tidak ada data aset
                                    </p>

                                    <p
                                        class="
                                            text-xs
                                            text-slate-400
                                            mt-1
                                        "
                                    >
                                        Data aset tidak ditemukan.
                                    </p>

                                </td>

                            </tr>


                        <?php else: ?>


                        <?php foreach ($displayAssets as $row): ?>

                            <?php

                            $kondisiValue = strtolower(
                                trim($row['kondisi'] ?? '')
                            );

                            switch ($kondisiValue) {

                                case 'baik':

                                    $kondisiLabel = 'Baik (Aktif)';

                                    $kondisiClass =
                                        $isLight
                                            ? 'bg-emerald-50 text-emerald-700 border border-emerald-200'
                                            : 'bg-emerald-500/10 text-emerald-400 border border-emerald-500/30';

                                    $dotClass = 'bg-emerald-500';

                                    break;


                                case 'servis':
                                case 'pemeliharaan':

                                    $kondisiLabel = 'Sedang Diservis';

                                    $kondisiClass =
                                        $isLight
                                            ? 'bg-indigo-50 text-indigo-700 border border-indigo-200'
                                            : 'bg-indigo-500/10 text-indigo-400 border border-indigo-500/30';

                                    $dotClass = 'bg-indigo-500';

                                    break;


                                case 'inspeksi':

                                    $kondisiLabel = 'Perlu Pengecekan';

                                    $kondisiClass =
                                        $isLight
                                            ? 'bg-amber-50 text-amber-700 border border-amber-200'
                                            : 'bg-amber-500/10 text-amber-400 border border-amber-500/30';

                                    $dotClass = 'bg-amber-500';

                                    break;


                                case 'rusak_ringan':

                                    $kondisiLabel = 'Rusak Ringan';

                                    $kondisiClass =
                                        $isLight
                                            ? 'bg-orange-50 text-orange-700 border border-orange-200'
                                            : 'bg-orange-500/10 text-orange-400 border border-orange-500/30';

                                    $dotClass = 'bg-orange-500';

                                    break;


                                case 'rusak':
                                case 'rusak_berat':
                                case 'afkir':

                                    $kondisiLabel = 'Rusak / Afkir';

                                    $kondisiClass =
                                        $isLight
                                            ? 'bg-rose-50 text-rose-700 border border-rose-200'
                                            : 'bg-rose-500/10 text-rose-400 border border-rose-500/30';

                                    $dotClass = 'bg-rose-500';

                                    break;


                                default:

                                    $kondisiLabel =
                                        ucfirst(
                                            $kondisiValue ?: 'Tidak diketahui'
                                        );

                                    $kondisiClass =
                                        $isLight
                                            ? 'bg-slate-100 text-slate-600 border border-slate-200'
                                            : 'bg-white/5 text-slate-400 border border-white/10';

                                    $dotClass = 'bg-slate-400';

                            }

                            ?>


                            <tr
                                class="
                                    hover:bg-blue-500/5
                                    transition-colors
                                "
                            >


                                <!-- CHECKBOX -->

                                <td class="py-3.5 px-4 text-center">

                                    <input
                                        type="checkbox"
                                        class="
                                            row-checkbox
                                            w-4
                                            h-4
                                            accent-blue-600
                                            cursor-pointer
                                        "
                                        value="<?= e($row['id'] ?? '') ?>"
                                    >

                                </td>


                                <!-- KODE -->

                                <td class="py-3.5 px-4">

                                    <div
                                        class="
                                            flex
                                            items-center
                                            gap-2
                                        "
                                    >

                                        <span
                                            class="
                                                material-symbols-outlined
                                                text-blue-500
                                                text-[18px]
                                            "
                                        >
                                            qr_code_scanner
                                        </span>

                                        <span
                                            class="
                                                font-mono
                                                font-semibold
                                                <?= $isLight
                                                    ? 'text-slate-900'
                                                    : 'text-blue-400'
                                                ?>
                                            "
                                        >
                                            <?= e(
                                                $row['kode_aset'] ?? '-'
                                            ) ?>
                                        </span>

                                    </div>


                                    <?php if (!empty($row['nomor_seri'])): ?>

                                        <div
                                            class="
                                                text-[10px]
                                                text-slate-400
                                                font-mono
                                                pl-6
                                                mt-1
                                            "
                                        >
                                            SN:
                                            <?= e(
                                                $row['nomor_seri']
                                            ) ?>
                                        </div>

                                    <?php endif; ?>

                                </td>


                                <!-- NAMA -->

                                <td class="py-3.5 px-4">

                                    <div
                                        class="
                                            flex
                                            items-center
                                            gap-3
                                        "
                                    >

                                        <div
                                            class="
                                                w-9
                                                h-9
                                                rounded-xl

                                                <?= $isLight
                                                    ? 'bg-blue-50 border border-blue-100 text-blue-600'
                                                    : 'bg-white/5 border border-white/10 text-blue-400'
                                                ?>

                                                flex
                                                items-center
                                                justify-center
                                            "
                                        >

                                            <span
                                                class="
                                                    material-symbols-outlined
                                                    text-[20px]
                                                "
                                            >
                                                <?= e(
                                                    $row['icon']
                                                        ?? 'inventory_2'
                                                ) ?>
                                            </span>

                                        </div>


                                        <div>

                                            <div
                                                class="
                                                    font-semibold
                                                    <?= $isLight
                                                        ? 'text-slate-900'
                                                        : 'text-white'
                                                    ?>
                                                "
                                            >
                                                <?= e(
                                                    $row['nama_aset']
                                                        ?? '-'
                                                ) ?>
                                            </div>


                                            <?php if (!empty($row['spesifikasi'])): ?>

                                                <div
                                                    class="
                                                        text-[11px]
                                                        text-slate-400
                                                        mt-1
                                                    "
                                                >
                                                    <?= e(
                                                        $row['spesifikasi']
                                                    ) ?>
                                                </div>

                                            <?php endif; ?>

                                        </div>

                                    </div>

                                </td>


                                <!-- KATEGORI -->

                                <td class="py-3.5 px-4">

                                    <span class="
                                        inline-flex
                                        items-center
                                        px-3
                                        py-1.5
                                        rounded-lg
                                        text-xs
                                        font-semibold
                                        whitespace-nowrap
                                        <?= $isLight
                                            ? 'bg-blue-50 text-blue-700 border border-blue-200'
                                            : 'bg-blue-500/10 text-blue-400 border border-blue-500/20'
                                        ?>
                                    ">
                                        <?= e($row['kategori'] ?? '-') ?>
                                    </span>

                                </td>


                                <!-- LOKASI -->

                                <td class="py-3.5 px-4">

                                    <div>

                                        <div
                                            class="
                                                font-medium
                                                <?= $isLight
                                                    ? 'text-slate-800'
                                                    : 'text-slate-200'
                                                ?>
                                            "
                                        >
                                            <?= e(
                                                $row['ruang']
                                                    ?? 'Belum ditentukan'
                                            ) ?>
                                        </div>


                                        <div
                                            class="
                                                text-[11px]
                                                text-slate-400
                                                mt-1
                                            "
                                        >

                                            <?= e(
                                                $row['gedung_lantai']
                                                    ?? '-'
                                            ) ?>

                                        </div>


                                        <?php if (!empty($row['pic_nama'])): ?>

                                            <div
                                                class="
                                                    text-[10px]
                                                    text-slate-400
                                                    mt-1
                                                "
                                            >
                                                PIC:
                                                <?= e(
                                                    $row['pic_nama']
                                                ) ?>
                                            </div>

                                        <?php endif; ?>

                                    </div>

                                </td>


                                <!-- KONDISI -->

                                <td class="py-3.5 px-4">

                                    <span
                                        class="
                                            inline-flex
                                            items-center
                                            gap-1.5
                                            px-2
                                            py-1.5
                                            rounded-lg
                                            text-xs
                                            font-semibold
                                            whitespace-nowrap
                                            <?= $kondisiClass ?>
                                            font-semibold
                                        "
                                    >

                                        <span
                                            class="
                                                w-1.5
                                                h-1.5
                                                rounded-full
                                                <?= $dotClass ?>
                                            "
                                        ></span>

                                        <?= e($kondisiLabel) ?>

                                    </span>

                                </td>


                                <!-- KUANTITAS -->

                                <td
                                    class="
                                        py-3.5
                                        px-4
                                        text-center
                                    "
                                >

                                    <span
                                        class="
                                            px-2.5
                                            py-1
                                            rounded-md
                                            <?= $isLight
                                                ? 'bg-slate-100 text-slate-800'
                                                : 'bg-white/10 text-slate-200'
                                            ?>
                                            font-semibold
                                        "
                                    >

                                        <?= number_format(
                                            (int)(
                                                $row['kuantitas']
                                                    ?? 0
                                            )
                                        ) ?>

                                        <?= e(
                                            $row['satuan']
                                                ?? 'Unit'
                                        ) ?>

                                    </span>

                                </td>


                                <!-- INSPEKSI -->

                                <td class="py-3.5 px-4">

                                    <?php if (
                                        !empty(
                                            $row['terakhir_diinspeksi']
                                        )
                                    ): ?>

                                        <div>

                                            <div
                                                class="
                                                    font-medium
                                                    <?= $isLight
                                                        ? 'text-slate-800'
                                                        : 'text-slate-200'
                                                    ?>
                                                "
                                            >
                                                <?= date(
                                                    'd-m-Y',
                                                    strtotime(
                                                        $row[
                                                            'terakhir_diinspeksi'
                                                        ]
                                                    )
                                                ) ?>
                                            </div>

                                            <div
                                                class="
                                                    text-[10px]
                                                    text-slate-400
                                                "
                                            >
                                                <?= date(
                                                    'H:i',
                                                    strtotime(
                                                        $row[
                                                            'terakhir_diinspeksi'
                                                        ]
                                                    )
                                                ) ?>
                                            </div>

                                        </div>

                                    <?php else: ?>

                                        <span
                                            class="
                                                text-slate-400
                                                italic
                                                text-[10px]
                                            "
                                        >
                                            Belum diinspeksi
                                        </span>

                                    <?php endif; ?>

                                </td>


                                <!-- =================================================
                                     AKSI
                                ================================================== -->

                                <td
                                    class="
                                        py-3.5
                                        px-4
                                        text-right
                                    "
                                >

                                    <div
                                        class="
                                            inline-flex
                                            items-center
                                            gap-1
                                        "
                                    >


                                        <!-- DETAIL -->

                                        <button
                                            type="button"
                                            onclick="lihatAset(this)"
                                            class="
                                                p-1.5
                                                rounded-lg
                                                text-slate-400
                                                hover:text-blue-500
                                                hover:bg-blue-50
                                                transition
                                            "
                                            title="Lihat Detail"

                                            data-id="<?= (int)(
                                                $row['id'] ?? 0
                                            ) ?>"

                                            data-kode="<?= e(
                                                $row['kode_aset']
                                                    ?? ''
                                            ) ?>"

                                            data-sn="<?= e(
                                                $row['nomor_seri']
                                                    ?? ''
                                            ) ?>"

                                            data-nama="<?= e(
                                                $row['nama_aset']
                                                    ?? ''
                                            ) ?>"

                                            data-spesifikasi="<?= e(
                                                $row['spesifikasi']
                                                    ?? ''
                                            ) ?>"

                                            data-kategori="<?= e(
                                                $row['kategori']
                                                    ?? ''
                                            ) ?>"

                                            data-ruang="<?= e(
                                                $row['ruang']
                                                    ?? ''
                                            ) ?>"

                                            data-kondisi="<?= e(
                                                $kondisiLabel
                                            ) ?>"

                                            data-kuantitas="<?= (int)(
                                                $row['kuantitas']
                                                    ?? 0
                                            ) ?>"

                                            data-satuan="<?= e(
                                                $row['satuan']
                                                    ?? 'Unit'
                                            ) ?>"

                                            data-harga="<?= e(
                                                formatRupiah(
                                                    $row[
                                                        'harga_perolehan'
                                                    ] ?? 0
                                                )
                                            ) ?>"

                                            data-inspeksi="<?= e(
                                                formatTanggal(
                                                    $row[
                                                        'terakhir_diinspeksi'
                                                    ] ?? null
                                                )
                                            ) ?>"
                                        >

                                            <span
                                                class="
                                                    material-symbols-outlined
                                                    text-[18px]
                                                "
                                            >
                                                visibility
                                            </span>

                                        </button>


                                        <!-- EDIT -->
                                        <a
                                            href="index.php?page=tambah-aset&edit_id=<?= (int)($row['id'] ?? 0) ?>&theme=<?= urlencode($theme) ?>"
                                            class="
                                                p-1.5
                                                rounded-lg
                                                text-slate-400
                                                hover:text-indigo-500
                                                hover:bg-indigo-50
                                                transition
                                            "
                                            title="Edit Data Aset"
                                        >
                                            <span class="material-symbols-outlined text-[18px]">
                                                edit
                                            </span>
                                        </a>


                                        <!-- CETAK -->

                                        <button
                                            type="button"
                                            onclick="printAset(this)"
                                            class="
                                                p-1.5
                                                rounded-lg
                                                text-slate-400
                                                hover:text-emerald-500
                                                hover:bg-emerald-50
                                                transition
                                            "
                                            title="Cetak Data Aset"

                                            data-kode="<?= e(
                                                $row['kode_aset']
                                                    ?? ''
                                            ) ?>"

                                            data-sn="<?= e(
                                                $row['nomor_seri']
                                                    ?? ''
                                            ) ?>"

                                            data-nama="<?= e(
                                                $row['nama_aset']
                                                    ?? ''
                                            ) ?>"

                                            data-kategori="<?= e(
                                                $row['kategori']
                                                    ?? ''
                                            ) ?>"

                                            data-ruang="<?= e(
                                                $row['ruang']
                                                    ?? ''
                                            ) ?>"

                                            data-kondisi="<?= e(
                                                $kondisiLabel
                                            ) ?>"

                                            data-kuantitas="<?= (int)(
                                                $row['kuantitas']
                                                    ?? 0
                                            ) ?>"

                                            data-satuan="<?= e(
                                                $row['satuan']
                                                    ?? 'Unit'
                                            ) ?>"

                                            data-harga="<?= e(
                                                formatRupiah(
                                                    $row[
                                                        'harga_perolehan'
                                                    ] ?? 0
                                                )
                                            ) ?>"
                                        >

                                            <span
                                                class="
                                                    material-symbols-outlined
                                                    text-[18px]
                                                "
                                            >
                                                print
                                            </span>

                                        </button>


                                        <!-- HAPUS -->

                                        <button
                                            type="button"
                                            onclick="hapusAset(
                                                <?= (int)(
                                                    $row['id'] ?? 0
                                                ) ?>
                                            )"
                                            class="
                                                p-1.5
                                                rounded-lg
                                                text-slate-400
                                                hover:text-red-500
                                                hover:bg-red-50
                                                transition
                                            "
                                            title="Hapus Data Aset"
                                        >

                                            <span
                                                class="
                                                    material-symbols-outlined
                                                    text-[18px]
                                                "
                                            >
                                                delete
                                            </span>

                                        </button>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                        <?php endif; ?>

                        </tbody>

                    </table>

                </div>


                <!-- =================================================
                     PAGINATION
                ================================================== -->

                <div
                    class="
                        p-4
                        flex
                        flex-col
                        sm:flex-row
                        items-center
                        justify-between
                        gap-3
                        text-xs

                        <?= $isLight
                            ? 'bg-slate-50 border-t border-slate-200'
                            : 'bg-[#090e1c] border-t border-white/5'
                        ?>
                    "
                >

                    <!-- INFO -->

                    <div class="text-slate-400">

                        Menampilkan

                        <strong
                            class="
                                mx-1
                                <?= $isLight
                                    ? 'text-slate-800'
                                    : 'text-white'
                                ?>
                            "
                        >
                            <?= $totalData > 0
                                ? $offset + 1
                                : 0
                            ?>
                        </strong>

                        sampai

                        <strong
                            class="
                                mx-1
                                <?= $isLight
                                    ? 'text-slate-800'
                                    : 'text-white'
                                ?>
                            "
                        >
                            <?= min(
                                $offset + $perPage,
                                $totalData
                            ) ?>
                        </strong>

                        dari

                        <strong
                            class="
                                mx-1
                                <?= $isLight
                                    ? 'text-slate-800'
                                    : 'text-white'
                                ?>
                            "
                        >
                            <?= number_format($totalData) ?>
                        </strong>

                        data aset

                    </div>


                    <!-- NAV -->

                    <div
                        class="
                            flex
                            items-center
                            gap-1
                        "
                    >

                        <!-- PREVIOUS -->

                        <a
                            href="<?= paginationUrl(
                                max(
                                    1,
                                    $currentPageNumber - 1
                                ),
                                $queryParams
                            ) ?>"
                            class="
                                w-9
                                h-9
                                rounded-lg
                                flex
                                items-center
                                justify-center

                                <?= $isLight
                                    ? 'bg-white border border-slate-200 text-slate-500'
                                    : 'bg-white/5 border border-white/10 text-slate-400'
                                ?>

                                <?= $currentPageNumber <= 1
                                    ? 'opacity-40 pointer-events-none'
                                    : ''
                                ?>
                            "
                        >

                            <span
                                class="
                                    material-symbols-outlined
                                    text-[17px]
                                "
                            >
                                chevron_left
                            </span>

                        </a>


                        <!-- NUMBER -->

                        <?php for (
                            $i = 1;
                            $i <= $totalPages;
                            $i++
                        ): ?>

                            <a
                                href="<?= paginationUrl(
                                    $i,
                                    $queryParams
                                ) ?>"
                                class="
                                    w-9
                                    h-9
                                    rounded-lg
                                    flex
                                    items-center
                                    justify-center

                                    <?= $i === $currentPageNumber
                                        ? 'bg-blue-600 text-white font-bold'
                                        : (
                                            $isLight
                                                ? 'bg-white border border-slate-200 text-slate-700'
                                                : 'bg-white/5 border border-white/10 text-slate-300'
                                        )
                                    ?>
                                "
                            >
                                <?= $i ?>
                            </a>

                        <?php endfor; ?>


                        <!-- NEXT -->

                        <a
                            href="<?= paginationUrl(
                                min(
                                    $totalPages,
                                    $currentPageNumber + 1
                                ),
                                $queryParams
                            ) ?>"
                            class="
                                w-9
                                h-9
                                rounded-lg
                                flex
                                items-center
                                justify-center

                                <?= $isLight
                                    ? 'bg-white border border-slate-200 text-slate-500'
                                    : 'bg-white/5 border border-white/10 text-slate-400'
                                ?>

                                <?= $currentPageNumber >= $totalPages
                                    ? 'opacity-40 pointer-events-none'
                                    : ''
                                ?>
                            "
                        >

                            <span
                                class="
                                    material-symbols-outlined
                                    text-[17px]
                                "
                            >
                                chevron_right
                            </span>

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </main>

</div>


<!-- =========================================================
     MODAL DETAIL
========================================================= -->

<div
    id="detailModal"
    class="
        fixed
        inset-0
        z-[200]
        hidden
        items-center
        justify-center
        bg-slate-900/60
        backdrop-blur-sm
        p-4
    "
>

    <div
        class="
            w-full
            max-w-xl
            rounded-2xl
            bg-white
            shadow-2xl
            overflow-hidden
        "
    >

        <!-- HEADER -->

        <div
            class="
                px-6
                py-4
                border-b
                border-slate-200
                flex
                items-center
                justify-between
            "
        >

            <div>

                <h2
                    class="
                        text-lg
                        font-bold
                        text-slate-900
                    "
                >
                    Detail Aset
                </h2>

                <p
                    class="
                        text-xs
                        text-slate-400
                    "
                >
                    Informasi aset
                </p>

            </div>


            <button
                type="button"
                onclick="tutupDetail()"
                class="
                    w-9
                    h-9
                    rounded-lg
                    hover:bg-slate-100
                    text-slate-500
                "
            >

                <span
                    class="
                        material-symbols-outlined
                    "
                >
                    close
                </span>

            </button>

        </div>


        <!-- CONTENT -->

        <div class="p-6 space-y-4">

            <div>

                <label class="text-xs text-slate-400">
                    Kode Aset
                </label>

                <p
                    id="detailKode"
                    class="
                        font-mono
                        font-bold
                        text-blue-600
                    "
                ></p>

            </div>


            <div>

                <label class="text-xs text-slate-400">
                    Nomor Seri
                </label>

                <p
                    id="detailSN"
                    class="
                        text-sm
                        font-medium
                        text-slate-800
                    "
                ></p>

            </div>


            <div>

                <label class="text-xs text-slate-400">
                    Nama Aset
                </label>

                <p
                    id="detailNama"
                    class="
                        text-sm
                        font-bold
                        text-slate-900
                    "
                ></p>

            </div>


            <div>

                <label class="text-xs text-slate-400">
                    Spesifikasi
                </label>

                <p
                    id="detailSpesifikasi"
                    class="
                        text-sm
                        text-slate-600
                    "
                ></p>

            </div>


            <div class="grid grid-cols-2 gap-4">

                <div>

                    <label class="text-xs text-slate-400">
                        Kategori
                    </label>

                    <p
                        id="detailKategori"
                        class="
                            text-sm
                            font-semibold
                            text-slate-800
                        "
                    ></p>

                </div>


                <div>

                    <label class="text-xs text-slate-400">
                        Kondisi
                    </label>

                    <p
                        id="detailKondisi"
                        class="
                            text-sm
                            font-semibold
                            text-slate-800
                        "
                    ></p>

                </div>

            </div>


            <div class="grid grid-cols-2 gap-4">

                <div>

                    <label class="text-xs text-slate-400">
                        Kuantitas
                    </label>

                    <p
                        id="detailKuantitas"
                        class="
                            text-sm
                            font-semibold
                            text-slate-800
                        "
                    ></p>

                </div>


                <div>

                    <label class="text-xs text-slate-400">
                        Harga Perolehan
                    </label>

                    <p
                        id="detailHarga"
                        class="
                            text-sm
                            font-semibold
                            text-blue-600
                        "
                    ></p>

                </div>

            </div>


            <div>

                <label class="text-xs text-slate-400">
                    Lokasi
                </label>

                <p
                    id="detailRuang"
                    class="
                        text-sm
                        font-semibold
                        text-slate-800
                    "
                ></p>

            </div>


            <div>

                <label class="text-xs text-slate-400">
                    Terakhir Diinspeksi
                </label>

                <p
                    id="detailInspeksi"
                    class="
                        text-sm
                        font-semibold
                        text-slate-800
                    "
                ></p>

            </div>

        </div>

    </div>

</div>


<!-- =========================================================
     JAVASCRIPT
========================================================= -->

<script>

/*
|--------------------------------------------------------------------------
| DETAIL ASET
|--------------------------------------------------------------------------
*/

function lihatAset(button)
{

    const modal =
        document.getElementById('detailModal');


    document.getElementById('detailKode').textContent =
        button.dataset.kode || '-';


    document.getElementById('detailSN').textContent =
        button.dataset.sn || '-';


    document.getElementById('detailNama').textContent =
        button.dataset.nama || '-';


    document.getElementById('detailSpesifikasi').textContent =
        button.dataset.spesifikasi || '-';


    document.getElementById('detailKategori').textContent =
        button.dataset.kategori || '-';


    document.getElementById('detailKondisi').textContent =
        button.dataset.kondisi || '-';


    document.getElementById('detailKuantitas').textContent =
        (button.dataset.kuantitas || '0')
        + ' '
        + (button.dataset.satuan || 'Unit');


    document.getElementById('detailHarga').textContent =
        button.dataset.harga || 'Rp 0';


    document.getElementById('detailRuang').textContent =
        button.dataset.ruang || '-';


    document.getElementById('detailInspeksi').textContent =
        button.dataset.inspeksi || 'Belum diinspeksi';


    modal.classList.remove('hidden');

    modal.classList.add('flex');

}


/*
|--------------------------------------------------------------------------
| TUTUP DETAIL
|--------------------------------------------------------------------------
*/

function tutupDetail()
{

    const modal =
        document.getElementById('detailModal');


    modal.classList.add('hidden');

    modal.classList.remove('flex');

}


/*
|--------------------------------------------------------------------------
| KLIK AREA LUAR MODAL
|--------------------------------------------------------------------------
*/

document.addEventListener(
    'click',
    function(event)
    {

        const modal =
            document.getElementById('detailModal');


        if (
            event.target === modal
        ) {

            tutupDetail();

        }

    }
);


/*
|--------------------------------------------------------------------------
| HAPUS ASET
|--------------------------------------------------------------------------
*/

function hapusAset(id)
{

    id = parseInt(id);


    if (!id || id <= 0) {

        alert(
            'ID aset tidak valid.'
        );

        return;

    }


    const yakin = confirm(
        'Apakah kamu yakin ingin menghapus data aset ini?\n\nData yang dihapus tidak dapat dikembalikan.'
    );


    if (!yakin) {

        return;

    }


    const theme =
        <?= json_encode($theme) ?>;


    window.location.href =
        'index.php?page=hapus-aset'
        + '&id='
        + encodeURIComponent(id)
        + '&theme='
        + encodeURIComponent(theme);

}


/*
|--------------------------------------------------------------------------
| CETAK ASET
|--------------------------------------------------------------------------
*/

function printAset(button)
{

    const kode =
        button.dataset.kode || '-';

    const sn =
        button.dataset.sn || '-';

    const nama =
        button.dataset.nama || '-';

    const kategori =
        button.dataset.kategori || '-';

    const ruang =
        button.dataset.ruang || '-';

    const kondisi =
        button.dataset.kondisi || '-';

    const kuantitas =
        button.dataset.kuantitas || '0';

    const satuan =
        button.dataset.satuan || 'Unit';

    const harga =
        button.dataset.harga || 'Rp 0';


    const printWindow =
        window.open(
            '',
            '_blank',
            'width=800,height=700'
        );


    if (!printWindow) {

        alert(
            'Popup diblokir browser. Izinkan popup untuk mencetak.'
        );

        return;

    }


    printWindow.document.write(`

        <!DOCTYPE html>

        <html lang="id">

        <head>

            <meta charset="UTF-8">

            <title>
                Data Aset - ${kode}
            </title>

            <style>

                body {
                    font-family: Arial, sans-serif;
                    padding: 40px;
                    color: #1e293b;
                }

                h1 {
                    margin-bottom: 5px;
                }

                .subtitle {
                    color: #64748b;
                    margin-bottom: 30px;
                }

                table {
                    width: 100%;
                    border-collapse: collapse;
                }

                td {
                    padding: 12px;
                    border-bottom: 1px solid #e2e8f0;
                }

                td:first-child {
                    width: 180px;
                    font-weight: bold;
                }

            </style>

        </head>

        <body>

            <h1>
                AssetFlow
            </h1>

            <div class="subtitle">
                Sistem Informasi Sarana dan Prasarana
                SMK Setia Gama
            </div>


            <table>

                <tr>
                    <td>Kode Aset</td>
                    <td>${kode}</td>
                </tr>

                <tr>
                    <td>Nomor Seri</td>
                    <td>${sn}</td>
                </tr>

                <tr>
                    <td>Nama Aset</td>
                    <td>${nama}</td>
                </tr>

                <tr>
                    <td>Kategori</td>
                    <td>${kategori}</td>
                </tr>

                <tr>
                    <td>Lokasi</td>
                    <td>${ruang}</td>
                </tr>

                <tr>
                    <td>Kondisi</td>
                    <td>${kondisi}</td>
                </tr>

                <tr>
                    <td>Kuantitas</td>
                    <td>${kuantitas} ${satuan}</td>
                </tr>

                <tr>
                    <td>Harga Perolehan</td>
                    <td>${harga}</td>
                </tr>

            </table>


            <script>

                window.onload = function()
                {
                    window.print();
                };

            <\/script>

        </body>

        </html>

    `);


    printWindow.document.close();

}


/*
|--------------------------------------------------------------------------
| SELECT ALL
|--------------------------------------------------------------------------
*/

const selectAll =
    document.getElementById(
        'selectAllCheckbox'
    );


const rowCheckboxes =
    document.querySelectorAll(
        '.row-checkbox'
    );


if (selectAll) {

    selectAll.addEventListener(
        'change',
        function()
        {

            rowCheckboxes.forEach(
                function(checkbox)
                {

                    checkbox.checked =
                        selectAll.checked;

                }
            );

        }
    );

}


/*
|--------------------------------------------------------------------------
| HOTKEY N
|--------------------------------------------------------------------------
*/

document.addEventListener(
    'keydown',
    function(event)
    {

        const active =
            document.activeElement;


        const isTyping =
            active &&
            (
                active.tagName === 'INPUT' ||
                active.tagName === 'TEXTAREA' ||
                active.tagName === 'SELECT'
            );


        if (
            !isTyping &&
            (
                event.key === 'n' ||
                event.key === 'N'
            )
        ) {

            window.location.href =
                '?page=tambah-aset&theme='
                + encodeURIComponent(
                    <?= json_encode($theme) ?>
                );

        }

    }
);

</script>


<!-- =========================================================
     PRINT CSS
========================================================= -->

<style>

@media print {

    body {
        background: white !important;
        color: black !important;
    }

    body > * {
        display: none !important;
    }

    main {
        display: block !important;
    }

}

</style>


</body>

</html>