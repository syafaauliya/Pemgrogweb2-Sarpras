<?php
$currentPage = 'lokasi';
$theme = $theme ?? 'dark';
$isLight = ($theme === 'light');
?>

<!DOCTYPE html>
<html class="<?= $isLight ? 'light' : 'dark' ?>" lang="id">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>AssetFlow - Master Lokasi & Ruangan</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">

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

    <script src="https://cdn.tailwindcss.com"></script>

    <script>
        tailwind.config = {
            darkMode: "class",

            theme: {
                extend: {

                    colors: {

                        "primary":
                            "<?= $isLight ? '#2563eb' : '#adc6ff' ?>",

                        "primary-container":
                            "<?= $isLight ? '#3b82f6' : '#4d8eff' ?>",

                        "surface":
                            "<?= $isLight ? '#ffffff' : '#0e1321' ?>",

                        "surface-container":
                            "<?= $isLight ? '#f1f5f9' : '#1a1f2e' ?>",

                        "surface-container-high":
                            "<?= $isLight ? '#e2e8f0' : '#252a39' ?>",

                        "surface-container-low":
                            "<?= $isLight ? '#f8fafc' : '#161b2a' ?>",

                        "surface-container-lowest":
                            "<?= $isLight ? '#ffffff' : '#090e1c' ?>",

                        "tertiary":
                            "<?= $isLight ? '#059669' : '#4edea3' ?>",

                        "secondary":
                            "<?= $isLight ? '#7c3aed' : '#d0bcff' ?>",

                        "error":
                            "<?= $isLight ? '#e11d48' : '#ffb4ab' ?>",

                        "outline":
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


    <!-- ===================================================== -->
    <!-- AMBIENT GLOW -->
    <!-- ===================================================== -->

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


    <!-- ===================================================== -->
    <!-- SIDEBAR -->
    <!-- ===================================================== -->

    <?php
    require __DIR__ . '/../layouts/sidebar.php';
    ?>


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


        <!-- ================================================= -->
        <!-- TOPBAR -->
        <!-- ================================================= -->

        <?php
        require __DIR__ . '/../layouts/topbar.php';
        ?>


        <main
            class="
                w-full
                pt-20
                px-8
                pb-12
                flex-1
            "
        >

            <div class="flex flex-col gap-6">


                <!-- ================================================= -->
                <!-- HEADER BAR -->
                <!-- ================================================= -->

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
                            : 'bg-[#161b2a]/80 border border-white/10 shadow-[0_8px_32px_0_rgba(0,0,0,0.37)]'
                        ?>

                        backdrop-blur-2xl
                    "
                >

                    <div class="space-y-1.5">


                        <!-- BREADCRUMB -->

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
                                class="
                                    material-symbols-outlined
                                    text-[14px]
                                "
                            >
                                chevron_right
                            </span>

                            <span
                                class="
                                    text-blue-500
                                    font-semibold
                                "
                            >
                                Master Ruangan & Lokasi
                            </span>

                        </nav>


                        <!-- TITLE -->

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

                                tracking-tight
                            "
                        >
                            Manajemen Lokasi & Ruangan Kampus
                        </h1>


                        <!-- DESCRIPTION -->

                        <p
                            class="
                                text-sm
                                <?= $isLight
                                    ? 'text-slate-500'
                                    : 'text-slate-400'
                                ?>
                                max-w-3xl
                            "
                        >
                            Pemetaan sebaran sarpras per gedung, lantai,
                            ruangan kelas, laboratorium, dan kontak
                            penanggung jawab (PIC).
                        </p>

                    </div>


                    <!-- ================================================= -->
                    <!-- TAMBAH RUANGAN -->
                    <!-- ================================================= -->

                    <a
                        href="?page=lokasi-tambah&theme=<?= urlencode($theme) ?>"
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
                            shadow-blue-500/30
                            transition-all
                            hover:scale-[1.01]
                        "
                    >

                        <span
                            class="
                                material-symbols-outlined
                                text-[20px]
                            "
                        >
                            add_location_alt
                        </span>

                        <span>
                            + Tambah Ruangan
                        </span>

                    </a>

                </div>


                <!-- ================================================= -->
                <!-- TABLE MASTER LOKASI -->
                <!-- ================================================= -->

                <div
                    class="
                        rounded-2xl

                        <?= $isLight
                            ? 'bg-white/80 border border-slate-200/80 shadow-sm'
                            : 'bg-[#161b2a]/80 border border-white/10 shadow-[0_8px_32px_0_rgba(0,0,0,0.37)]'
                        ?>

                        backdrop-blur-2xl
                        overflow-hidden
                    "
                >

                    <div class="overflow-x-auto">

                        <table
                            class="
                                w-full
                                text-left
                                border-collapse
                                text-xs
                            "
                        >


                            <!-- ================================================= -->
                            <!-- HEADER TABLE -->
                            <!-- ================================================= -->

                            <thead>

                                <tr
                                    class="
                                        <?= $isLight
                                            ? 'bg-slate-50/80 border-b border-slate-200/70 text-slate-500'
                                            : 'bg-white/[0.03] border-b border-white/10 text-slate-400'
                                        ?>

                                        font-mono
                                        uppercase
                                    "
                                >

                                    <th class="py-3.5 px-4">
                                        Kode Ruang
                                    </th>

                                    <th class="py-3.5 px-4">
                                        Nama Ruangan & Penempatan
                                    </th>

                                    <th class="py-3.5 px-4">
                                        Gedung & Lantai
                                    </th>

                                    <th class="py-3.5 px-4">
                                        PIC (Penanggung Jawab)
                                    </th>

                                    <th class="py-3.5 px-4 text-center">
                                        Kapasitas
                                    </th>

                                    <th class="py-3.5 px-4 text-center">
                                        Inventaris Terpasang
                                    </th>

                                    <th class="py-3.5 px-4">
                                        Kondisi Ruangan
                                    </th>

                                    <th class="py-3.5 px-4 text-right">
                                        Aksi
                                    </th>

                                </tr>

                            </thead>


                            <!-- ================================================= -->
                            <!-- BODY TABLE -->
                            <!-- ================================================= -->

                            <tbody
                                class="
                                    divide-y

                                    <?= $isLight
                                        ? 'divide-slate-200/60 text-slate-700'
                                        : 'divide-white/5 text-slate-300'
                                    ?>
                                "
                            >


                                <?php if (!empty($lokasiList)): ?>


                                    <?php foreach ($lokasiList as $lok): ?>


                                        <?php

                                        /*
                                        |--------------------------------------------------------------------------
                                        | AMANKAN DATA
                                        |--------------------------------------------------------------------------
                                        */

                                        $kode =
                                            $lok['kode']
                                            ?? '-';

                                        $namaRuang =
                                            $lok['nama_ruang']
                                            ?? '-';

                                        $gedung =
                                            $lok['gedung']
                                            ?? '-';

                                        $lantai =
                                            $lok['lantai']
                                            ?? '-';

                                        $picNama =
                                            $lok['pic_nama']
                                            ?? '-';

                                        $picKontak =
                                            $lok['pic_kontak']
                                            ?? '-';

                                        $kapasitas =
                                            isset($lok['kapasitas'])
                                                ? (int)$lok['kapasitas']
                                                : 0;

                                        $totalUnit =
                                            isset($lok['total_unit'])
                                                ? (int)$lok['total_unit']
                                                : 0;

                                        $kondisi =
                                            $lok['kondisi_ruang']
                                            ?? 'Baik';

                                        ?>


                                        <tr
                                            class="
                                                hover:bg-blue-500/5
                                                transition-colors
                                            "
                                        >


                                            <!-- KODE -->

                                            <td
                                                class="
                                                    py-3.5
                                                    px-4
                                                    font-mono
                                                    font-bold
                                                    text-blue-500
                                                "
                                            >
                                                <?= htmlspecialchars(
                                                    $kode,
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>
                                            </td>


                                            <!-- NAMA RUANG -->

                                            <td class="py-3.5 px-4">

                                                <div
                                                    class="
                                                        flex
                                                        items-center
                                                        gap-2.5
                                                    "
                                                >

                                                    <div
                                                        class="
                                                            w-8
                                                            h-8
                                                            rounded-lg

                                                            <?= $isLight
                                                                ? 'bg-blue-50 text-blue-600'
                                                                : 'bg-white/5 text-blue-400'
                                                            ?>

                                                            flex
                                                            items-center
                                                            justify-center
                                                        "
                                                    >

                                                        <span
                                                            class="
                                                                material-symbols-outlined
                                                                text-[18px]
                                                            "
                                                        >
                                                            meeting_room
                                                        </span>

                                                    </div>


                                                    <span
                                                        class="
                                                            font-semibold

                                                            <?= $isLight
                                                                ? 'text-slate-900'
                                                                : 'text-white'
                                                            ?>
                                                        "
                                                    >
                                                        <?= htmlspecialchars(
                                                            $namaRuang,
                                                            ENT_QUOTES,
                                                            'UTF-8'
                                                        ) ?>
                                                    </span>

                                                </div>

                                            </td>


                                            <!-- GEDUNG -->

                                            <td class="py-3.5 px-4">

                                                <?= htmlspecialchars(
                                                    $gedung,
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>

                                                <span class="text-slate-400">
                                                    •
                                                </span>

                                                <?= htmlspecialchars(
                                                    $lantai,
                                                    ENT_QUOTES,
                                                    'UTF-8'
                                                ) ?>

                                            </td>


                                            <!-- PIC -->

                                            <td class="py-3.5 px-4">

                                                <div>

                                                    <p class="font-medium">

                                                        <?= htmlspecialchars(
                                                            $picNama,
                                                            ENT_QUOTES,
                                                            'UTF-8'
                                                        ) ?>

                                                    </p>


                                                    <p
                                                        class="
                                                            text-[10px]
                                                            text-slate-400
                                                            font-mono
                                                        "
                                                    >

                                                        <?= htmlspecialchars(
                                                            $picKontak,
                                                            ENT_QUOTES,
                                                            'UTF-8'
                                                        ) ?>

                                                    </p>

                                                </div>

                                            </td>


                                            <!-- KAPASITAS -->

                                            <td
                                                class="
                                                    py-3.5
                                                    px-4
                                                    text-center
                                                "
                                            >

                                                <?= $kapasitas ?>
                                                Orang

                                            </td>


                                            <!-- TOTAL UNIT -->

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
                                                            ? 'bg-blue-50 text-blue-700 font-bold'
                                                            : 'bg-white/10 text-white font-bold'
                                                        ?>
                                                    "
                                                >

                                                    <?= $totalUnit ?>
                                                    Unit

                                                </span>

                                            </td>


                                            <!-- KONDISI -->

                                            <td class="py-3.5 px-4">

                                                <span
                                                    class="
                                                        px-2
                                                        py-0.5
                                                        rounded-full
                                                        text-[11px]
                                                        font-semibold
                                                        bg-emerald-500/10
                                                        text-emerald-500
                                                    "
                                                >

                                                    <?= htmlspecialchars(
                                                        $kondisi,
                                                        ENT_QUOTES,
                                                        'UTF-8'
                                                    ) ?>

                                                </span>

                                            </td>


                                            <!-- AKSI -->

                                            <td
                                                class="
                                                    py-3.5
                                                    px-4
                                                    text-right
                                                "
                                            >

                                                <a
                                                    href="?page=data-aset&lokasi=<?= urlencode($kode) ?>&theme=<?= urlencode($theme) ?>"
                                                    class="
                                                        px-3
                                                        py-1
                                                        rounded-lg
                                                        text-xs
                                                        font-semibold
                                                        text-blue-500
                                                        hover:bg-blue-500/10
                                                        transition
                                                    "
                                                >
                                                    Buka Aset →
                                                </a>

                                            </td>

                                        </tr>


                                    <?php endforeach; ?>


                                <?php else: ?>


                                    <!-- ================================================= -->
                                    <!-- JIKA DATA KOSONG -->
                                    <!-- ================================================= -->

                                    <tr>

                                        <td
                                            colspan="8"
                                            class="py-12 text-center"
                                        >

                                            <span
                                                class="
                                                    material-symbols-outlined
                                                    text-5xl
                                                    text-slate-400
                                                "
                                            >
                                                location_off
                                            </span>


                                            <p
                                                class="
                                                    mt-3
                                                    text-sm
                                                    font-semibold
                                                    <?= $isLight
                                                        ? 'text-slate-700'
                                                        : 'text-slate-300'
                                                    ?>
                                                "
                                            >
                                                Belum ada data lokasi
                                            </p>


                                            <p
                                                class="
                                                    mt-1
                                                    text-xs
                                                    text-slate-400
                                                "
                                            >
                                                Silakan tambahkan ruangan
                                                terlebih dahulu.
                                            </p>

                                        </td>

                                    </tr>


                                <?php endif; ?>


                            </tbody>

                        </table>

                    </div>

                </div>


            </div>

        </main>

    </div>

</body>

</html>